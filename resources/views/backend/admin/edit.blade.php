@extends('backend.layout')

@section('title', 'Admin Edit' . $admin->name)

@section('content')
<p><a href="{{ route('backend.admin.index') }}" class="btn btn-primary">Back to list</a></p>

<form method="POST" action="{{ route('backend.admin.update', $admin->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Name: </label>
        <input type="text" class="form-control" name="name" id="name" value="{{ $admin->name }}">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email: </label>
        <input type="text" name="email" class="form-control" value="{{ $admin->email }}">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password: </label>
        <input type="password" name="password" class="form-control" value="">
    </div>
    <div class="mb-3">
        <div class="form-check">
            <input type="radio" name="enabled" id="yes" value="1" {{ $admin->enabled ? 'checked' : '' }} class="form-check-input">
            <label class="form-check-label" for="yes">Enable</label>
        </div>
        <div class="form-check">
            <input type="radio" name="enabled" id="no" value="0" {{ !$admin->enabled ? 'checked' : '' }} class="form-check-input">
            <label class="form-check-label" for="no">Disable</label>
        </div>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
@endsection
