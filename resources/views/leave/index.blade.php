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
        <h4 class="mb-0">👨‍💼 Leave List</h4>
        @can('leave.apply')
        <a href="{{ route('leaves.add') }}" class="btn btn-success shadow-sm">
            + Add Leave
        </a>
        @endcan
    </div>

    <!-- Filters -->
    <div class="card card-custom shadow-sm mb-3">
        <div class="card-body">

            <form method="GET" action="{{ route('leaves.index') }}">

                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="employee_id" class="form-control">
                            <option value="">All employees</option>
                            @foreach($employeesdata as $employee)
                            <option value="{{ $employee->id }}"
                                {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="start_date"
                            value="{{ request('start_date') }}"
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
                        <th>Leave Type</th>
                        <th>Employee</th>
                        <th>start date</th>
                        <th>End date</th>
                        <th>Total days</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($leaves as $leave)
                    <tr>

                        <td>{{ $leave->id }}</td>

                        <td>
                            <strong>{{ $leave->leave_type }}</strong><br>
                        </td>
                        <td>{{ $leave->employee->name ?? 'N/A' }}</td>

                        <td>{{ $leave->start_date }}</td>

                        <td>{{ $leave->end_date }}</td>

                        <td>{{ $leave->total_days }}</td>
                        <td>
                           
                        @if($leave->status == 'pending')
                            
                        @can('leave.approve')
                        <a href="{{ route('leaves.approve', $leave->id) }}"
                            class="btn btn-success btn-sm">
                            Approve
                        </a>
                        @endcan

                        @can('leave.reject')
                        <a href="{{ route('leaves.reject', $leave->id) }}"
                            class="btn btn-danger btn-sm">
                            Reject
                        </a>
                        @endcan

                        @else

                        {{-- Show status --}}
                        @if($leave->status == 'approved')
                        <span class="badge bg-success">Approved</span>
                        @elseif($leave->status == 'rejected')
                        <span class="badge bg-danger">Rejected</span>
                        @else
                        <span class="badge bg-warning">Pending</span>
                        @endif

                        @endif
                        </td>
                        <td class="text-center">


                            <a href="{{ route('leaves.edit',$leave->id) }}" class="btn btn-sm btn-warning">
                                ✏️
                            </a>

                            <a href="{{ route('leaves.delete',$leave->id) }}" class="btn btn-sm btn-danger"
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
    </div>

</div>

@endsection

<script>
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) alert.style.display = 'none';
    }, 3000);
</script>