<?php $__env->startSection('title', 'Edit: ' . $content->title); ?>
<?php $__env->startSection('breadcrumb', 'Website Content / Edit Record'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Updating Record #<?php echo e($content->id); ?></span>
        <h1 class="page-title">Edit <span class="text-gradient"><?php echo e(\Illuminate\Support\Str::limit($content->title, 42)); ?></span></h1>
        <p class="small subtle" style="margin:0;">Validated by <code class="mono">UpdateContentRequest</code> with unique slug enforcement.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="<?php echo e(route('contents.show', $content)); ?>" class="btn btn-ghost btn-sm">&larr; View Record</a>
    </div>
</div>

<form action="<?php echo e(route('contents.update', $content)); ?>" method="POST" enctype="multipart/form-data" class="reveal delay-1">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <?php echo $__env->make('contents._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\contents\edit.blade.php ENDPATH**/ ?>