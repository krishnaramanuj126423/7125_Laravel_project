<?php $__env->startSection('title', 'Admin Login — Drishti'); ?>
<?php $__env->startSection('hide_nav', true); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-shell">
    <div class="glass-card auth-grid featured-ring reveal">
        <div class="auth-showcase">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <div class="brand-mark" style="padding:0;color:#fff;">
                    <div class="brand-cube" style="background:rgba(255,255,255,0.16);box-shadow:none;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/>
                            <line x1="12" y1="22" x2="12" y2="12"/><line x1="22" y1="8.5" x2="12" y2="12"/><line x1="2" y1="8.5" x2="12" y2="12"/>
                        </svg>
                    </div>
                    <div>
                        <div class="brand-title">Drishti</div>
                        <div style="font-size:0.68rem;opacity:0.8;letter-spacing:.08em;text-transform:uppercase;">Single Admin Portal</div>
                    </div>
                </div>
                <span class="badge badge-glass">Protected</span>
            </div>

            <div style="margin:38px 0;">
                <h1 style="margin:0 0 12px;font-size:2rem;font-weight:800;line-height:1.14;letter-spacing:-0.03em;">
                    Authorized Administrator Portal.
                </h1>
                <p style="margin:0;opacity:0.88;font-size:0.95rem;line-height:1.65;">
                    This platform is strictly protected for the administrator. Sign in to manage all websites, launch the AI Website Maker, preview sites, and export ZIP packages.
                </p>
            </div>

            <div style="padding:14px 16px;border-radius:12px;background:rgba(0,0,0,0.3);border:1px solid rgba(255,255,255,0.16);font-size:0.82rem;">
                <div style="font-weight:700;">Made by Krishna Ramanuj</div>
            </div>
        </div>

        <div class="auth-form-pane">
            <div>
                <span class="eyebrow">Authentication Required</span>
                <h2 style="margin:12px 0 4px;font-size:1.58rem;font-weight:800;letter-spacing:-0.02em;">Admin Sign In</h2>
                <p class="small muted" style="margin:0;">Enter your Admin ID (Username) and Password to access the website.</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="glass-card card-pad-sm" style="border-color:rgba(239,68,68,0.45);background:rgba(239,68,68,0.1);color:#fca5a5;font-size:0.84rem;">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login.attempt')); ?>" method="POST" autocomplete="off" style="display:flex;flex-direction:column;gap:15px;">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label class="form-label" for="loginUsername">Admin Username / ID</label>
                    <input type="text" id="loginUsername" name="username" value="<?php echo e(old('username')); ?>" class="form-control" required autofocus placeholder="Enter admin username">
                </div>

                <div class="form-group">
                    <label class="form-label" for="loginPassword">Admin Password</label>
                    <input type="password" id="loginPassword" name="password" class="form-control" required placeholder="Enter admin password">
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">
                    Unlock Admin Workspace
                </button>
            </form>

            <div class="xs muted" style="text-align:center;padding-top:10px;border-top:1px solid var(--border);">
                Restricted single-administrator system. Unauthorized access is denied.
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\auth\login.blade.php ENDPATH**/ ?>