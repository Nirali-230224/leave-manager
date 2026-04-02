<?php $__env->startSection('content'); ?>
<div class="row">

    <div class="col-md-4">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Employees</span>
                <span class="info-box-number"><?php echo e($totalEmployees); ?></span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-user-plus"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">New Employees</span>
                <span class="info-box-number"><?php echo e($newEmployees); ?></span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-building"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Departments</span>
                <span class="info-box-number"><?php echo e($totalDepartments); ?></span>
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
        <?php $__currentLoopData = $balances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $balance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($balance->leaveType->name); ?></td>
            <td><?php echo e($balance->leaveType->total_leave); ?></td>
            <td><?php echo e($balance->used_leave); ?></td>
            <td class="text-success"><?php echo e($balance->balance_leave); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    new Chart(document.getElementById('newEmployeeChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_keys($newEmployeesChart->toArray())); ?>,
            datasets: [{
                label: 'Employees Joined',
                data: <?php echo json_encode(array_values($newEmployeesChart->toArray())); ?>

            }]
        }
    });

});
</script>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\laravel\sem\resources\views/dashboard.blade.php ENDPATH**/ ?>