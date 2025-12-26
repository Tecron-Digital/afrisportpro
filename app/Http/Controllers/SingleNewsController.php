<?php

namespace App\Http\Controllers;

use App\Models\Post;

class SingleNewsController extends Controller
{
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('pages.singlenews', compact('post'));
    }
}
