<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\RecipeCategory;
use App\Models\UmkmProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
        $recipes = Recipe::with(['category', 'umkmProfile', 'images'])
            ->when(! $isAdmin, fn ($q) => $q->where('status', 'published'))
            ->when($request->q, fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->when($request->category, fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->sort === 'cost', fn ($q) => $q->orderBy('estimated_cost_per_portion'))
            ->when(! $request->sort || $request->sort === 'newest', fn ($q) => $q->latest())
            ->paginate(12)->withQueryString();
        $categories = RecipeCategory::orderBy('name')->get();

        return view('recipes.index', compact('recipes', 'categories', 'isAdmin'));
    }

    public function show(Recipe $recipe)
    {
        abort_unless($recipe->status === 'published' || auth()->user()?->hasRole('admin') || auth()->id() === $recipe->umkmProfile?->user_id, 404);
        $recipe->load(['category', 'umkmProfile', 'ingredients', 'steps', 'reviews.user', 'images' => fn ($query) => $query->orderByDesc('is_primary')]);
        if ($recipe->business_name) {
            $recipe->umkmProfile->business_name = $recipe->business_name;
        }

        return view('recipes.show', compact('recipe'));
    }

    public function updateStatus(Request $request, Recipe $recipe)
    {
        abort_unless(auth()->user()?->hasRole('admin'), 403);
        $data = $request->validate(['status' => 'required|in:published,rejected']);
        $recipe->update(['status' => $data['status']]);
        $message = $data['status'] === 'published' ? 'Resep berhasil disetujui.' : 'Resep berhasil ditolak.';

        return redirect()->back()->with('success', $message);
    }

    public function edit(Recipe $recipe)
    {
        $this->ensureAdmin();
        $recipe->load(['category', 'umkmProfile', 'ingredients', 'steps', 'images']);
        $categories = RecipeCategory::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('admin.recipes.edit', compact('recipe', 'categories', 'ingredients'));
    }

    public function adminCreate()
    {
        $this->ensureAdmin();
        $categories = RecipeCategory::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('name')->get();
        $profiles = UmkmProfile::orderBy('business_name')->get();

        return view('admin.recipes.create', compact('categories', 'ingredients', 'profiles'));
    }

    public function adminStore(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'umkm_profile_id' => 'required|exists:umkm_profiles,id',
            'category_id' => 'required|exists:recipe_categories,id',
            'title' => 'required|string|max:180',
            'description' => 'nullable|string',
            'portion' => 'required|integer|min:1',
            'preparation_time' => 'required|integer|min:0',
            'status' => 'required|in:pending,published,rejected',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.id' => 'required|exists:ingredients,id',
            'ingredients.*.quantity' => 'required|numeric|min:0.001',
            'steps' => 'required|array|min:1',
            'steps.*' => 'required|string|max:2000',
            'photo' => 'nullable|image|max:3072',
        ]);
        DB::transaction(function () use ($request, $data) {
            $recipe = Recipe::create([
                'umkm_profile_id' => $data['umkm_profile_id'],
                'business_name' => UmkmProfile::findOrFail($data['umkm_profile_id'])->business_name,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(6)),
                'description' => $data['description'] ?? null,
                'portion' => $data['portion'],
                'preparation_time' => $data['preparation_time'],
                'status' => $data['status'],
            ]);
            foreach ($data['ingredients'] as $row) {
                $ingredient = Ingredient::findOrFail($row['id']);
                $recipe->ingredients()->attach($ingredient->id, [
                    'quantity' => $row['quantity'],
                    'unit' => $ingredient->unit,
                    'cost_at_time' => $ingredient->price_per_unit,
                    'subtotal_cost' => (float) $ingredient->price_per_unit * (float) $row['quantity'],
                ]);
            }
            foreach ($data['steps'] as $i => $instruction) {
                $recipe->steps()->create(['step_number' => $i + 1, 'instruction' => $instruction]);
            }
            if ($request->hasFile('photo')) {
                $recipe->images()->create(['image_path' => $request->file('photo')->store('recipes', 'public'), 'is_primary' => true]);
            }
            $total = (float) $recipe->ingredients()->sum('recipe_ingredients.subtotal_cost');
            $recipe->update(['estimated_total_cost' => $total, 'estimated_cost_per_portion' => $total / max(1, $recipe->portion)]);
        });

        return redirect()->route('recipes.index')->with('success', 'Resep baru berhasil dibuat.');
    }

    public function update(Request $request, Recipe $recipe)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'category_id' => 'required|exists:recipe_categories,id',
            'business_name' => 'required|string|max:255',
            'title' => 'required|string|max:180',
            'description' => 'nullable|string',
            'portion' => 'required|integer|min:1',
            'preparation_time' => 'required|integer|min:0',
            'status' => 'required|in:pending,published,rejected',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.id' => 'required|exists:ingredients,id',
            'ingredients.*.quantity' => 'required|numeric|min:0.001',
            'steps' => 'required|array|min:1',
            'steps.*' => 'required|string|max:2000',
            'photo' => 'nullable|image|max:3072',
        ]);
        DB::transaction(function () use ($request, $data, $recipe) {
            $recipe->update([
                'business_name' => $data['business_name'],
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'portion' => $data['portion'],
                'preparation_time' => $data['preparation_time'],
                'status' => $data['status'],
            ]);
            $pivot = [];
            foreach ($data['ingredients'] as $row) {
                $ingredient = Ingredient::findOrFail($row['id']);
                $pivot[$ingredient->id] = [
                    'quantity' => $row['quantity'],
                    'unit' => $ingredient->unit,
                    'cost_at_time' => $ingredient->price_per_unit,
                    'subtotal_cost' => (float) $ingredient->price_per_unit * (float) $row['quantity'],
                ];
            }
            $recipe->ingredients()->sync($pivot);
            $recipe->steps()->delete();
            foreach ($data['steps'] as $i => $instruction) {
                $recipe->steps()->create(['step_number' => $i + 1, 'instruction' => $instruction]);
            }
            $total = (float) $recipe->ingredients()->sum('recipe_ingredients.subtotal_cost');
            $recipe->update(['estimated_total_cost' => $total, 'estimated_cost_per_portion' => $total / max(1, $recipe->portion)]);
            if ($request->hasFile('photo')) {
                $recipe->images()->update(['is_primary' => false]);
                $recipe->images()->create([
                    'image_path' => $request->file('photo')->store('recipes', 'public'),
                    'is_primary' => true,
                ]);
            }
        });

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil diperbarui.');
    }

    public function create()
    {
        $this->ensureUmkm();
        $categories = RecipeCategory::orderBy('name')->get();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('umkm.recipes.create', compact('categories', 'ingredients'));
    }

    public function store(Request $request)
    {
        $this->ensureUmkm();
        $data = $request->validate([
            'category_id' => 'required|exists:recipe_categories,id',
            'title' => 'required|string|max:180',
            'description' => 'nullable|string',
            'portion' => 'required|integer|min:1',
            'preparation_time' => 'required|integer|min:0',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.id' => 'required|exists:ingredients,id',
            'ingredients.*.quantity' => 'required|numeric|min:0.001',
            'steps' => 'required|array|min:1',
            'steps.*' => 'required|string|max:2000',
            'photo' => 'nullable|image|max:3072',
        ]);
        $profile = auth()->user()->umkmProfile;
        abort_unless($profile, 403, 'Lengkapi profil UMKM terlebih dahulu.');
        DB::transaction(function () use ($request, $data, $profile) {
            $recipe = Recipe::create([
                'umkm_profile_id' => $profile->id,
                'business_name' => $profile->business_name,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(6)),
                'description' => $data['description'] ?? null,
                'portion' => $data['portion'],
                'preparation_time' => $data['preparation_time'],
                'status' => 'pending',
            ]);
            foreach ($data['ingredients'] as $row) {
                $ingredient = Ingredient::findOrFail($row['id']);
                $subtotal = (float) $ingredient->price_per_unit * (float) $row['quantity'];
                $recipe->ingredients()->attach($ingredient->id, [
                    'quantity' => $row['quantity'],
                    'unit' => $ingredient->unit,
                    'cost_at_time' => $ingredient->price_per_unit,
                    'subtotal_cost' => $subtotal,
                ]);
            }
            foreach ($data['steps'] as $i => $instruction) {
                $recipe->steps()->create(['step_number' => $i + 1, 'instruction' => $instruction]);
            }
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('recipes', 'public');
                $recipe->images()->create(['image_path' => $path, 'is_primary' => true]);
            }
            $total = (float) $recipe->ingredients()->sum('recipe_ingredients.subtotal_cost');
            $recipe->update(['estimated_total_cost' => $total, 'estimated_cost_per_portion' => $total / max(1, $recipe->portion)]);
        });

        return redirect()->route('umkm.recipes.create')->with('success', 'Resep dikirim untuk ditinjau admin.');
    }

    private function ensureUmkm(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasRole('umkm'), 403);
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->hasRole('admin'), 403);
    }
}
