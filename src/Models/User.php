<?php

namespace Src\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Src\Models\Role;

class User extends Authenticatable
{
    use HasApiTokens, SoftDeletes, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password'
    ];
    
    protected $hidden = [];

    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'user_id',
            'role_id'
        );
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function riderOrders()
    {
        return $this->hasMany(Order::class, 'rider_id');
    }
}
