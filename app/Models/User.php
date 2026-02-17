<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'login',
        'password',
        'full_name',
        'phone',
        'email',
        'role'
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
