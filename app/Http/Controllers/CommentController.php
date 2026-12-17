<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Blog;
use App\Models\Comment;

class CommentController extends Controller
{
    /**
     * Store a newly created comment in storage.
     */
    public function store(StoreCommentRequest $request, Blog $blog)
    {
        $blog->comments()->create($request->validated());

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Comment posted.');
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(Comment $comment)
    {
        $blogId = $comment->blog_id;
        $comment->delete();

        return redirect()
            ->route('blogs.show', $blogId)
            ->with('success', 'Comment deleted.');
    }
}
