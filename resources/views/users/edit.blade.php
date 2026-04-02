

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

<form action="{{ route('users.update',$users->id) }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">Name</label>
<h3 class="displayusername">{{ $users->name }}</h3>

</div>


<div class="mb-3">

<label class="form-label">Role</label><br/>
<select name="role" class="form-control">


 @foreach($roles as $role)
        <label>
                <option value="{{ $role->name }}">{{ $role->name }}</option>
            
        </label><br>
    @endforeach
</select>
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