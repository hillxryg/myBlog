@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit user</h1>

    <form class="row g-3" method="POST" action="{{ route('users.update', $user->id) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="col-md-6">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
        </div>
        <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
        </div>
        <div class="col-md-4">
            <label for="status_id" class="form-label">Status</label>
            <select class="form-select" id="status_id" name="status_id">
            <option selected value=""></option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}">{{ $status->display_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <button class="btn btn-dark" type="submit">Save changes</button>
            <a href="{{ route('users.index') }}" class="btn btn-link text-muted text-decoration-none">Cancel</a>
        </div>
    </form>
</div>
@endsection