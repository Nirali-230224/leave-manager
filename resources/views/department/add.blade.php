@extends('layouts.app')

@section('content')

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card">

<div class="card-header bg-primary text-white">
Add New Department
</div>

<div class="card-body">

<form action="{{ isset($departments) ? route('departments.update',$departments->id) : route('departments.store') }}" method="POST">

@csrf

<div class="mb-3">

<label class="form-label">Department Name</label>

<input type="text" name="name" value="{{ old('name', $departments->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter department name">

</div>
@error('name')
    <div class="text-danger">
    {{ $message }}
</div>
@enderror

<div class="mb-3">

<label class="form-label">Department Code</label>

<input type="text" name="code" value="{{ old('code',$departments->code ?? '') }}" class="form-control @error('code') is-invalid @enderror" placeholder="Enter department code">

</div>
@error('code')
    <div class="text-danger">
    {{ $message }}
</div>
@enderror
<div class="mb-3">

<button type="submit" class="btn btn-success">
Save Department
</button>

<a href="{{ route('departments.index') }}" class="btn btn-secondary">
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