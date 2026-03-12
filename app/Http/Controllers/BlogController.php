<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::all(); // Get all contacts
        return view('blog.index', compact('blogs')); // Send to view
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('blog');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the form
        $request->validate([
            'name' => 'required',
            'password' => 'required',
        ]);

        // Save to database
        Blog::create([
            'name' => $request->name,
            'password' => $request->password,
        ]);

        // Redirect back to form with a success message
        return redirect('/blog')->with('success', 'Blog added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        //
    }
}
