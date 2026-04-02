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

        <h3>Departments List</h3>
        @can('department.create')
        <a href="{{ route('departments.add') }}" class="btn btn-success">
            + Add Department
        </a>
        @endcan

    </div>
    <table class="table table-bordered table-striped">

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Code</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

        </thead>

        <tbody>

            @foreach($departments as $department)

            <tr>

                <td>{{ $department->id }}</td>
                <td>{{ $department->name }}</td>
                <td>{{ $department->code }}</td>
                @can('department.edit')
                <td><a href="edit/{{ $department->id }}">Edit</a></td>
                @endcan
                @can('department.delete')
                <td><a href="delete/{{ $department->id }}">Delete</td>
                @endcan

            </tr>

            @endforeach

        </tbody>

    </table>
         {{ $departments->links() }} 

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