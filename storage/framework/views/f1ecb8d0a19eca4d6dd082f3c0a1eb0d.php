<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Studio'); ?> — Drishti</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/cms.css')); ?>">
</head>
<body>
    <div class="grading-canvas" aria-hidden="true"></div>
    <div class="grading-grid" aria-hidden="true"></div>

    <?php
        $clientCount = \App\Models\ClientWebsite::count();
    ?>

    <div class="app-shell">
        <aside class="sidebar" id="cmsSidebar">
            <a href="<?php echo e(route('dashboard')); ?>" class="brand-mark">
                <div class="brand-cube">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/>
                        <line x1="12" y1="22" x2="12" y2="12"/>
                        <line x1="22" y1="8.5" x2="12" y2="12"/>
                        <line x1="2" y1="8.5" x2="12" y2="12"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-title">Drishti</div>
                    <div class="brand-sub">Web &amp; AI Maker</div>
                </div>
            </a>

            <div>
                <div class="nav-section-label">Workspace</div>
                <nav class="nav-list">
                    <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/></svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="<?php echo e(route('clients.index')); ?>" class="nav-link <?php echo e(request()->routeIs('clients.*') ? 'active' : ''); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                        <span>Client Websites</span>
                        <?php if($clientCount > 0): ?>
                            <span class="nav-badge"><?php echo e($clientCount); ?></span>
                        <?php endif; ?>
                    </a>
                </nav>
            </div>

            <div>
                <div class="nav-section-label">Tools &amp; System</div>
                <nav class="nav-list">
                    <a href="<?php echo e(route('ai-studio.index')); ?>" class="nav-link <?php echo e(request()->routeIs('ai-studio.*') ? 'active' : ''); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7L12 16.5 5.7 21l2.3-7-6-4.6h7.6z"/></svg>
                        <span>AI Website Maker</span>
                    </a>

                    <a href="<?php echo e(route('architecture')); ?>" class="nav-link <?php echo e(request()->routeIs('architecture') ? 'active' : ''); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="3" width="6" height="6" rx="1"/><rect x="9" y="15" width="6" height="6" rx="1"/><path d="M6 9v3a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V9"/><line x1="12" y1="14" x2="12" y2="15"/></svg>
                        <span>MVC Architecture</span>
                    </a>

                    <a href="<?php echo e(route('showcase')); ?>" target="_blank" class="nav-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        <span>View Live Site</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="student-card">
                    <div class="student-name" style="font-size:0.86rem;">Made by Krishna Ramanuj</div>
                </div>

                <?php if(auth()->guard()->check()): ?>
                    <div class="user-chip">
                        <div class="avatar"><?php echo e(auth()->user()->initials); ?></div>
                        <div style="min-width:0;flex:1;">
                            <div class="small fw-700" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo e(auth()->user()->name); ?></div>
                            <div class="xs muted">Sole Administrator</div>
                        </div>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-ghost btn-icon" title="Sign out">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </aside>

        <div class="main-area">
            <button type="button" class="menu-toggle mobile-only-toggle" id="sidebarToggle" aria-label="Toggle Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            <main class="page-container" style="padding-top:26px;">
                <?php if($errors->any()): ?>
                    <div class="glass-card card-pad-sm" style="border-color:rgba(239,68,68,0.45);background:rgba(239,68,68,0.09);">
                        <div class="small fw-700" style="color:#fca5a5;margin-bottom:4px;">Please fix the following issues:</div>
                        <ul style="margin:0;padding-left:18px;font-size:0.84rem;color:var(--text-secondary);">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <div class="toast-stack" id="toastStack">
        <?php if(session('success')): ?>
            <div class="toast toast-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="toast toast-error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
    </div>

    <div class="modal-backdrop" id="deleteModal" aria-hidden="true">
        <div class="glass-card modal-card">
            <div class="eyebrow" style="color:#fca5a5;border-color:rgba(239,68,68,0.35);background:rgba(239,68,68,0.1);">Confirm Deletion</div>
            <h3 style="margin:12px 0 8px;font-size:1.25rem;">Delete <span id="deleteModalTitle">this record</span>?</h3>
            <p class="small subtle" style="margin:0 0 20px;">This action permanently removes the selected record from the MySQL database.</p>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button type="button" class="btn btn-ghost" data-close-modal>Cancel</button>
                <form id="deleteModalForm" method="POST" action="">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script src="<?php echo e(asset('js/cms.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH E:\laragon\www\drishti\resources\views\layouts\app.blade.php ENDPATH**/ ?>