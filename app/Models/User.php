<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'profile_picture',
        'birthday',
        'contact_number',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ✅ Place this method INSIDE the class
    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class, 'user_id');
    }
}
