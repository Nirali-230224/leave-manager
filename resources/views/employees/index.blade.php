@extends('layouts.app')

@section('content')

<style>
    .card-custom {
        border-radius: 12px;
    }

    .table-hover tbody tr:hover {
        background-color: #f5f7fa;
    }

    .badge-status {
        padding: 6px 12px;
        font-size: 12px;
    }
</style>

<div class="container-fluid">

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">👨‍💼 Employees List</h4>
        @can('employee.create')
        <a href="{{ route('employees.add') }}" class="btn btn-success shadow-sm">
            + Add Employee
        </a>
        @endcan
    </div>

    <!-- Filters -->
    <div class="card card-custom shadow-sm mb-3">
        <div class="card-body">

            <form method="GET" action="{{ route('employees.index') }}">

                <div class="row g-2">

                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control" placeholder="🔍 Search name or department">
                    </div>

                    <div class="col-md-3">
                        <select name="department" class="form-control">
                            <option value="">All Departments</option>
                            @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ request('department') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="joining_date"
                            value="{{ request('joining_date') }}"
                            class="form-control">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary w-100">Filter</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary w-100">Reset</a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- Table -->
    <div class="card card-custom shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Contact</th>
                        <th>Designation</th>
                        <th>Department</th>
                        <th>Joining</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($employees as $employee)
                    <tr>

                        <td>{{ $employee->id }}</td>

                        <td>
                            <strong>{{ $employee->name }}</strong><br>
                            <small class="text-muted">{{ $employee->email }}</small>
                        </td>

                        <td>{{ $employee->mobile }}</td>

                        <td>{{ $employee->designation }}</td>

                        <td>{{ $employee->departmentData->name ?? 'N/A' }}</td>

                        <td>{{ $employee->joining_date }}</td>
                        @can('employee.edit')
                        <td>
                            @if($employee->status == 'active')
                            <span class="badge bg-success badge-status">Active</span>
                            @else
                            <span class="badge bg-danger badge-status">Inactive</span>
                            @endif
                        </td>
                        @endcan
                        <td class="text-center">

                            <a href="{{ route('employees.view',$employee->id) }}" class="btn btn-sm btn-info">
                                👁
                            </a>

                            <a href="{{ route('employees.edit',$employee->id) }}" class="btn btn-sm btn-warning">
                                ✏️
                            </a>

                            <a href="{{ route('employees.delete',$employee->id) }}" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">
                                🗑
                            </a>

                        </td>

                    </tr>
                    @endforeach

                </tbody>

            </table>

        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $employees->appends(request()->query())->links() }}
    </div>

</div>

@endsection

<script>
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) alert.style.display = 'none';
    }, 3000);
</script>