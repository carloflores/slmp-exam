<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;

use App\Models\Post;

class PostController extends Controller
{

    public function __construct()
    {
        $this->authorizeResource(Post::class, 'post');
    }

    public function index(): JsonResponse
    {
        return response()->json(
            Post::with('user')->latest()->paginate(10)
        );
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $post = Post::create([
            'user_id' => $request->user()->id,
            ...$request->validated(),
        ]);

        return response()->json($post, 201);
    }

    public function show(Post $post): JsonResponse
    {
        return response()->json(
            $post->load([
                'user',
                'comments'
            ])
        );
    }

    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $post->update($request->validated());
        return response()->json($post);
    }

    public function destroy(Request $request, Post $post): JsonResponse
    {
        $post->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
