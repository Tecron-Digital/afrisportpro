<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PostCategory;

class PostCategoryController extends Controller
{
    public function index()
    {
        $categories = PostCategory::all();
        return view('admin.post_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.post_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:post_categories|max:255',
            'description' => 'nullable',
        ]);

        $category = new PostCategory();
        $category->name = $request->input('name');
        $category->description = $request->input('description');
        $category->save();

        return back()->with('success', 'Post category created successfully.');
    }

    public function edit(PostCategory $postCategory)
    {
        return view('admin.post_categories.edit', compact('postCategory'));
    }

    public function update(Request $request, PostCategory $postCategory)
    {
        $request->validate([
            'name' => 'required|max:255|unique:post_categories,name,' . $postCategory->id,
            'description' => 'nullable',
        ]);

        $postCategory->name = $request->input('name');
        $postCategory->description = $request->input('description');
        $postCategory->save();

        return back()->with('success', 'Post category updated successfully.');
    }

    public function destroy(PostCategory $postCategory)
    {
        $postCategory->delete();
        return back()->with('success', 'Post category deleted successfully.');
    }

    public function show(PostCategory $postCategory)
    {
        return view('admin.post-categories.show', compact('postCategory'));
    }
}
