<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{

   public function index(): JsonResponse
{
    $posts = Post::with('user') // if you want to show author name
                 ->orderBy('created_at', 'desc')
                 ->get();

    return response()->json($posts);
}

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'tags' => 'nullable|string',
        ]);

        $post = $request->user()->posts()->create([
            'title' => $request->title,
            'content' => $request->content,
            'tags' => $request->tags,
        ]);

        return response()->json($post, 201);
    }

    public function myPosts(Request $request)
    {
        $posts = $request->user()->posts()->latest()->get();
        return response()->json($posts);
    }


public function updateStatus($id, Request $request): JsonResponse
{
    $post = Post::find($id);
    if (!$post) {
        return response()->json(['error' => 'Post not found'], 404);
    }

    $validated = $request->validate([
        'status' => 'required|in:pending,approved,rejected',
    ]);

    $post->status = $validated['status'];
    $post->save();

    return response()->json($post);
}



}
