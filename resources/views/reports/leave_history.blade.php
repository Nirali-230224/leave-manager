@extends('layouts.app')

@section('content')
<table class="table table-striped">
    <thead>
        <tr>
            <th>Employee</th>
            <th>Type</th>
            <th>Days</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach($leaves as $leave)
        <tr>
            <td>{{ $leave->employee->name }}</td>
            <td>{{ $leave->leaveType->name ?? 'N/A' }}</td>
            <td>{{ $leave->total_days }}</td>
            <td>{{ ucfirst($leave->status) }}</td>
            <td>{{ $leave->start_date }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection