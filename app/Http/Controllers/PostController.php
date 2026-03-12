<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Actions\Post\CreatePostAction;
use App\Actions\Post\UpdatePostAction;
use App\Actions\Post\DeletePostAction;

class PostController extends Controller
{
    /**
     * Display a listing of posts.
     */
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new post.
     * Only accessible to admins
     */
    public function create()
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('posts.index')
                             ->with('error', 'You do not have permission to create posts.');
        }

        return view('posts.create');
    }

    /**
     * Store a newly created post.
     */
    public function store(StorePostRequest $request, CreatePostAction $createPost)
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('posts.index')
                             ->with('error', 'You do not have permission to create posts.');
        }

        $post = $createPost->execute($request->validated());

        return redirect()->route('posts.index')
                         ->with('success', 'Post created successfully!');
    }

    /**
     * Show the form for editing a post.
     * Only admins can edit
     */
    public function edit(Post $post)
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('posts.index')
                             ->with('error', 'You do not have permission to edit posts.');
        }

        return view('posts.edit', compact('post'));
    }

    /**
     * Update a post in storage.
     */
    public function update(UpdatePostRequest $request, Post $post, UpdatePostAction $updatePost)
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('posts.index')
                             ->with('error', 'You do not have permission to update posts.');
        }

        $updatePost->execute($post, $request->validated());

        return redirect()->route('posts.index')
                         ->with('success', 'Post updated successfully!');
    }

    /**
     * Delete a post from storage.
     */
    public function destroy(Post $post, DeletePostAction $deletePost)
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('posts.index')
                             ->with('error', 'You do not have permission to delete posts.');
        }

        $deletePost->execute($post);

        return redirect()->route('posts.index')
                         ->with('success', 'Post deleted successfully!');
    }

    /**
     * Display a single post.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }
}