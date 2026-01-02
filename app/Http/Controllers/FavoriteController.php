<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\CreateFavoriteRequest;
use App\Http\Resources\FavoriteResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Response;

/**
 * @group Favorites
 *
 * API endpoints for managing favorites
 */
class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $favorites = $request->user()->favorites()->with('favoritable')->get();

        $posts = $favorites
            ->where('favoritable_type', Post::class)
            ->map(fn($fav) => $fav->favoritable)
            ->filter()
            ->values();

        // Load user relationship for posts
        $posts->load('user');

        $users = $favorites
            ->where('favoritable_type', User::class)
            ->map(fn($fav) => $fav->favoritable)
            ->filter()
            ->values();

        return response()->json([
            'data' => [
                'posts' => PostResource::collection($posts),
                'users' => UserResource::collection($users),
            ]
        ]);
    }

    public function store(CreateFavoriteRequest $request, Post $post)
    {
        $request->user()->favorites()->create(['post_id' => $post->id]);

        return response()->noContent(Response::HTTP_CREATED);
    }

    public function destroy(Request $request, Post $post)
    {
        $favorite = $request->user()->favorites()->where('post_id', $post->id)->firstOrFail();

        $favorite->delete();

        return response()->noContent();
    }
}
