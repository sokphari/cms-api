<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{


   

    // ✅ Get all posts

    public function index(Request $request)
    {
        $categorySlug = $request->query('category');

        $query = Post::with('category', 'user');

        if ($categorySlug) {
            $query->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        $posts = $query->get();
        return response()->json($posts);
    }
    // public function index()
    // {
    //     $posts = Post::with('category', 'user')->get();
    //     return response()->json($posts);
    // }

    // ✅ Create new post
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|integer|in:0,1',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // ✅ image validation
        ]);

         $slug = Str::slug($request->title);
        $count = \App\Models\Post::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $imageUrl = null;

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('posts'), $filename);

            // ✅ Store the full URL instead of just filename
            $imageUrl = url('posts/' . $filename);
        }

          $post = Post::create([
        'user_id' => $request->user_id,
        'category_id' => $request->category_id,
        'title' => $request->title,
        'slug' => $slug,
        'content' => $request->content,
        'thumbnail' => $imageUrl,
        'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }

    // ✅ Show single post
    public function show(Post $post)
    {
        $post->load('category', 'user');
        return response()->json($post);
    }

    // ✅ Update post

    public function update(Request $request, Post $post){
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'status' => 'sometimes|required|integer|in:0,1',
            'category_id' => 'sometimes|required|exists:categories,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ Handle image update and generate full URL
        if ($request->hasFile('thumbnail')) {
            // Delete old image if exists
            if ($post->thumbnail && file_exists(public_path('posts/' . basename($post->thumbnail)))) {
                unlink(public_path('posts/' . basename($post->thumbnail)));
            }

            $file = $request->file('thumbnail');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('posts'), $filename);
            $imageUrl = url('posts/' . $filename);
        } else {
            $imageUrl = $post->thumbnail; // Keep old if not uploaded
        }

        // ✅ Update post fields
        $post->update([
            'title' => $request->title ?? $post->title,
            'slug' => Str::slug($request->title ?? $post->title),
            'content' => $request->content ?? $post->content,
            'status' => $request->status ?? $post->status,
            'category_id' => $request->category_id ?? $post->category_id,
            'thumbnail' => $imageUrl,
        ]);

        return response()->json([
            'message' => 'Post updated successfully',
            'post' => $post
        ]);
    }


    // ✅ Delete post
    public function destroy(Post $post)
    {
        // Delete the image file from storage
        if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
            Storage::disk('public')->delete($post->thumbnail);
        }

        $post->delete();
        return response()->json(['message' => 'Post deleted successfully']);
    }
}
