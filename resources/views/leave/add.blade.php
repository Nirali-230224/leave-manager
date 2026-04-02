@extends('layouts.app')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-10">

            <div class="card shadow-lg">

                <div class="card-header bg-primary text-white d-flex justify-content-between">
                    <h5 class="mb-0">
                        {{ isset($leaves) ? 'Edit Leave' : 'Add New leave' }}
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ isset($leaves) ? route('leaves.update',$leaves->id) : route('leaves.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        <div class="row">

                            <!-- LEFT COLUMN -->
                            <div class="col-md-6">

                                <div class="mb-3">
                                    <label class="form-label">👤 Leave Type</label>
                                    <select name="leave_type_id" class="form-control @error('leave_type_id') is-invalid @enderror">
                                        @foreach($leaveTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>

                                    @error('leave_type_id') <small class="text-danger">{{ $message }}</small> @enderror

                                </div>

                                <div class="mb-3">
                                    <label class="form-label">🏢 Employee</label>
                                    <select name="employee_id" class="form-control @error('employee_id') is-invalid @enderror">
                                        <option value="">Select Employee</option>
                                        @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}"
                                            {{ old('employee_id', $leaves->employee_id ?? '') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('employee_id') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">📅 Reason</label>
                                    <textarea name="reason" class="form-control @error('reason') is-invalid @enderror">{{ old('reason',$leaves->reason ?? '') }}</textarea>
                                    @error('reason') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>


                            </div>

                            <!-- RIGHT COLUMN -->
                            <div class="col-md-6">


                                <div class="mb-3">
                                    <label class="form-label">📅 Start Date</label>
                                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date',$leaves->start_date ?? '') }}"
                                        class="form-control @error('start_date') is-invalid @enderror">
                                    @error('start_date') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">📅 End Date</label>
                                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date',$leaves->end_date ?? '') }}"
                                        class="form-control @error('end_date') is-invalid @enderror">
                                    @error('end_date') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">📅 Total Days</label>
                                    <input type="text" name="total_days" id="total_days" value="{{ old('total_days',$leaves->total_days ?? '') }}"
                                        class="form-control @error('total_days') is-invalid @enderror">
                                    @error('total_days') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                @if(isset($leaves))
                                <div class="mb-3">
                                    <label class="form-label">📌 Status</label>
                                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="">Select status</option>
                                        <option value="pending" {{ old('status',$leaves->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ old('status',$leaves->status ?? '') == 'approved' ? 'selected' : '' }}>Approve</option>
                                        <option value="rejected" {{ old('status',$leaves->status ?? '') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                @endif

                            </div>

                        </div>

                        <!-- BUTTONS -->
                        <div class="mt-4 text-end">

                            <a href="{{ route('leaves.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>

                            <button type="submit" class="btn btn-success">
                                💾 {{ isset($leaves) ? 'Update' : 'Save' }}
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const totalDaysInput = document.getElementById('total_days');

        function calculateDays() {
            if (!startInput.value || !endInput.value) return;

            const startDate = new Date(startInput.value + "T00:00:00");
            const endDate = new Date(endInput.value + "T00:00:00");

            const diffTime = endDate - startDate;

            if (diffTime >= 0) {
                totalDaysInput.value = (diffTime / (1000 * 60 * 60 * 24)) + 1;
            } else {
                totalDaysInput.value = '';
            }
        }

        startInput.addEventListener('change', calculateDays);
        endInput.addEventListener('change', calculateDays);

    });
</script>
@endpush