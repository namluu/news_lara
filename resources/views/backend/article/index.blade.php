@extends('backend.layout')

@section('title', 'Article Index')

@section('content')
<p><a href="{{ route('backend') }}" class="btn btn-primary">Back to Dashboard</a></p>
<p><a href="{{ route('backend.article.create') }}" class="btn btn-success">Add</a></p>
<h2>Article Index</h2>
<table class="table table-hover">
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Category</th>
        <th>Active</th>
        <th>Action</th>
    </tr>
    @foreach($articles as $article)
    <tr>
        <td><?= $article->id ?></td>
        <td><a href="{{ route('backend.article.edit', $article->id) }}"><?= $article->name ?></a></td>
        <td>{{ $article->category?->name }}</td>
        <td><?= $article->enabled ?></td>
        <td>
            <a href="{{ route('backend.article.edit', $article->id) }}" class="btn btn-success btn-sm">Update</a>
            <form action="{{ route('backend.article.destroy', $article->id) }}" method="post" class="tbt-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
