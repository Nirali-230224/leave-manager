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

        <h3>Users List</h3>
    </div>
    <table class="table table-bordered table-striped">

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Edit</th>
            </tr>

        </thead>

        <tbody>

            @foreach($users as $user)

            <tr>

                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                @can('users.edit')
                <td><a href="edit/{{ $user->id }}">Edit</a></td>
                @endcan

            </tr>

            @endforeach

        </tbody>

    </table>
    {{ $users->links() }}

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