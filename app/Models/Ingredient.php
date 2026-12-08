<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ingredient extends Model {
 protected $fillable=['name','unit','price_per_unit','description'];
 protected function casts(): array{return ['price_per_unit'=>'decimal:2'];}
 public function recipes(){return $this->belongsToMany(Recipe::class,'recipe_ingredients')->withPivot(['quantity','unit','cost_at_time','subtotal_cost'])->withTimestamps();}
}
