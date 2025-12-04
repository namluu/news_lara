@extends('backend.layout')

@section('title', 'Article Create')

@section('content')
<p><a href="{{ route('backend.article.index') }}" class="btn btn-primary">Back to list</a></p>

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
        <label for="enabled" class="form-label">Enable: </label>
        <div class="form-check">
            <input type="radio" name="enabled" id="yes" value="1" checked class="form-check-input">
            <label class="form-check-label" for="yes">Yes</label>
        </div>
        <div class="form-check">
            <input type="radio" name="enabled" id="no" value="0" class="form-check-input">
            <label class="form-check-label" for="no">No</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="hot_first" class="form-label">Hot First: </label>
        <div class="form-check">
            <input type="radio" name="hot_first" id="yes" value="1"  class="form-check-input">
            <label class="form-check-label" for="yes">Yes</label>
        </div>
        <div class="form-check">
            <input type="radio" name="hot_first" id="no" value="0" checked class="form-check-input">
            <label class="form-check-label" for="no">No</label>
        </div>
    </div>
    <div class="mb-3">
        <label for="hot_second" class="form-label">Hot Second: </label>
        <div class="form-check">
            <input type="radio" name="hot_second" id="yes" value="1"  class="form-check-input">
            <label class="form-check-label" for="yes">Yes</label>
        </div>
        <div class="form-check">
            <input type="radio" name="hot_second" id="no" value="0" checked class="form-check-input">
            <label class="form-check-label" for="no">No</label>
        </div>
    </div>
    <div class="mb-3">
        <textarea name="content" class="form-control" rows="15"></textarea>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
@endsection
