<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Blog::with(['user', 'category']);

        // Search blogs by title.
        if ($request->filled('q')) {
            $search = '%' . $request->input('q') . '%';
            $query->where('title', 'LIKE', $search);
        }

        // Filter blogs by author.
        if ($request->filled('author_id')) {
            $query->where('author_id', $request->input('author_id'));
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
        $blog = $query->orderByDesc('date_created')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        // Retrieve authors and categories.
        $users = User::withTrashed()->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('blogs.index', compact('blog', 'users', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $users = User::all();
        return view('blogs.create', compact('users'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $blog = new Blog();
        $blog->title = $request->input('title');
        $blog->description = $request->input('description');
        $blog->author_id = $request->input('users');
        $blog->body = $request->input('body');
        $blog->save();

        return redirect()->route('blogs.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $blog = Blog::find($id);
        return view('blogs.view', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('blogs.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return redirect()->route('blogs.view');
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
