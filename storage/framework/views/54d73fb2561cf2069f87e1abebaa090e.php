<?php $__env->startSection('title', $client->website_name); ?>
<?php $__env->startSection('breadcrumb', 'Client Websites / ' . $client->client_name); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
            <span class="badge badge-<?php echo e($client->status_meta['tone']); ?>"><span class="badge-dot"></span><?php echo e($client->status_meta['label']); ?></span>
            <span class="badge badge-indigo"><?php echo e($client->industry); ?></span>
            <?php if($client->has_ai_site): ?>
                <span class="badge badge-emerald">AI Website Attached</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title" style="margin-top:0;"><?php echo e($client->website_name); ?></h1>
        <p class="small mono muted" style="margin:0;"><?php echo e($client->domain ?: 'No custom domain yet'); ?> &bull; <?php echo e($client->tech_stack); ?> &bull; <?php echo e($client->client_email ?: 'No client email'); ?></p>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="<?php echo e(route('ai-studio.index', ['client_id' => $client->id])); ?>" class="btn btn-cyan btn-sm">Open in AI Website Maker</a>
        <?php if($client->has_ai_site): ?>
            <a href="<?php echo e(route('clients.preview', $client)); ?>" target="_blank" class="btn btn-emerald btn-sm">Fullscreen Preview &nearr;</a>
            <a href="<?php echo e(route('clients.download', $client)); ?>" class="btn btn-ghost btn-sm">Download ZIP</a>
        <?php endif; ?>
        <a href="<?php echo e(route('clients.edit', $client)); ?>" class="btn btn-primary btn-sm">Edit Details</a>
        <button type="button"
                class="btn btn-danger btn-sm"
                data-confirm-delete
                data-action="<?php echo e(route('clients.destroy', $client)); ?>"
                data-label="client site “<?php echo e($client->website_name); ?>”">
            Delete
        </button>
    </div>
</div>

<?php if($client->has_ai_site): ?>
    <section class="glass-card reveal delay-1">
        <div class="preview-toolbar">
            <div>
                <strong class="small">Live AI-Generated Website Preview</strong>
                <div class="xs muted"><?php echo e(\Illuminate\Support\Str::limit($client->last_ai_prompt, 110)); ?></div>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
                <div class="segmented">
                    <button type="button" class="seg-btn active" data-viewport="desktop">Desktop</button>
                    <button type="button" class="seg-btn" data-viewport="tablet">Tablet</button>
                    <button type="button" class="seg-btn" data-viewport="mobile">Mobile</button>
                </div>
            </div>
        </div>
        <div class="iframe-stage" id="aiIframeStage">
            <iframe id="aiPreviewIframe" class="preview-iframe" sandbox="allow-same-origin allow-scripts" src="<?php echo e(route('clients.preview', $client)); ?>" title="<?php echo e($client->website_name); ?>"></iframe>
        </div>
    </section>
<?php else: ?>
    <section class="glass-card card-pad-lg reveal delay-1" style="text-align:center;">
        <h3 style="margin:0 0 8px;">No AI website generated for <?php echo e($client->client_name); ?> yet</h3>
        <p class="small muted" style="margin:0 0 18px;">Launch the Master AI Website Builder Agent with this client pre-selected to generate their complete responsive website from a prompt.</p>
        <a href="<?php echo e(route('ai-studio.index', ['client_id' => $client->id])); ?>" class="btn btn-primary">Generate Website with AI Agent</a>
    </section>
<?php endif; ?>

<section class="grid-2 reveal delay-2">
    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h2 style="margin:0;font-size:1.1rem;font-weight:800;">Linked CMS Content Records</h2>
            <a href="<?php echo e(route('contents.create')); ?>" class="btn btn-ghost btn-sm">+ Add Page</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $client->contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('contents.show', $item)); ?>" style="display:flex;justify-content:space-between;align-items:center;padding:11px 13px;border-radius:11px;border:1px solid var(--border);background:var(--surface-input);">
                <div>
                    <div class="small fw-700"><?php echo e($item->title); ?></div>
                    <div class="xs muted"><?php echo e($item->category?->name); ?> &bull; <?php echo e($item->type_label); ?></div>
                </div>
                <span class="badge badge-<?php echo e($item->status_meta['tone']); ?>"><?php echo e($item->status_meta['label']); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="small muted" style="margin:0;">No CMS records linked yet. Assign this client when creating/editing Website Content.</p>
        <?php endif; ?>
    </div>

    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <h2 style="margin:0;font-size:1.1rem;font-weight:800;">AI Generation History</h2>
        <?php $__empty_1 = true; $__currentLoopData = $client->aiGenerations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:11px 13px;border-radius:11px;border:1px solid var(--border);background:var(--surface-input);">
                <div style="min-width:0;flex:1;">
                    <div class="small fw-700"><?php echo e(\Illuminate\Support\Str::limit($gen->prompt, 62)); ?></div>
                    <div class="xs muted"><?php echo e(ucfirst($gen->layout_style)); ?> &bull; <?php echo e($gen->created_at->diffForHumans()); ?></div>
                </div>
                <a href="<?php echo e(route('ai-studio.index', ['generation_id' => $gen->id, 'client_id' => $client->id])); ?>" class="btn btn-ghost btn-sm">Open</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="small muted" style="margin:0;">No AI prompts saved for this client yet.</p>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\clients\show.blade.php ENDPATH**/ ?>