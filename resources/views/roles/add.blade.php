

@extends('layouts.app')

@section('content')

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card">

<div class="card-header bg-primary text-white">
Add New Role
</div>

<div class="card-body">

<form action="{{ isset($roles) ? route('roles.update',$roles->id) : route('roles.store') }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">Name</label>

<input type="text" name="name" value="{{ old('name', $roles->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter department name">

</div>
@error('name')
    <div class="text-danger">
    {{ $message }}
</div>
@enderror

<div class="mb-3">

<label class="form-label">Permission</label><br/>

 @foreach($permissions as $permission)
        <label>
            @if(isset($roles))
            <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
            {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
            {{ $permission->name }}
            @else
             <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">{{ $permission->name }}
            @endif
        </label><br>
    @endforeach
</div>

<div class="mb-3">

<button type="submit" class="btn btn-success">
Save
</button>

<a href="{{ route('roles.index') }}" class="btn btn-secondary">
Cancel
</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

@endsection