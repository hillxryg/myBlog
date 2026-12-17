@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row mb-3 align-items-center">
        <div class="col-md-10">
            <h1>Blogs</h1>
        </div>
        <div class="col-md-2 text-md-end">
            <a href="{{ route('blogs.create') }}" class="btn btn-dark">
                <i class="bi bi-plus-lg"></i> New Blog
            </a>
        </div>
    </div>

    <form action="{{ route('blogs.index') }}" method="GET" class="d-flex gap-2 mb-4">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title...">
        </div>

        <select name="user" class="form-select w-auto">
            <option value="">All authors</option>
            @foreach ($users as $user)
            <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
            @endforeach
        </select>

        <select name="category" class="form-select w-auto">
            <option value="">All categories</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                {{ $category->display_name }}
            </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-outline-secondary">Filter</button>
    </form>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 mb-3">
        @forelse($blogs as $blog)
        <div class="col">
            <div class="card h-100">
                <div class="card-body d-flex flex-column">
                    @if ($blog->category)
                    <div class="mb-2">
                        <span class="badge text-bg-primary">{{ $blog->category->display_name }}</span>
                    </div>
                    @endif

                    <h5 class="card-title">
                        <a href="{{ route('blogs.show', $blog->id) }}" class="text-decoration-none text-dark stretched-link">
                            {{ $blog->title }}
                        </a>
                    </h5>
                    <p class="card-text text-muted">{{ Str::limit($blog->description, 90) }}</p>

                    <div class="mt-auto">
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">{{ $blog->user->name }} | {{ $blog->created_at->format('M d, Y') }}</small>

                            <div class="d-flex gap-1 position-relative z-2">
                                <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteBlogModal-{{ $blog->id }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-delete-modal
            id="deleteBlogModal-{{ $blog->id }}"
            title="Delete blog?"
            message="'{{ $blog->title }}' will be moved to Trash and can be restored."
            :action="route('blogs.destroy', $blog->id)"
            type="soft"
            buttonText="Delete" />
        @empty
        <div class="col-12">
            <p class="text-muted">No blogs found.</p>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-start align-items-center gap-3 mt-3">
    <ul class="pagination mb-0">
            @foreach ($blogs->withQueryString()->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $blogs->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
        </ul>
        <small class="text-muted">Showing {{ $blogs->firstItem() }}–{{ $blogs->lastItem() }} of {{ $blogs->total() }}</small>
    </div>

</div>
@endsection