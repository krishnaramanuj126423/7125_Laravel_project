<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Drishti — Dual-AI Website Studio'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Single-admin Laravel 10 client website management platform with built-in AI Website Builder Agent.'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=Playfair+Display:wght@600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="<?php echo e(asset('css/cms.css')); ?>">
</head>
<body>
    <div class="grading-canvas" aria-hidden="true"></div>
    <div class="grading-grid" aria-hidden="true"></div>

    <?php if (! empty(trim($__env->yieldContent('hide_nav')))): ?>
    <?php else: ?>
        <header class="public-nav">
            <a href="<?php echo e(route('showcase')); ?>" class="brand-mark" style="padding:0;">
                <div class="brand-cube">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/>
                        <line x1="12" y1="22" x2="12" y2="12"/><line x1="22" y1="8.5" x2="12" y2="12"/><line x1="2" y1="8.5" x2="12" y2="12"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-title">Drishti</div>
                    <div class="brand-sub">Web &amp; AI Maker</div>
                </div>
            </a>

            <div style="display:flex;align-items:center;gap:10px;">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('ai-studio.index')); ?>" class="btn btn-ghost btn-sm">AI Website Maker</a>
                    <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-primary btn-sm">Admin Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-sm">Admin Sign In</a>
                <?php endif; ?>
            </div>
        </header>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php if (! empty(trim($__env->yieldContent('hide_nav')))): ?>
    <?php else: ?>
        <footer class="public-footer">
            <div style="max-width:1160px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;">
                <div><strong style="color:var(--text-primary);">Drishti</strong> &mdash; Website Management &amp; AI Website Maker</div>
                <div class="mono xs">Made by Krishna Ramanuj</div>
            </div>
        </footer>
    <?php endif; ?>

    <div class="toast-stack">
        <?php if(session('success')): ?>
            <div class="toast toast-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="toast toast-error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
    </div>

    <script src="<?php echo e(asset('js/cms.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH E:\laragon\www\1\resources\views/layouts/public.blade.php ENDPATH**/ ?>