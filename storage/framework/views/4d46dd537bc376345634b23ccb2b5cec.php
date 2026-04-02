



<?php $__env->startSection('content'); ?>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card">

<div class="card-header bg-primary text-white">
Add New Role
</div>

<div class="card-body">

<form action="<?php echo e(isset($roles) ? route('roles.update',$roles->id) : route('roles.store')); ?>" method="POST">

<?php echo csrf_field(); ?>

<div class="mb-3">

<label class="form-label">Name</label>

<input type="text" name="name" value="<?php echo e(old('name', $roles->name ?? '')); ?>" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter department name">

</div>
<?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <div class="text-danger">
    <?php echo e($message); ?>

</div>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<div class="mb-3">

<label class="form-label">Permission</label><br/>

 <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label>
            <?php if(isset($roles)): ?>
            <input type="checkbox" name="permissions[]" value="<?php echo e($permission->name); ?>"
            <?php echo e(in_array($permission->name, $rolePermissions) ? 'checked' : ''); ?>>
            <?php echo e($permission->name); ?>

            <?php else: ?>
             <input type="checkbox" name="permissions[]" value="<?php echo e($permission->name); ?>"><?php echo e($permission->name); ?>

            <?php endif; ?>
        </label><br>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\laravel\sem\resources\views/roles/add.blade.php ENDPATH**/ ?>