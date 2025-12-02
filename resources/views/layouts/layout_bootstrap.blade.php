<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>App Name - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <header class="border-bottom lh-1 py-3">
            <div class="row flex-nowrap justify-content-between align-items-center">
                <div class="col-4 pt-1">
                    <a class="blog-header-logo text-body-emphasis text-decoration-none" href="{{ route('home.index') }}">Large</a>
                </div>
                <div class="col-4 text-center"> </div>
                <div class="col-4 d-flex justify-content-end align-items-center">
                    <a class="link-secondary" href="#" aria-label="Search"> <i class="bi bi-search mx-3"></i></a>
                    <a class="btn btn-sm btn-outline-secondary" href="#">Sign up</a>
                </div>
            </div>
        </header>
        <div class="nav-scroller py-1 mb-3 border-bottom">
            <nav class="nav nav-underline justify-content-between">
                @foreach ($categories as $cat)
                    <a href="{{ $cat['url'] }}"
                       class="nav-item nav-link link-body-emphasis {{ request()->has($cat['url']) ? 'active' : '' }}">
                        {{ $cat['name'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        <div class="py-5 text-center text-body-secondary bg-body-tertiary">
            <p>Blog template built for <a href="https://getbootstrap.com/">Bootstrap</a> by <a href="https://x.com/mdo">@mdo</a>.</p>
            <p class="mb-0"><a href="#">Back to top</a></p>
            <p>
                @section('sidebar')
                    <a href="/">Home Page</a>
                    <a href="/about">About</a>
                    <a href="/contact">Contact</a>
                @show
            </p>
        </div>
    </footer>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
