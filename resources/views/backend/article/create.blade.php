@extends('backend.layout')

@section('title', 'Article Create')

@section('content')
<p><a href="{{ route('backend.article.index') }}" class="btn btn-primary">Back to articles</a></p>

<form method="POST" action="{{ route('backend.article.store') }}">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Name: </label>
        <input type="text" name="name" id="name" class="form-control">
    </div>
    <div class="mb-3">
        <label for="url" class="form-label">Url: </label>
        <input type="text" name="url" class="form-control">
    </div>
    <div class="mb-3">
        <label for="category_id" class="form-label">Category: </label>
        <select name="category_id" id="category_id" class="form-control">
            @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <span>Enable: </span>
        <label for="yes">Yes</label>
        <input type="radio" name="enabled" id="yes" value="1" checked>
        <label for="no">No</label>
        <input type="radio" name="enabled" id="no" value="0">
    </div>
    <div class="mb-3">
        <textarea name="content" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
@endsection
