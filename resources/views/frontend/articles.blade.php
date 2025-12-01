@extends('layouts.layout')

@section('title', 'Articles')

@section('content')
    <p class="text-lg font-bold">This is article list</p>
    <ul class="list-disc">
    @foreach($articles as $article)
        <li><a class="hover:underline" href="{{ route('article', ['id' => $article['id']]) }}">{{ $article['title'] }}</a></li>
    @endforeach
    </ul>
@endsection
