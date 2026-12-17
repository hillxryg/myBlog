@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Users</h1>
        <a href="{{ route('users.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg"></i> New User</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center mb-4">
        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Search name or email">
            </div>
        </div>

        <div class="col-md-3">
            <select class="form-select" name="status_id">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                    {{ $status->display_name }}
                </option>
                @endforeach
                <option value="none" {{ request('status_id') == 'none' ? 'selected' : '' }}>No status</option>
            </select>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </div>

        <div class="col-auto">
            <a href="{{ route('users.index') }}" class="btn btn-link text-muted text-decoration-none">Reset</a>
        </div>
    </form>

    @if ($users->isEmpty())
    <p class="text-muted">No users found.</p>
    @else
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="text-muted small">
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Blogs</th>
                    <th class="text-end"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td class="text-muted">{{ $user->email }}</td>

                    <td>
                        <span class="badge {{ $user->status_id == 1 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill">
                            {{ $user->status?->display_name ?? 'No status' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-primary-subtle text-primary">
                            {{ $user->blogs_count }} {{ $user->blogs_count == 1 ? 'blog' : 'blogs' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('users.edit', $user->id) }}" class="text-decoration-none me-3">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        <button type="button"
                            class="btn btn-link text-danger text-decoration-none p-0"
                            data-bs-toggle="modal"
                            data-bs-target="#softDeleteUser{{ $user->id }}">
                            <i class="bi bi-trash3"></i>
                        </button>

                        <x-delete-modal
                            id="softDeleteUser{{ $user->id }}"
                            title="Delete user?"
                            message="{{ $user->name }} will be moved to Trash. You can restore it later."
                            action="{{ route('users.destroy', $user->id) }}" />
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection