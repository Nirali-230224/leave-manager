@extends('layouts.app')

@section('content')
<div class="row">

    <div class="col-md-4">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Employees</span>
                <span class="info-box-number">{{ $totalEmployees }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-user-plus"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">New Employees</span>
                <span class="info-box-number">{{ $newEmployees }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-building"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Departments</span>
                <span class="info-box-number">{{ $totalDepartments }}</span>
            </div>
        </div>
    </div>

</div>

<div class="row">

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">New Employees This Month</h3>
            </div>
            <div class="card-body">
                <canvas id="newEmployeeChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">News & Announcements</h3>
            </div>
            <div class="card-body">
                <canvas id="salaryChart"></canvas>
            </div>
        </div>
    </div>

</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Leave Type</th>
            <th>Total Leave</th>
            <th>Used Leave</th>
            <th>Balance Leave</th>
        </tr>
    </thead>

    <tbody>
        @foreach($balances as $balance)
        <tr>
            <td>{{ $balance->leaveType->name }}</td>
            <td>{{ $balance->leaveType->total_leave }}</td>
            <td>{{ $balance->used_leave }}</td>
            <td class="text-success">{{ $balance->balance_leave }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    new Chart(document.getElementById('newEmployeeChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($newEmployeesChart->toArray())) !!},
            datasets: [{
                label: 'Employees Joined',
                data: {!! json_encode(array_values($newEmployeesChart->toArray())) !!}
            }]
        }
    });

});
</script>