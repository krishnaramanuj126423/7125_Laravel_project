<?php $__env->startSection('title', 'Edit: ' . $client->website_name); ?>
<?php $__env->startSection('breadcrumb', 'Client Websites / Edit'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow">Editing Client #<?php echo e($client->id); ?></span>
        <h1 class="page-title"><?php echo e($client->website_name); ?></h1>
    </div>
    <a href="<?php echo e(route('clients.show', $client)); ?>" class="btn btn-ghost btn-sm">&larr; Back to Project</a>
</div>

<form action="<?php echo e(route('clients.update', $client)); ?>" method="POST" class="reveal delay-1">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('clients._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\clients\edit.blade.php ENDPATH**/ ?>