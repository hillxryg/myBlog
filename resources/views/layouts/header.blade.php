<nav class="navbar navbar-expand-lg border-bottom bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">MyBlog</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{  request()->routeIs('blogs.index') ? 'active' : '' }}" href="{{ route('blogs.index') }}">Blogs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blogs.create') ? 'active' : '' }}" href="{{ route('blogs.create') }}">New Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('trash.index') ? 'active' : '' }}" href="{{ route('trash.index') }}">Trash</a>
                </li>
            </ul>
        </div>
    </div>
</nav>