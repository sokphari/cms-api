<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    //
     // Get all comments
    public function index()
    {
        $comments = Comment::with('post', 'user')->get();
        return response()->json($comments);
    }

    // Create new comment
    public function store(Request $request)
    {
        $request->validate([
            'post_id' => 'required|exists:posts,id',
            'user_id' => 'nullable|exists:users,id',
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150',
            'content' => 'required|string',
            'status' => 'required|integer|in:0,1',
        ]);

        $comment = Comment::create($request->all());
        return response()->json($comment, 201);
    }

    // Show single comment
    public function show(Comment $comment)
    {
        $comment->load('post', 'user');
        return response()->json($comment);
    }

    // Update comment
    public function update(Request $request, Comment $comment)
    {
        $request->validate([
            'content' => 'sometimes|required|string',
            'status' => 'sometimes|required|integer|in:0,1',
        ]);

        $comment->update($request->only('content', 'status'));
        return response()->json($comment);
    }

    // Delete comment
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return response()->json(['message' => 'Comment deleted']);
    }
}
