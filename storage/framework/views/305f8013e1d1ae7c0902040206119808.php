<?php $__env->startSection('title', 'Admin Login — Drishti'); ?>
<?php $__env->startSection('hide_nav', true); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-shell">

    <div class="glass-card auth-grid featured-ring auth-enter" id="authCard" style="position:relative;z-index:2;max-width:1020px;min-height:540px;">
        <div class="auth-showcase auth-showcase-premium" style="justify-content:space-between;align-items:flex-start;padding:52px 48px;position:relative;overflow:hidden;">
            <div class="brand-mark" style="padding:0;color:#fff;position:relative;z-index:1;">
                <div class="brand-cube" style="width:50px;height:50px;border-radius:15px;">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/>
                        <line x1="12" y1="22" x2="12" y2="12"/><line x1="22" y1="8.5" x2="12" y2="12"/><line x1="2" y1="8.5" x2="12" y2="12"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-title" style="font-size:1.65rem;">Drishti</div>
                    <div class="brand-sub">Web &amp; AI Maker</div>
                </div>
            </div>

            <div style="margin:auto 0;padding:32px 0;position:relative;z-index:1;">
                <div style="font-size:2.65rem;font-weight:800;line-height:1.08;letter-spacing:-0.03em;margin-bottom:14px;" class="text-gradient">
                    Drishti Studio
                </div>
                <p style="margin:0 0 24px;color:rgba(226,232,240,0.78);font-size:0.96rem;line-height:1.6;max-width:340px;">
                    Craft intelligent web experiences, manage content, and orchestrate AI workflows from one unified command center.
                </p>
            </div>

            <div style="display:flex;align-items:center;gap:8px;font-size:0.78rem;color:rgba(203,213,225,0.75);position:relative;z-index:1;">
                <span style="width:8px;height:8px;border-radius:50%;background:#10b981;box-shadow:0 0 10px #10b981;display:inline-block;"></span>
                <span>System Ready &bull; Encrypted Session</span>
            </div>
        </div>

        <div class="auth-form-pane" style="justify-content:center;padding:52px 48px;">
            <div>
                <h2 style="margin:0 0 6px;font-size:1.75rem;font-weight:800;letter-spacing:-0.02em;">Admin Sign In</h2>
                <p style="margin:0 0 22px;font-size:0.88rem;color:var(--text-muted);">Enter your credentials to access the workspace.</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="glass-card card-pad-sm" style="border-color:rgba(239,68,68,0.45);background:rgba(239,68,68,0.1);color:#fca5a5;font-size:0.84rem;margin-bottom:14px;">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form id="loginForm" action="<?php echo e(route('login.attempt')); ?>" method="POST" autocomplete="off" style="display:flex;flex-direction:column;gap:18px;">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label class="form-label" for="loginUsername">Admin Username / ID</label>
                    <input type="text" id="loginUsername" name="username" value="<?php echo e(old('username')); ?>" class="form-control" style="padding:13px 16px;font-size:0.95rem;" required autofocus placeholder="Enter admin username">
                </div>

                <div class="form-group">
                    <label class="form-label" for="loginPassword">Admin Password</label>
                    <input type="password" id="loginPassword" name="password" class="form-control" style="padding:13px 16px;font-size:0.95rem;" required placeholder="Enter admin password">
                </div>

                <button type="submit" class="btn btn-primary" id="loginSubmitBtn" style="width:100%;padding:14px;margin-top:6px;font-size:0.95rem;font-weight:700;">
                    Unlock Workspace
                </button>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const form = document.getElementById('loginForm');
    const card = document.getElementById('authCard');
    const btn = document.getElementById('loginSubmitBtn');
    if (form && card) {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) return;
            e.preventDefault();
            if (btn) btn.textContent = 'Unlocking...';
            card.classList.add('auth-exit');
            setTimeout(() => form.submit(), 380);
        });
    }
})();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\1\resources\views/auth/login.blade.php ENDPATH**/ ?>