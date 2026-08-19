<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Requests\PostRequest;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return response()->json([
            'posts' => $posts,
            'message' => 'Posts retrieved successfully',
        ]);
    }

    public function store(PostRequest $request)
    {
        $validated = $request->validated();

        $post = Post::create($validated);

        return response()->json([
            'post' => $post,
            'message' => 'Post created successfully',
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        $validated = $request->validated();

        $post->update($validated);

        return response()->json([
            'post' => $post,
            'message' => 'Post updated successfully',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }
}
