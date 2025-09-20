<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Return all approved blog posts.
     *
     * @return \Illuminate\Http\JsonResponse
     */
  public function approvedBlogs()
{
    // Fetch approved posts with their user (author) and like count
    $approvedPosts = Post::with('user:id,username,first_name,last_name')
        ->withCount('likes') // ✅ Include like count
        ->where('status', 'approved')
        ->get();

    // Transform each post
    $normalizedPosts = $approvedPosts->map(function ($post) {
        // Normalize tags: "react,laravel" => ['react', 'laravel']
        if (is_string($post->tags)) {
            $post->tags = array_map('trim', explode(',', $post->tags));
        } elseif (!is_array($post->tags)) {
            $post->tags = [];
        }

        // Add full image URL (if image exists)
        $post->image_url = $post->image ? asset('storage/' . $post->image) : null;

        // Add author ID
        $post->author_id = $post->user->id ?? null;

        // Add author name (prefer username if available)
        $post->author = $post->user->username
            ?? trim($post->user->first_name . ' ' . $post->user->last_name)
            ?? 'Unknown';

        // Remove the user relation to simplify response
        unset($post->user);

        return $post;
    });

    return response()->json($normalizedPosts);
}

}
