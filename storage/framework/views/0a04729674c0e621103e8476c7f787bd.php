



<?php $__env->startSection('content'); ?>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card">

<div class="card-header bg-primary text-white">
Add New Role
</div>

<div class="card-body">

<form action="<?php echo e(route('users.update',$users->id)); ?>" method="POST">

<?php echo csrf_field(); ?>

<div class="mb-3">

<label class="form-label">Name</label>
<h3 class="displayusername"><?php echo e($users->name); ?></h3>

</div>


<div class="mb-3">

<label class="form-label">Role</label><br/>
<select name="role" class="form-control">


 <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label>
                <option value="<?php echo e($role->name); ?>"><?php echo e($role->name); ?></option>
            
        </label><br>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
</div>

<div class="mb-3">

<button type="submit" class="btn btn-success">
Save
</button>

<a href="<?php echo e(route('roles.index')); ?>" class="btn btn-secondary">
Cancel
</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\laravel\sem\resources\views/users/edit.blade.php ENDPATH**/ ?>