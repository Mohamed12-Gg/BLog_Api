<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Requests\PostRequest;
use App\Traits\ApiResponseTrait;

class PostController extends Controller
{
    use ApiResponseTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        return $this->success($posts, 'Posts retrieved successfully');
    }

    public function store(PostRequest $request)
    {
        $validated = $request->validated();

        $post = Post::create($validated);
        return $this->success($post, 'Posts retrieved successfully');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        $validated = $request->validated();

        $post->update($validated);
        return $this->success($post, 'post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return $this->success($posts, 'Posts deleted successfully');
    }
}
