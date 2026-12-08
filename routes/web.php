<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
Route::get('/',fn()=>redirect()->route('recipes.index'));
Route::get('/resep',[RecipeController::class,'index'])->name('recipes.index');
Route::get('/resep/{recipe:slug}',[RecipeController::class,'show'])->name('recipes.show');
Route::patch('/admin/resep/{recipe:slug}/status',[RecipeController::class,'updateStatus'])
 ->middleware('auth')->name('admin.recipes.status');
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function(){
 Route::get('/resep/buat',[RecipeController::class,'adminCreate'])->name('recipes.create');
 Route::post('/resep',[RecipeController::class,'adminStore'])->name('recipes.store');
 Route::get('/resep/{recipe:slug}/edit',[RecipeController::class,'edit'])->name('recipes.edit');
 Route::put('/resep/{recipe:slug}',[RecipeController::class,'update'])->name('recipes.update');
});
Route::middleware(['auth','role:umkm'])->prefix('umkm')->name('umkm.')->group(function(){
 Route::get('/resep/buat',[RecipeController::class,'create'])->name('recipes.create');
 Route::post('/resep',[RecipeController::class,'store'])->name('recipes.store');
});
require __DIR__.'/auth.php';
