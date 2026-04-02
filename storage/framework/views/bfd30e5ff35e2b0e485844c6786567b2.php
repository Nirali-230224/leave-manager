

<?php $__env->startSection('content'); ?>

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
    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">👨‍💼 Leave List</h4>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('leave.apply')): ?>
        <a href="<?php echo e(route('leaves.add')); ?>" class="btn btn-success shadow-sm">
            + Add Leave
        </a>
        <?php endif; ?>
    </div>

    <!-- Filters -->
    <div class="card card-custom shadow-sm mb-3">
        <div class="card-body">

            <form method="GET" action="<?php echo e(route('leaves.index')); ?>">

                <div class="row g-2">
                    <div class="col-md-3">
                        <select name="employee_id" class="form-control">
                            <option value="">All employees</option>
                            <?php $__currentLoopData = $employeesdata; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($employee->id); ?>"
                                <?php echo e(request('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                <?php echo e($employee->name); ?>

                            </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="start_date"
                            value="<?php echo e(request('start_date')); ?>"
                            class="form-control">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary w-100">Filter</button>
                        <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-secondary w-100">Reset</a>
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

                    <?php $__currentLoopData = $leaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>

                        <td><?php echo e($leave->id); ?></td>

                        <td>
                            <strong><?php echo e($leave->leave_type); ?></strong><br>
                        </td>
                        <td><?php echo e($leave->employee->name ?? 'N/A'); ?></td>

                        <td><?php echo e($leave->start_date); ?></td>

                        <td><?php echo e($leave->end_date); ?></td>

                        <td><?php echo e($leave->total_days); ?></td>
                        <td>
                           
                        <?php if($leave->status == 'pending'): ?>
                            
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('leave.approve')): ?>
                        <a href="<?php echo e(route('leaves.approve', $leave->id)); ?>"
                            class="btn btn-success btn-sm">
                            Approve
                        </a>
                        <?php endif; ?>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('leave.reject')): ?>
                        <a href="<?php echo e(route('leaves.reject', $leave->id)); ?>"
                            class="btn btn-danger btn-sm">
                            Reject
                        </a>
                        <?php endif; ?>

                        <?php else: ?>

                        
                        <?php if($leave->status == 'approved'): ?>
                        <span class="badge bg-success">Approved</span>
                        <?php elseif($leave->status == 'rejected'): ?>
                        <span class="badge bg-danger">Rejected</span>
                        <?php else: ?>
                        <span class="badge bg-warning">Pending</span>
                        <?php endif; ?>

                        <?php endif; ?>
                        </td>
                        <td class="text-center">


                            <a href="<?php echo e(route('leaves.edit',$leave->id)); ?>" class="btn btn-sm btn-warning">
                                ✏️
                            </a>

                            <a href="<?php echo e(route('leaves.delete',$leave->id)); ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">
                                🗑
                            </a>

                        </td>

                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>

            </table>

        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
    </div>

</div>

<?php $__env->stopSection(); ?>

<script>
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) alert.style.display = 'none';
    }, 3000);
</script>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\laravel\sem\resources\views/leave/index.blade.php ENDPATH**/ ?>