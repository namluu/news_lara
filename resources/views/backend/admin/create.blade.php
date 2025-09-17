@extends('backend.layout')

@section('title', 'Admin Create')

@section('content')
<p><a href="{{ route('backend.admin.index') }}" class="btn btn-primary">Back to admins</a></p>

<form method="POST" action="{{ route('backend.admin.store') }}">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Name: </label>
        <input type="text" name="name" id="name" class="form-control">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email: </label>
        <input type="text" name="email" class="form-control">
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password: </label>
        <input type="text" name="password" class="form-control">
    </div>
    <div class="mb-3">
        <div class="form-check">
            <input type="radio" name="enabled" id="yes" value="1" checked class="form-check-input">
            <label class="form-check-label" for="yes">Enable</label>
        </div>
        <div class="form-check">
            <input type="radio" name="enabled" id="no" value="0" class="form-check-input">
            <label class="form-check-label" for="no">Disable</label>
        </div>
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>
</form>
@endsection
