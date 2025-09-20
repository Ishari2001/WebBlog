<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

     protected $fillable = [
        'title',
        'content',
        'tags',
           // if applicable
        'status',     // ✅ Make sure this is included
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
