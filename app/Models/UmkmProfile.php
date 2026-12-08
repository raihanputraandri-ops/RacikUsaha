<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class UmkmProfile extends Model {
 protected $fillable=['user_id','business_name','description','address','phone','logo'];
 public function user(){return $this->belongsTo(User::class);}
 public function recipes(){return $this->hasMany(Recipe::class);}
}
