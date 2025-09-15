@extends('backend.layout')

@section('title', 'Category Edit' . $category->name)

@section('content')
<p><a href="{{ route('backend.category.index') }}" class="btn btn-primary">Back to categories</a></p>

<form method="POST" action="{{ route('backend.category.update', $category->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Name: </label>
        <input type="text" name="name" id="name" value="{{ $category->name }}" class="form-control">
    </div>
    <div class="mb-3">
        <label for="url" class="form-label">Url: </label>
        <input type="text" name="url" value="{{ $category->url }}" class="form-control">
    </div>
    <div class="mb-3">
        <div class="form-check">
            <input type="radio" name="enabled" id="yes" value="1" {{ $category->enabled ? 'checked' : '' }} class="form-check-input">
            <label class="form-check-label" for="yes">Enable</label>
        </div>
        <div class="form-check">
            <input type="radio" name="enabled" id="no" value="0" {{ !$category->enabled ? 'checked' : '' }} class="form-check-input">
            <label class="form-check-label" for="no">Disable</label>
        </div>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
@endsection
