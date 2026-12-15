<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Blog::with(['user', 'category', 'tags']);
        
        // Search blogs by title.
        if ($request->filled('q')) {
            $search = '%' . $request->input('q') . '%';
            $query->where('title', 'LIKE', $search);
        }

        // Filter blogs by user.
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        // Filter blogs by category.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Filter blogs by tag.
        if ($request->filled('tag_id')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->input('tag_id'));
            });
        }

        // Display 9 blogs per page, newest first.
        $blog = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        // Retrieve users and categories.
        $users = User::withTrashed()->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('blogs.index', compact('blog', 'users', 'categories', 'tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        return view('blogs.create', compact('users', 'categories', 'tags'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $blog = Blog::create([
            'user_id' => $request->input('user_id'),
            'category_id' => $request->input('category_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description')
        ]);

        // attach the blog_tag if checked
        if ($request->filled('tags')) {
            $blog->tags()->attach($request->input('tags'));
        }

        return redirect()->route('blogs.index')->with('success', 'Blog has been saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $blog = Blog::with(['user', 'category', 'tags'])->findOrFail($id);
        return view('blogs.view', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $blog = Blog::with(['user', 'category', 'tags'])->findOrFail($id);

        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();
        return view('blogs.edit', compact('blog', 'users', 'categories', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $blog = Blog::findOrfail($id);
        $blog->update([
            'user_id' => $request->input('user_id'),
            'category_id' => $request->input('category_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description')
        ]);

        $blog->tags()->sync($request->input('tags', []));

        return redirect()->route('blogs.show', $blog)->with('success', 'Blog updates has been saved!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog moved to trash.');
    }
}
