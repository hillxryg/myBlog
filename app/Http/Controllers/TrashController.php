<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trashedUsers = User::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->get();

        $trashedBlogs = Blog::onlyTrashed()
            ->with('user')
            ->orderByDesc('deleted_at')
            ->get();

        return view('trash.index', compact('trashedUsers', 'trashedBlogs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if ($request->input('type') === 'user') {
            User::withTrashed()->findOrFail($id)->restore();
            return redirect()->route('trash.index')->with('success', 'User restored');
        }

        Blog::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('trash.index')->with('success', 'Blog restored');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        if ($request->input('type') === 'user') {
            Comment::where('user_id', '=', $id)->delete();
            $userBlogs = Blog::withTrashed()->where('author_id', '=', $id)->get();
            foreach ($userBlogs as $blog) {
                Comment::where('blog_id', '=', $blog->id)->delete();
                $blog->forceDelete();
            }

            User::onlyTrashed()->find($id)->forceDelete();
            return redirect()->route('trash.index')->with('success', 'User permanently deleted');
        }

        Comment::where('blog_id', '=', $id)->delete();
        Blog::onlyTrashed()->find($id)->forceDelete();
        return redirect()->route('trash.index')->with('success', 'Blog permanently deleted');
    }
}