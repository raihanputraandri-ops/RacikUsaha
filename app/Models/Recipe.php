<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Recipe extends Model {
 protected $fillable=['umkm_profile_id','business_name','category_id','title','slug','description','portion','estimated_total_cost','estimated_cost_per_portion','preparation_time','status'];
 protected function casts(): array{return ['estimated_total_cost'=>'decimal:2','estimated_cost_per_portion'=>'decimal:2'];}
 public function umkmProfile(){return $this->belongsTo(UmkmProfile::class);}
 public function category(){return $this->belongsTo(RecipeCategory::class,'category_id');}
 public function ingredients(){return $this->belongsToMany(Ingredient::class,'recipe_ingredients')->withPivot(['quantity','unit','cost_at_time','subtotal_cost'])->withTimestamps();}
 public function steps(){return $this->hasMany(RecipeStep::class)->orderBy('step_number');}
 public function images(){return $this->hasMany(RecipeImage::class);}
 public function reviews(){return $this->hasMany(Review::class);}
 public function bookmarks(){return $this->hasMany(Bookmark::class);}
}
