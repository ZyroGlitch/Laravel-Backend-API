<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function index()
    {
        return Posts::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required'
        ]);

        // return 'Data Validation Success';

        // Save Data to the model -> database
        $post = Posts::create($data);

        return ['store_post' => $post];
    }

    public function show(int $post_id)
    {
        // Fetch specific record
        $post = Posts::findOrFail($post_id);

        return $post;
    }

    public function edit()
    {
    }

    public function update(Request $request, int $post_id)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $post = Posts::findOrFail($post_id);
        $post->update($data);

        return $post;
    }

    public function delete(int $post_id)
    {
        $post = Posts::findOrFail($post_id);
        $post->delete();

        return "Post ID #{$post_id} deleted successfully!";
    }
}