@extends('backend.layout')

@section('title', 'Admin Index')

@section('content')
<p><a href="{{ route('backend') }}" class="btn btn-primary">Back to Dashboard</a></p>
<p><a href="{{ route('backend.admin.create') }}" class="btn btn-success">Add</a></p>

<h2>Admin Index</h2>
<div class="table-responsive">
    <table class="table table-hover">
        <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Active</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($admins as $admin)
        <tr>
            <td><?= $admin->id ?></td>
            <td><a href="{{ route('backend.admin.edit', $admin->id) }}"><?= $admin->name ?></a></td>
            <td><?= $admin->email ?></td>
            <td><?= $admin->enabled ?></td>
            <td>
                <a href="{{ route('backend.admin.edit', $admin->id) }}" class="btn btn-success btn-sm">Update</a>
                <form action="{{ route('backend.admin.destroy', $admin->id) }}" method="post" class="tbt-form">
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
