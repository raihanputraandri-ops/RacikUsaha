<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
 use Notifiable;
 protected $fillable=['name','email','password','role_id'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['email_verified_at'=>'datetime','password'=>'hashed']; }
 public function role(){ return $this->belongsTo(Role::class); }
 public function umkmProfile(){ return $this->hasOne(UmkmProfile::class); }
 public function reviews(){ return $this->hasMany(Review::class); }
 public function bookmarks(){ return $this->hasMany(Bookmark::class); }
 public function hasRole(string $role): bool { return $this->role?->name === $role; }
}
