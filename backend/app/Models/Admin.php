<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens; // ✅ Required for createToken()

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory; // ✅ Add HasApiTokens here

    protected $fillable = [
        'first_name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
