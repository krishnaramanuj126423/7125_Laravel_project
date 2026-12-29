<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startSection('breadcrumb', 'Drishti / Websites Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Drishti Admin Workspace</span>
        <h1 class="page-title">Welcome back, <span class="text-gradient"><?php echo e(auth()->user()->name); ?></span></h1>
        <p class="small subtle" style="margin:0;">Click any website below to edit, preview, or download its ZIP package — or open the AI Website Maker to build a new site.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?php echo e(route('ai-studio.index')); ?>" class="btn btn-ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7L12 16.5 5.7 21l2.3-7-6-4.6h7.6z"/></svg>
            <span>AI Website Maker</span>
        </a>
        <a href="<?php echo e(route('clients.create')); ?>" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Add Website</span>
        </a>
    </div>
</div>


<section class="glass-card card-pad reveal delay-1" style="display:flex;flex-direction:column;gap:16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <div>
            <h2 style="margin:0;font-size:1.18rem;font-weight:800;">All Websites Directory</h2>
            <p class="xs muted" style="margin:3px 0 0;">Click or hover on any website name to reveal <strong style="color:var(--text-secondary);">Edit Data/Site</strong>, <strong style="color:var(--text-secondary);">Preview Site</strong>, <strong style="color:var(--text-secondary);">Download ZIP</strong>, and <strong style="color:var(--text-secondary);">Delete</strong>.</p>
        </div>
        <a href="<?php echo e(route('clients.index')); ?>" class="btn btn-ghost btn-sm">Full Portfolio View &rarr;</a>
    </div>

    <div class="drishti-sites-grid" id="drishtiSitesGrid">
        <?php $__empty_1 = true; $__currentLoopData = $allClients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="drishti-site-card" data-site-card>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                    <span class="badge badge-<?php echo e($client->status_meta['tone']); ?>"><?php echo e($client->status_meta['label']); ?></span>
                    <span class="xs muted"><?php echo e($client->industry); ?></span>
                </div>

                <button type="button" class="drishti-site-name-btn" data-site-toggle aria-expanded="false">
                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo e($client->website_name); ?></span>
                    <svg class="drishti-site-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                </button>

                <div class="xs muted mono" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?php echo e($client->domain ?: $client->slug . '.drishti.local'); ?>

                </div>

                <div class="drishti-site-actions">
                    <a href="<?php echo e(route('clients.edit', $client)); ?>" class="drishti-action-pill edit" title="Edit Data / Site">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        <span>Edit</span>
                    </a>
                    <a href="<?php echo e(route('clients.preview', $client)); ?>" target="_blank" class="drishti-action-pill preview" title="Preview Website">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        <span>Preview</span>
                    </a>
                    <a href="<?php echo e(route('clients.download', $client)); ?>" class="drishti-action-pill zip" title="Download Website ZIP">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span>ZIP</span>
                    </a>
                    <button type="button"
                            class="drishti-action-pill delete"
                            title="Delete Website"
                            data-confirm-delete
                            data-action="<?php echo e(route('clients.destroy', $client)); ?>"
                            data-label="website “<?php echo e($client->website_name); ?>”">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        <span>Delete</span>
                    </button>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="small muted">No websites created yet. Open the <a href="<?php echo e(route('ai-studio.index')); ?>" class="text-gradient fw-700">AI Website Maker</a> to generate your first website!</div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('[data-site-card]');
    cards.forEach((card) => {
        const toggleBtn = card.querySelector('[data-site-toggle]');
        card.addEventListener('click', (e) => {
            if (e.target.closest('a') || e.target.closest('[data-confirm-delete]')) return;
            const willOpen = !card.classList.contains('is-open');
            cards.forEach((c) => {
                c.classList.remove('is-open');
                const b = c.querySelector('[data-site-toggle]');
                if (b) b.setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
                card.classList.add('is-open');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\1\resources\views/dashboard.blade.php ENDPATH**/ ?>