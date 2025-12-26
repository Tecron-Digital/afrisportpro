<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function create()
    {
        $categories = PostCategory::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:255',
            'status' => 'required|in:draft,published,archived',
            'tags' => 'nullable|string',
            'category_id' => 'nullable|exists:post_categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $post = new Post();
        $post->title = $request->input('title');
        $post->slug = Str::slug($request->input('title'));
        $post->content = $request->input('content');
        $post->author = $request->input('author');
        $post->status = $request->input('status');
        $post->tags = $request->input('tags');
        $post->category_id = $request->input('category_id');
        if ($request->hasFile('featured_image')) {
            $post->featured_image = $request->file('featured_image')->store('news', 'public');
        }
        $post->save();

        return redirect()->route('admin.posts.create')->with('success', 'Post created successfully.');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = PostCategory::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:255',
            'status' => 'required|in:draft,published,archived',
            'tags' => 'nullable|string',
            'category_id' => 'nullable|exists:post_categories,id',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $post->title = $request->input('title');
        $post->slug = \Str::slug($request->input('title'));
        $post->content = $request->input('content');
        $post->author = $request->input('author');
        $post->status = $request->input('status');
        $post->tags = $request->input('tags');
        $post->category_id = $request->input('category_id');
        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                \Storage::disk('public')->delete($post->featured_image);
            }
            $post->featured_image = $request->file('featured_image')->store('news', 'public');
        }
        $post->save();

        return redirect()->route('admin.posts.edit', $post->id)->with('success', 'Post updated successfully.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('admin.posts.create')->with('success', 'Post deleted successfully.');
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('admin.posts.show', compact('post'));
    }
}
