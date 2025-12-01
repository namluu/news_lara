@extends('layouts.layout')

@section('title', $article['title'])

@section('content')
    <p class="text-lg font-bold">{{ $article['title'] }}</p>
    <div>{{ $article['title'] }}</div>
@endsection
