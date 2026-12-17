<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class BlogController extends Controller
{

    private function cleanBody(?string $html): ?string // uses default laravel html sanitizer to clean body html
    {
        if (blank($html)) {
            return $html;
        }

        $sanitizer = new HtmlSanitizer(
            (new HtmlSanitizerConfig())->allowSafeElements()
        );

        return $sanitizer->sanitize($html);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::all();
        $categories = Category::all();

        $blogs = Blog::with(['user', 'category'])
    
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->q . '%';

                $query->where(function ($q) use ($term) {
                    $q->where('title', 'LIKE', $term)
                        ->orWhere('description', 'LIKE', $term)
                        ->orWhereHas('user', function ($userQuery) use ($term) {
                            $userQuery->where('name', 'LIKE', $term);
                        })
                        ->orWhereHas('category', function ($categoryQuery) use ($term) {
                            $categoryQuery->where('display_name', 'LIKE', $term); 
                        });
                });
            })
            
            ->when($request->filled('user'), function ($query) use ($request) {
                $query->where('user_id', $request->user);
            })
            
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            
            ->when($request->filled('tag'), function ($query) use ($request) {
                $query->whereHas('tags', function ($tagQuery) use ($request) {
                    $tagQuery->where('tags.id', $request->tag);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('blogs.index', compact('blogs', 'users', 'categories'));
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
    public function store(StoreBlogRequest $request)
    {
        $data = $request->validated();
        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        $blog = Blog::create($data);
        
        // attach the blog_tag if checked
        $blog->tags()->sync($tags);

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Blog published.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $blog = Blog::with([
            'user',
            'category',
            'tags',
            'comments' => function ($query) {
                $query->with('user')->latest();
            },
        ])->findOrFail($id);

        $users = User::all();

        return view('blogs.view', compact('blog', 'users'));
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
    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        $data = $request->validated();
        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        $blog->update($data);
        $blog->tags()->sync($tags);

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Blog updated.');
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
