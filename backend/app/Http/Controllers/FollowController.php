<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function follow($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        if ($user->id == $id) {
            return response()->json(['message' => 'You cannot follow yourself'], 400);
        }

        // Check if target user exists
        $author = User::find($id);
        if (!$author) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $alreadyFollowing = Follow::where('follower_id', $user->id)
            ->where('followed_id', $id)
            ->exists();

        if ($alreadyFollowing) {
            return response()->json(['message' => 'Already following'], 409);
        }

        Follow::create([
            'follower_id' => $user->id,
            'followed_id' => $id,
        ]);

        return response()->json(['message' => 'Followed successfully'], 200);
    }

    public function unfollow($id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $follow = Follow::where('follower_id', $user->id)
            ->where('followed_id', $id)
            ->first();

        if (!$follow) {
            return response()->json(['message' => 'Not following this user'], 400);
        }

        $follow->delete();

        return response()->json(['message' => 'Unfollowed successfully'], 200);

        
    }
     public function getFollowedAuthors(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Get IDs of authors that this user is following
        $followedIds = Follow::where('follower_id', $user->id)
                             ->pluck('followed_id')
                             ->toArray();

        return response()->json([
            'followed_author_ids' => $followedIds
        ], 200);
    }
}
