<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Return all approved blogs.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function approvedBlogs()
    {
        $approvedPosts = Post::where('status', 'approved')->get();

        // Normalize tags if they're stored as comma-separated strings
        $normalizedPosts = $approvedPosts->map(function ($post) {
            // Convert string tags like "react,laravel" to ['react', 'laravel']
            if (is_string($post->tags)) {
                $post->tags = array_map('trim', explode(',', $post->tags));
            } elseif (!is_array($post->tags)) {
                // Fallback if tags are null or some other format
                $post->tags = [];
            }

            return $post;
        });

        return response()->json($normalizedPosts);
    }
}
