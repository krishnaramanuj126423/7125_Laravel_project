<?php if($paginator->hasPages()): ?>
    <div class="pagination-bar">
        <div class="small muted">
            Showing <strong style="color:var(--text-primary);"><?php echo e($paginator->firstItem()); ?></strong>
            to <strong style="color:var(--text-primary);"><?php echo e($paginator->lastItem()); ?></strong>
            of <strong style="color:var(--text-primary);"><?php echo e($paginator->total()); ?></strong> records
        </div>

        <nav class="pagination-links" aria-label="Pagination">
            <?php if($paginator->onFirstPage()): ?>
                <span class="page-pill disabled">&laquo;</span>
            <?php else: ?>
                <a class="page-pill" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">&laquo;</a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="page-pill disabled"><?php echo e($element); ?></span>
                <?php endif; ?>

                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span class="page-pill active"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a class="page-pill" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a class="page-pill" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">&raquo;</a>
            <?php else: ?>
                <span class="page-pill disabled">&raquo;</span>
            <?php endif; ?>
        </nav>
    </div>
<?php endif; ?>
<?php /**PATH E:\laragon\www\drishti\resources\views\components\pagination.blade.php ENDPATH**/ ?>