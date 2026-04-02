@extends('layouts.app')

@section('content')

<div class="container">

<div class="row justify-content-center">

<div class="col-md-10">

<div class="card shadow-lg">

<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Employee Profile</h5>
    <span class="badge bg-light text-dark">ID: {{ $employees->id }}</span>
</div>

<div class="card-body">

<div class="row">

<!-- Profile Image -->
<div class="col-md-4 text-center border-end">

    <img src="{{ $employees->photo 
        ? asset('storage/'.$employees->photo) 
        : 'https://via.placeholder.com/150' }}"
         
         class="rounded-circle shadow mb-3"
         style="width:150px; height:150px; object-fit:cover;">

    <h4 class="fw-bold">{{ $employees->name }}</h4>

    <p class="text-muted mb-1">
        {{ $employees->departmentData->name ?? 'N/A' }}
    </p>

    <span class="badge bg-success px-3 py-2">Active</span>

</div>

<!-- Employee Details -->
<div class="col-md-8">

<table class="table table-striped">

<tr>
<th>📧 Email</th>
<td>{{ $employees->email }}</td>
</tr>

<tr>
<th>📱 Phone</th>
<td>{{ $employees->mobile }}</td>
</tr>

<tr>
<th>🏠 Address</th>
<td>{{ $employees->address }}</td>
</tr>

<tr>
<th>🏢 Department</th>
<td>{{ $employees->departmentData->name ?? 'N/A' }}</td>
</tr>

<tr>
<th>📅 Joining Date</th>
<td>{{ $employees->joining_date ?? 'N/A' }}</td>
</tr>

<tr>
<th>💰 Salary</th>
<td>
    ₹{{ $employees->salary  }}
</td>
</tr>

</table>

<div class="mt-3">

<a href="{{ route('employees.index') }}" class="btn btn-secondary">
← Back
</a>

<a href="{{ route('employees.edit', $employees->id) }}" class="btn btn-warning">
✏️ Edit
</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

@endsection