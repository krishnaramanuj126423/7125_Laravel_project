<?php $__env->startSection('title', 'Add Client Website'); ?>
<?php $__env->startSection('breadcrumb', 'Client Websites / Add New'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow">New Client Project</span>
        <h1 class="page-title">Add <span class="text-gradient">Client Website</span></h1>
        <p class="small subtle" style="margin:0;">Register a client website so you can build it with the AI Agent and manage all linked pages.</p>
    </div>
    <a href="<?php echo e(route('clients.index')); ?>" class="btn btn-ghost btn-sm">&larr; Back to Clients</a>
</div>

<form action="<?php echo e(route('clients.store')); ?>" method="POST" class="reveal delay-1">
    <?php echo csrf_field(); ?>
    <?php echo $__env->make('clients._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\clients\create.blade.php ENDPATH**/ ?>