

<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">

    <?php echo e(session('success')); ?>


    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>
<?php endif; ?>


<?php if(session('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">

    <?php echo e(session('error')); ?>


    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

</div>
<?php endif; ?>
<div class="row">
    <div class="d-flex justify-content-between mb-3">

        <h3>Roles List</h3>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role.add')): ?>
        <a href="<?php echo e(route('roles.add')); ?>" class="btn btn-success">
            + Add Role
        </a>
        <?php endif; ?>

    </div>
    <table class="table table-bordered table-striped">

        <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>

        </thead>

        <tbody>

            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <tr>

                <td><?php echo e($role->id); ?></td>
                <td><?php echo e($role->name); ?></td>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role.edit')): ?>
                <td><a href="edit/<?php echo e($role->id); ?>">Edit</a></td>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role.delete')): ?>
                <td><a href="delete/<?php echo e($role->id); ?>">Delete</td>
                <?php endif; ?>

            </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </tbody>

    </table>
         <?php echo e($roles->links()); ?> 

</div>
<?php $__env->stopSection(); ?>
<script>
    setTimeout(function() {

        let alert = document.querySelector('.alert');

        if (alert) {
            alert.style.display = 'none';
        }

    }, 3000);
</script>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\laravel\sem\resources\views/roles/index.blade.php ENDPATH**/ ?>