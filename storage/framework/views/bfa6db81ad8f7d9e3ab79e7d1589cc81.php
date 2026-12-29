<?php $__env->startSection('title', 'Create Content'); ?>
<?php $__env->startSection('breadcrumb', 'Website Content / Create Record'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> New Record</span>
        <h1 class="page-title">Create <span class="text-gradient">Website Content</span></h1>
        <p class="small subtle" style="margin:0;">Validated by <code class="mono">StoreContentRequest</code> and logged automatically to <code class="mono">workflow_logs</code>.</p>
    </div>
    <a href="<?php echo e(route('contents.index')); ?>" class="btn btn-ghost btn-sm">&larr; Back to Directory</a>
</div>

<form action="<?php echo e(route('contents.store')); ?>" method="POST" enctype="multipart/form-data" class="reveal delay-1">
    <?php echo csrf_field(); ?>
    <?php echo $__env->make('contents._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\contents\create.blade.php ENDPATH**/ ?>