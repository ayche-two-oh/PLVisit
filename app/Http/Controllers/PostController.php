<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Show all posts (admin announcements).
     */
    public function index()
    {
        $posts = Post::latest()->paginate(7);
        return view('admin.announcement', compact('posts'));
    }

    /**
     * Delete a post.
     */
    public function deletePost(Post $post)
    {
        if (Auth::user()->id === $post->user_id || Auth::user()->role === 'admin') {
            $post->delete();
            return redirect()->route('admin.announcement')->with('message', 'Announcement deleted successfully!');
        }

        return redirect()->route('admin.announcement')->with('message', 'You do not have permission to delete this post!');
    }

    /**
     * Show the edit form for the post.
     */
    public function ShowEditScreen(Post $post)
    {
        if (Auth::user()->id !== $post->user_id && Auth::user()->role !== 'admin') {
            return redirect('/')->with('message', 'You do not have permission to edit this post!');
        }

        return view('admin.edit-post', ['post' => $post]);
    }

    /**
     * Update a post.
     */
    public function updatePost(Post $post, Request $request)
    {
        if (Auth::user()->id !== $post->user_id && Auth::user()->role !== 'admin') {
            return redirect('/')->with('message', 'You do not have permission to edit this post!');
        }

        $validatedData = $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);

        $validatedData['title'] = strip_tags($validatedData['title']);
        $validatedData['body'] = strip_tags($validatedData['body']);
        $post->update($validatedData);

        return redirect()->route('admin.announcement')->with('message', 'Announcement updated successfully!');
    }

    /**
     * Create a new post (admin only).
     */
    public function createPost(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Unauthorized action');
        }

        $validatedData = $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);

        $validatedData['title'] = strip_tags($validatedData['title']);
        $validatedData['body'] = strip_tags($validatedData['body']);
        $validatedData['user_id'] = auth()->id();

        Post::create($validatedData);

        return redirect()->route('admin.announcement')->with('message', 'Announcement created successfully!');
    }
}