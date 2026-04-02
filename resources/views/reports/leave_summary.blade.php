@extends('layouts.app')

@section('content')
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Employee</th>
            <th>Casual</th>
            <th>Sick</th>
            <th>Paid</th>
        </tr>
    </thead>

    <tbody>
        @foreach($employees as $employee)
        <tr>
            <td>{{ $employee->name }}</td>

            @foreach($employee->leaveBalances as $balance)
                <td>{{ $balance->used_leave }}</td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>
@endsection