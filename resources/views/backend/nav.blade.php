<ul class="nav flex-column">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('backend') ? 'active' : ''}}"
           href="{{ route('backend') }}">
            <i class="bi bi-house"></i>
            Dashboard
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('backend.category.*') ? 'active' : ''}}"
           href="{{ route('backend.category.index') }}">
            <i class="bi bi-tags"></i>
            Category
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('backend.article.*') ? 'active' : ''}}"
           href="{{ route('backend.article.index') }}">
            <i class="bi bi-file-earmark"></i>
            Article
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('backend.admin.*') ? 'active' : ''}}"
           href="{{ route('backend.admin.index') }}">
            <i class="bi bi-person"></i>
            Admin
        </a>
    </li>
</ul>
