@extends('layouts.main')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col">
            <h1>Edit Blog</h1>
        </div>
    </div>

    <form id="blog-form" action="{{ route('blogs.update', $blog->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" id="title" name="title" value="{{ $blog->title }}" class="form-control" placeholder="Enter title">
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="user_id" class="form-label">Author</label>
                <select id="user_id" name="user_id" class="form-select">
                    <option value="">Select an author</option>
                    @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ $blog->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">No category</option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $blog->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->display_name }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Tags</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach ($tags as $tag)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}" {{ $blog->tags->contains($tag->id) ? 'checked' : '' }}>
                    <label class="form-check-label" for="tag-{{ $tag->id }}">
                        {{ $tag->display_name }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="2" maxlength="255" class="form-control" placeholder="Enter a short description here...">{{ $blog->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="form-label">Body</label>
            <div id="editor" style="height: 250px;" class="bg-white"></div>
            <textarea name="body" id="body" class="d-none">{{ $blog->body }}</textarea>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-dark">Save changes</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const icons = Quill.import('ui/icons');
        icons['undo'] = '<i class="bi bi-arrow-counterclockwise"></i>';
        icons['redo'] = '<i class="bi bi-arrow-clockwise"></i>';

        const quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Write your blog post here...',
            modules: {
                toolbar: {
                    container: [
                        [{
                            'header': [1, 2, 3, false]
                        }],
                        ['bold', 'italic', 'strike'],
                        ['link', 'blockquote'],
                        [{
                            'list': 'bullet'
                        }, {
                            'list': 'ordered'
                        }],
                        ['undo', 'redo']
                    ],
                    handlers: {
                        undo: function() {
                            this.quill.history.undo();
                        },
                        redo: function() {
                            this.quill.history.redo();
                        }
                    }
                }
            }
        });

        const hiddenBody = document.getElementById('body');

        // load existing saved HTML into Quill
        if (hiddenBody.value) {
            quill.root.innerHTML = hiddenBody.value;
        }

        // copy updated Quill HTML back to the hidden textarea on submit
        document.getElementById('blog-form').addEventListener('submit', function() {
            hiddenBody.value = quill.getText().trim().length === 0 ? '' : quill.root.innerHTML;
        });
    });
</script>
@endpush