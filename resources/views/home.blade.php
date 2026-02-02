@extends('layouts.layout_bootstrap')

@section('title', 'HomePage')

@section('content')
    <div class="mb-4 rounded text-body-emphasis container border-bottom pb-4">
        @if ($firstHotArticle)
        <div class="row">
            <div class="col-sm p-0">
                <a href="{{ $firstHotArticle->url }}"><img src="{{ asset('img/'. $firstHotArticle->image_url) }}" alt=""></a>
            </div>
            <div class="col-sm ms-4">
                <h1 class="">
                    <a href="{{ $firstHotArticle->url }}" class="text-decoration-none link-body-emphasis">
                        {{ $firstHotArticle->name }}
                    </a>
                </h1>
                <p class="lead my-3">{{ Str::words($firstHotArticle->content, 40, '...') }}</p>
                <small class="text-body-secondary">{{ $firstHotArticle->created_at->diffForHumans() }}</small>
            </div>
        </div>
        @endif
    </div>
    <div class="row mb-4 border-bottom">
        @foreach($secondHotArticles as $article)
        <div class="col-md-6">
            <div class="row g-0 overflow-hidden flex-md-row mb-4 position-relative">
                <div class="col-auto d-none d-lg-block">
                    <a href="{{ $article->url }}"><img src="{{ asset('img/'.$article->image_url) }}" alt="" width="200"></a>
                </div>
                <div class="col ms-4 d-flex flex-column position-static">
                    <strong class="d-inline-block mb-2 text-primary-emphasis">
                        <a href="{{ $article->url }}" class="text-decoration-none link-body-emphasis">{{ $article->name }}</a>
                    </strong>
                    <p class="card-text mb-auto">{{ Str::words($article->content, 40, '...') }}</p>
                    <small class="text-body-secondary">{{ $article->created_at->diffForHumans() }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="row g-5">
        <div class="col-md-7">
            @for($i = 0; $i < 5; $i++)
            <article class="blog-post">
                <div class="row">
                    <div class="col-auto d-none d-lg-block">
                        <svg aria-label="Placeholder: Thumbnail" class="bd-placeholder-img " width="200" role="img" height="130" xmlns="http://www.w3.org/2000/svg"><title>Placeholder</title><rect width="100%" height="100%" fill="#777"></rect><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                    </div>
                    <div class="col">
                        <h6 class="link-body-emphasis mb-2"><a href="#" class="text-decoration-none link-body-emphasis">Sample blog post Sample blog post</a></h6>
                        <p>This is some additional paragraph placeholder content. It has been written to fill the available space and show how a longer snippet of text affects the surrounding content. We'll repeat it often to keep the demonstration flowing.</p>
                    </div>
                </div>
            </article>
            @endfor
            <nav class="blog-pagination" aria-label="Pagination"> <a class="btn btn-outline-primary rounded-pill" href="#">Older</a> <a class="btn btn-outline-secondary rounded-pill disabled" aria-disabled="true">Newer</a> </nav>
        </div>
        <div class="col-md-5">
            <div class="position-sticky" style="top: 2rem;">
                <div>
                    <ul class="list-unstyled">
                        @for($i = 0; $i < 5; $i++)
                        <li>
                            <a class="d-flex flex-column flex-lg-row gap-3 align-items-start align-items-lg-center py-3 link-body-emphasis text-decoration-none" href="#">
                                <svg aria-hidden="true" class="bd-placeholder-img " height="96" preserveAspectRatio="xMidYMid slice" width="100%" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#777"></rect></svg>
                                <div class="col-lg-8">
                                    <h6 class="mb-0">Những dự án metro và cao tốc tăng kết nối TP.HCM - sân bay Long Thành</h6>
                                </div>
                            </a>
                        </li>
                        @endfor
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
