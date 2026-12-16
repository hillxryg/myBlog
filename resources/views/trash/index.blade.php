@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Trash</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h4 class="mb-3">Users</h4>
    @if ($trashedUsers->isEmpty())
        <p class="text-muted mb-5">No deleted users in Trash.</p>
    @else
        <ul class="list-group list-group-flush mb-5">
            @foreach ($trashedUsers as $user)
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div>
                        <strong>{{ $user->name }}</strong>
                        <span class="text-muted small">
                            &middot; deleted {{ $user->deleted_at->diffForHumans() }}
                        </span>
                    </div>

                    <div>
                        <form method="POST" action="{{ route('trash.update', $user->id) }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="type" value="user">
                            <button type="submit" class="btn btn-link text-success text-decoration-none p-0 me-3">
                                Restore
                            </button>
                        </form>

                        <button type="button"
                                class="btn btn-link text-danger text-decoration-none p-0"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteUserModal{{ $user->id }}">
                            Delete forever
                        </button>

                        <x-delete-modal
                            id="deleteUserModal{{ $user->id }}"
                            title="Delete user?"
                            message="{{ $user->name }} will be permanently removed. The user's blogs and comments will also be removed."
                            action="{{ route('trash.destroy', $user->id) }}"
                            type="user"
                            buttonText="Delete forever"
                        />
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    <h4 class="mb-3">Blogs</h4>
    @if ($trashedBlogs->isEmpty())
        <p class="text-muted">No deleted blogs in Trash.</p>
    @else
        <ul class="list-group list-group-flush">
            @foreach ($trashedBlogs as $blog)
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <div>
                        <strong>{{ $blog->title }}</strong>
                        <span class="text-muted small">
                            &middot; by {{ $blog->user ? $blog->user->name : 'Unknown author' }}
                            &middot; deleted {{ $blog->deleted_at->diffForHumans() }}
                        </span>
                    </div>

                    <div>
                        <form method="POST" action="{{ route('trash.update', $blog->id) }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="type" value="blog">
                            <button type="submit" class="btn btn-link text-success text-decoration-none p-0 me-3">
                                Restore
                            </button>
                        </form>

                        <button type="button"
                                class="btn btn-link text-danger text-decoration-none p-0"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteBlogModal{{ $blog->id }}">
                            Delete forever
                        </button>

                        <x-delete-modal
                            id="deleteBlogModal{{ $blog->id }}"
                            title="Delete blog?"
                            message="{{ $blog->title }} will be permanently removed."
                            action="{{ route('trash.destroy', $blog->id) }}"
                            type="blog"
                            buttonText="Delete forever"
                        />
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection