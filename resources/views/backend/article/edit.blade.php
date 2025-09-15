@extends('backend.layout')

@section('title', 'Article Edit' . $article->name)

@section('content')
<p><a href="{{ route('backend.article.index') }}" class="btn btn-primary">Back to articles</a></p>

<form method="POST" action="{{ route('backend.article.update', $article->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Name: </label>
        <input type="text" class="form-control" name="name" id="name" value="{{ $article->name }}">
    </div>
    <div class="mb-3">
        <label for="url" class="form-label">Url: </label>
        <input type="text" class="form-control" name="url" value="{{ $article->url }}">
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Category: </label>
        <select name="category_id" id="category_id" class="form-control">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{  $category->id === $article->category_id ? 'selected' : ''}}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <span>Enable: </span>
        <label for="yes">Yes</label>
        <input type="radio" name="enabled" id="yes" value="1" {{ $article->enabled ? 'checked' : '' }}>
        <label for="no">No</label>
        <input type="radio" name="enabled" id="no" value="0" {{ !$article->enabled ? 'checked' : '' }}>
    </div>
    <div class="mb-3">
        <textarea name="content" cols="100" rows="10" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
@endsection
