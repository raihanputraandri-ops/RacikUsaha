<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RecipeImage extends Model {
 protected $fillable=['recipe_id','image_path','caption','is_primary'];
 protected function casts(): array{return ['is_primary'=>'boolean'];}
 public function recipe(){return $this->belongsTo(Recipe::class);}
}
