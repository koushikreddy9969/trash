<?php

namespace Src\Models;

use Illuminate\Database\Eloquent\Model;
use Src\Models\Role;
use Src\Models\User;

class UserRole extends Model
{
    
    protected $table = 'user_roles';

    protected $fillable = [
        'user_id',
        'role_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}