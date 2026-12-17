@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col">
            <h1>Create Blog</h1>
        </div>
    </div>

    <form id="blog-form" action="{{ route('blogs.store') }}" method="POST">
        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" id="title" name="title" class="form-control" placeholder="Enter title">
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="user_id" class="form-label">Author</label>
                <select id="user_id" name="user_id" class="form-select">
                    <option value="">Select an author</option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">No category</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->display_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Tags</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach ($tags as $tag)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}">
                    <label class="form-check-label" for="tag-{{ $tag->id }}">
                        {{ $tag->display_name }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="2" maxlength="255" class="form-control" placeholder="Enter a short description here..."></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Body</label>
            <div id="editor" style="height: 250px;" class="bg-white"></div>
            <textarea name="body" id="body" class="d-none"></textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-dark">Publish blog</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Write your blog post here...',
            modules: {
                toolbar: [
                    [{
                        'header': [1, 2, 3, false]
                    }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{
                        'list': 'ordered'
                    }, {
                        'list': 'bullet'
                    }],
                    ['link', 'blockquote', 'code-block'],
                    ['clean']
                ]
            }
        });

        const hiddenBody = document.getElementById('body');

        document.getElementById('blog-form').addEventListener('submit', function() {
            hiddenBody.value = quill.getText().trim().length === 0 ? '' : quill.root.innerHTML;
        });
    });
</script>
@endpush