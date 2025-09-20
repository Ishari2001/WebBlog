<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'summary',
        'tags',
        'status', // 'pending', 'approved', etc.
    ];

    // 👇 This will cast 'tags' JSON column into a PHP array
    protected $casts = [
        'tags' => 'array',
    ];
}
