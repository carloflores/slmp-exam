<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;


use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;

use App\Models\Comment;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request): JsonResponse
    {
        $comment = Comment::create([
            ...$request->validated(),
        ]);

        return response()->json($comment, 201);
    }

    public function destroy(Request $request, Comment $comment): JsonResponse
    {
        $comment->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
