@extends('layouts.app')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">

    {{ session('success') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>
@endif


@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">

    {{ session('error') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>
@endif
<div class="row">
    <div class="d-flex justify-content-between mb-3">

        <h3>Roles List</h3>
        @can('role.add')
        <a href="{{ route('roles.add') }}" class="btn btn-success">
            + Add Role
        </a>
        @endcan

    </div>
    <table class="table table-bordered table-striped">

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

        </thead>

        <tbody>

            @foreach($roles as $role)

            <tr>

                <td>{{ $role->id }}</td>
                <td>{{ $role->name }}</td>
                @can('role.edit')
                <td><a href="edit/{{ $role->id }}">Edit</a></td>
                @endcan
                @can('role.delete')
                <td><a href="delete/{{ $role->id }}">Delete</td>
                @endcan

            </tr>

            @endforeach

        </tbody>

    </table>
         {{ $roles->links() }} 

</div>
@endsection
<script>
    setTimeout(function() {

        let alert = document.querySelector('.alert');

        if (alert) {
            alert.style.display = 'none';
        }

    }, 3000);
</script>