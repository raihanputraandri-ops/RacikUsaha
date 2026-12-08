<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->string('business_name')->nullable()->after('umkm_profile_id');
        });

        DB::table('recipes')
            ->join('umkm_profiles', 'recipes.umkm_profile_id', '=', 'umkm_profiles.id')
            ->select('recipes.id', 'umkm_profiles.business_name')
            ->orderBy('recipes.id')
            ->get()
            ->each(fn ($recipe) => DB::table('recipes')->where('id', $recipe->id)->update([
                'business_name' => $recipe->business_name,
            ]));
    }

    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn('business_name');
        });
    }
};
