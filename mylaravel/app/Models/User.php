<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use Notifiable;

    protected $fillable = ['login', 'password', 'fio', 'phone', 'email', 'is_admin'];
    protected $hidden = ['password'];

    public function applications() {
        return $this->hasMany(Application::class);
    }

    public function reviews() {
        return $this->hasMany(Review::class);
    }
}