@extends('layouts.main')

@section('content')
<div class="row mb-3">
    <div class="col">
        <a href="{{ route('blogs.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left"></i> Back to blogs
        </a>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-start mb-2">
            <h1 class="mb-0">{{ $blog->title }}</h1>

            <div class="d-flex gap-2">
                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-dark">
                    Edit
                </a>
                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteBlogModal" title="Delete blog">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-4">
            <span>By <strong>{{ $blog->user->name }}</strong></span>
            <span>&middot;</span>
            <span>{{ $blog->created_at->format('M d, Y') }}</span>

            @if ($blog->category)
            <span>&middot;</span>
            <span class="badge bg-secondary">{{ $blog->category->display_name }}</span>
            @endif

            @foreach ($blog->tags as $tag)
            <a href="{{ route('blogs.index', ['tag' => $tag->id]) }}" class="badge bg-light text-dark border text-decoration-none">
                #{{ $tag->display_name }}
            </a>
            @endforeach
        </div>

        <div class="blog-body">
            {!! $blog->body !!}
        </div>
    </div>
</div>


<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h4 class="mb-4">Comments ({{ $blog->comments->count() }})</h4>

        @forelse ($blog->comments as $comment)
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <strong>{{ $comment->user->name }}</strong>
                    <span class="text-muted small ms-2">{{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <button
                    type="button"
                    class="btn btn-sm btn-link text-danger text-decoration-none p-0"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteCommentModal-{{ $comment->id }}"
                    title="Delete comment">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <p class="mb-0 mt-2">{{ $comment->body }}</p>
        </div>

        <x-delete-modal
            id="deleteCommentModal-{{ $comment->id }}"
            title="Delete comment?"
            message="This comment will be removed."
            :action="route('comments.destroy', $comment->id)"
            buttonText="Delete" />
        @empty
        <p class="text-muted mb-4">No comments yet.</p>
        @endforelse

        <hr class="my-4">
        <form action="{{ route('comments.store', $blog->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="user_id" class="form-label">Comment as</label>
                <select id="user_id" name="user_id" class="form-select" required>
                    <option value="">Select a user</option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="comment_body" class="form-label">Comment</label>
                <textarea
                    id="comment_body"
                    name="body"
                    rows="3"
                    maxlength="1000"
                    class="form-control"
                    placeholder="Write a comment..."
                    required></textarea>
            </div>

            <button type="submit" class="btn btn-dark">Post comment</button>
        </form>
    </div>
</div>


<x-delete-modal
    id="deleteBlogModal"
    title="Delete blog?"
    message="This blog will be moved to Trash and can be restored."
    :action="route('blogs.destroy', $blog->id)"
    buttonText="Delete" />
@endsection