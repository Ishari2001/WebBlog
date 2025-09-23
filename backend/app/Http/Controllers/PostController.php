<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostUserLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\PostApprovedMail;
use App\Mail\PostRejectedMail; 

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')
            ->withCount('likes')
            ->get();

        $posts->transform(function ($post) {
            $post->image_url = $post->image
                ? asset('storage/' . $post->image)
                : null;

            if (is_string($post->tags)) {
                $post->tags = array_map('trim', explode(',', $post->tags));
            }

            return $post;
        });

        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'tags'    => 'nullable|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post = new Post([
            'title'   => $request->title,
            'content' => $request->content,
            'tags'    => $request->tags,
            'image'   => $imagePath,
            'status'  => 'pending',
        ]);

        $post->user_id = auth()->id();
        $post->save();

        $post->load('user');
        $post->image_url = $post->image
            ? asset('storage/' . $post->image)
            : null;

        return response()->json([
            'message' => 'Post created successfully',
            'post'    => $post
        ], 201);
    }

    public function myPosts(Request $request)
    {
        $posts = $request->user()->posts()->latest()->get();

        $posts->transform(function ($post) {
            $post->image_url = $post->image
                ? asset('storage/' . $post->image)
                : null;

            if (is_string($post->tags)) {
                $post->tags = array_map('trim', explode(',', $post->tags));
            }

            return $post;
        });

        return response()->json($posts);
    }

 
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $post = Post::with('user')->findOrFail($id);

        $post->status = $request->status;
        $post->save();

        $postAuthor = $post->user; 
        $followers = $postAuthor->followers;

        // ✅ Send email to post author
        if ($post->user && $post->user->email) {
            if ($request->status === 'approved') {
                Mail::to($post->user->email)->send(new PostApprovedMail($post, $post->user));


                // ✅ Send email to followers
                foreach ($followers as $follower) {
                 if ($follower->email) {
                   Mail::to($follower->email)->send(new PostApprovedMail($post, $follower));
                 }
                }

            }

            if ($request->status === 'rejected') {
                Mail::to($post->user->email)->send(new PostRejectedMail($post, $post->user));
            }
        }

        $post->image_url = $post->image
            ? asset('storage/' . $post->image)
            : null;

        return response()->json($post);
    }


    public function toggleLike($id)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $existingLike = PostUserLike::where('user_id', $user->id)
            ->where('post_id', $id)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $likesCount = PostUserLike::where('post_id', $id)->count();
            return response()->json([
                'liked' => false,
                'likes' => $likesCount,
                'message' => 'Post unliked successfully.'
            ]);
        } else {
            PostUserLike::create([
                'user_id' => $user->id,
                'post_id' => $id,
            ]);
            $likesCount = PostUserLike::where('post_id', $id)->count();
            return response()->json([
                'liked' => true,
                'likes' => $likesCount,
                'message' => 'Post liked successfully.'
            ]);
        }
    }

    public function likedPosts()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $likedPostIds = PostUserLike::where('user_id', $user->id)->pluck('post_id');

        return response()->json([
            'liked_post_ids' => $likedPostIds
        ]);
    }
}
