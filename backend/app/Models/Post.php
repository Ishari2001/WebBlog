<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;  // Make sure to import User model

class Post extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'title',
        'content',
        'tags',
        'image',
        'status',
        'user_id',  // Important: to assign post to user
    ];

    /**
     * Define relationship: Post belongs to a User (author).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
   // app/Models/Post.php
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}
// app/Models/Post.php

public function likes()
{
    return $this->hasMany(PostUserLike::class);
}




}
