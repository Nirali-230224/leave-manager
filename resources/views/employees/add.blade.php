@extends('layouts.app')

@section('content')

<div class="container">

<div class="row justify-content-center">

<div class="col-md-10">

<div class="card shadow-lg">

<div class="card-header bg-primary text-white d-flex justify-content-between">
    <h5 class="mb-0">
        {{ isset($employees) ? 'Edit Employee' : 'Add New Employee' }}
    </h5>
</div>

<div class="card-body">

<form action="{{ isset($employees) ? route('employees.update',$employees->id) : route('employees.store') }}" method="POST" enctype="multipart/form-data">
@csrf


<div class="row">

<!-- LEFT COLUMN -->
<div class="col-md-6">

<div class="mb-3">
<label class="form-label">👤 Name</label>
<input type="text" name="name" value="{{ old('name', $employees->name ?? '') }}"
class="form-control @error('name') is-invalid @enderror">
@error('name') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">📧 Email</label>
<input type="email" name="email" value="{{ old('email',$employees->email ?? '') }}"
class="form-control @error('email') is-invalid @enderror">
@error('email') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">📱 Mobile</label>
<input type="text" name="mobile" value="{{ old('mobile',$employees->mobile ?? '') }}"
class="form-control @error('mobile') is-invalid @enderror">
@error('mobile') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">🏢 Department</label>
<select name="department" class="form-control @error('department') is-invalid @enderror">
<option value="">Select Department</option>
@foreach ($departments as $department)
<option value="{{ $department->id }}"
{{ old('department', $employees->department ?? '') == $department->id ? 'selected' : '' }}>
{{ $department->name }}
</option>
@endforeach
</select>
@error('department') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">💼 Designation</label>
<input type="text" name="designation" value="{{ old('designation',$employees->designation ?? '') }}"
class="form-control @error('designation') is-invalid @enderror">
@error('designation') <small class="text-danger">{{ $message }}</small> @enderror
</div>

</div>

<!-- RIGHT COLUMN -->
<div class="col-md-6">

<div class="mb-3">
<label class="form-label">🏠 Address</label>
<textarea name="address" rows="3"
class="form-control @error('address') is-invalid @enderror">{{ old('address',$employees->address ?? '') }}</textarea>
@error('address') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">💰 Salary</label>
<input type="number" name="salary" value="{{ old('salary',$employees->salary ?? '') }}"
class="form-control @error('salary') is-invalid @enderror">
@error('salary') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">📅 Joining Date</label>
<input type="date" name="joining_date" value="{{ old('joining_date',$employees->joining_date ?? '') }}"
class="form-control @error('joining_date') is-invalid @enderror">
@error('joining_date') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">📌 Status</label>
<select name="status" class="form-control @error('status') is-invalid @enderror">
<option value="">Select status</option>
<option value="active" {{ old('status',$employees->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
<option value="inactive" {{ old('status',$employees->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
</select>
@error('status') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
<label class="form-label">🖼️ Photo</label>
<input type="file" name="photo" class="form-control" onchange="previewImage(event)">
</div>

<div class="text-center">
<img id="preview"
src="{{ isset($employees) && $employees->photo ? asset('storage/'.$employees->photo) : 'https://via.placeholder.com/120' }}"
class="rounded-circle mt-2 shadow"
style="width:120px; height:120px; object-fit:cover;">
</div>

</div>

</div>

<!-- BUTTONS -->
<div class="mt-4 text-end">

<a href="{{ route('employees.index') }}" class="btn btn-secondary">
Cancel
</a>

<button type="submit" class="btn btn-success">
💾 {{ isset($employees) ? 'Update' : 'Save' }}
</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

@endsection

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>