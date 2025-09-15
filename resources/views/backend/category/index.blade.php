@extends('backend.layout')

@section('title', 'Category Index')

@section('content')
<p><a href="{{ route('backend') }}" class="btn btn-primary">Back to Dashboard</a></p>
<p><a href="{{ route('backend.category.create') }}" class="btn btn-success">Add</a></p>

<h2>Category Index</h2>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Active</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
        <tr>
            <td><?= $category->id ?></td>
            <td><a href="{{ route('backend.category.edit', $category->id) }}"><?= $category->name ?></a></td>
            <td><?= $category->enabled ?></td>
            <td>
                <a href="{{ route('backend.category.edit', $category->id) }}" class="btn btn-success btn-sm">Update</a>
                <form action="{{ route('backend.category.destroy', $category->id) }}" method="post" class="tbt-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
