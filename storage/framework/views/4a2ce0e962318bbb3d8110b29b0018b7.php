<?php $__env->startSection('title', 'Client Websites'); ?>
<?php $__env->startSection('breadcrumb', 'Agency / Client Websites Portfolio'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Single-Admin Client Portfolio</span>
        <h1 class="page-title">Client <span class="text-gradient">Websites</span></h1>
        <p class="small subtle" style="margin:0;">Create, build with AI, preview live, export HTML, and manage every client website from one control center.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?php echo e(route('ai-studio.index')); ?>" class="btn btn-cyan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l2.4 7.4H22l-6 4.6 2.3 7L12 16.5 5.7 21l2.3-7-6-4.6h7.6z"/></svg>
            <span>Build With AI Agent</span>
        </a>
        <a href="<?php echo e(route('clients.create')); ?>" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Add Client Site</span>
        </a>
    </div>
</div>


<div class="filter-tabs reveal delay-1">
    <a href="<?php echo e(route('clients.index', array_filter(['search' => $search]))); ?>" class="filter-tab <?php echo e(!$status ? 'active' : ''); ?>">
        All Clients <span class="count"><?php echo e($statusCounts['all']); ?></span>
    </a>
    <?php $__currentLoopData = \App\Models\ClientWebsite::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('clients.index', array_filter(['status' => $key, 'search' => $search]))); ?>"
           class="filter-tab <?php echo e($status === $key ? 'active' : ''); ?>">
            <?php echo e($meta['label']); ?> <span class="count"><?php echo e($statusCounts[$key] ?? 0); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<form method="GET" action="<?php echo e(route('clients.index')); ?>" class="glass-card card-pad-sm reveal delay-1" style="display:flex;gap:10px;flex-wrap:wrap;">
    <?php if($status): ?> <input type="hidden" name="status" value="<?php echo e($status); ?>"> <?php endif; ?>
    <input type="text" name="search" value="<?php echo e($search); ?>" class="form-control" style="flex:1;min-width:240px;" placeholder="Search client name, domain, website, or industry...">
    <button type="submit" class="btn btn-primary btn-sm">Search</button>
    <?php if($search || $status): ?>
        <a href="<?php echo e(route('clients.index')); ?>" class="btn btn-ghost btn-sm">Reset</a>
    <?php endif; ?>
</form>

<?php if($clients->count()): ?>
    <section class="content-grid reveal delay-2">
        <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $themeIndex = ($loop->index % 6) + 1;
            ?>
            <article class="glass-card content-card <?php echo e($client->is_featured ? 'featured-ring' : ''); ?>">
                <div class="cover-banner has-preview-fx site-theme-<?php echo e($themeIndex); ?>" style="min-height:142px;">
                    <div class="preview-browser-bar">
                        <span class="preview-dots"><i></i><i></i><i></i></span>
                        <span class="preview-url"><?php echo e($client->domain ?: $client->slug . '.drishti.local'); ?></span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;position:relative;z-index:2;">
                        <span class="badge badge-<?php echo e($client->status_meta['tone']); ?>" style="background:rgba(9,11,22,0.78);backdrop-filter:blur(6px);">
                            <span class="badge-dot"></span><?php echo e($client->status_meta['label']); ?>

                        </span>
                        <?php if($client->has_ai_site): ?>
                            <span class="badge badge-glass">AI Ready</span>
                        <?php endif; ?>
                    </div>
                    <div style="position:relative;z-index:2;">
                        <div class="xs" style="opacity:0.86;text-transform:uppercase;letter-spacing:.08em;font-weight:700;"><?php echo e($client->industry); ?></div>
                        <div style="font-size:1.15rem;font-weight:800;line-height:1.2;"><?php echo e($client->client_name); ?></div>
                    </div>
                </div>

                <div class="content-card-body">
                    <h3 class="content-card-title" style="margin:0;">
                        <a href="<?php echo e(route('clients.show', $client)); ?>"><?php echo e($client->website_name); ?></a>
                    </h3>
                    <div class="xs muted mono"><?php echo e($client->domain ?: 'preview:/clients/' . $client->slug); ?></div>
                    <p class="small subtle" style="margin:0;">
                        <?php echo e(\Illuminate\Support\Str::limit($client->notes ?: 'Managed in your single-admin agency workspace.', 96)); ?>

                    </p>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:4px;">
                        <span class="tag-pill"><?php echo e($client->contents_count); ?> CMS pages</span>
                        <span class="tag-pill"><?php echo e($client->ai_generations_count); ?> AI builds</span>
                    </div>
                </div>

                <div class="content-card-footer">
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <?php if($client->has_ai_site): ?>
                            <a href="<?php echo e(route('clients.preview', $client)); ?>" target="_blank" class="btn btn-emerald btn-sm">Preview &nearr;</a>
                        <?php else: ?>
                            <a href="<?php echo e(route('ai-studio.index', ['client_id' => $client->id])); ?>" class="btn btn-cyan btn-sm">Build AI</a>
                        <?php endif; ?>
                        <a href="<?php echo e(route('clients.show', $client)); ?>" class="btn btn-ghost btn-sm">Manage</a>
                    </div>
                    <button type="button"
                            class="btn btn-danger btn-icon"
                            title="Delete client site"
                            data-confirm-delete
                            data-action="<?php echo e(route('clients.destroy', $client)); ?>"
                            data-label="client site “<?php echo e($client->website_name); ?>”">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                    </button>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <?php echo e($clients->links()); ?>

<?php else: ?>
    <div class="glass-card card-pad-lg" style="text-align:center;">
        <h3 style="margin:0 0 8px;">No client websites found</h3>
        <p class="small muted" style="margin:0 0 18px;">Add your first client website or generate one directly inside the AI Website Maker.</p>
        <div style="display:flex;justify-content:center;gap:10px;">
            <a href="<?php echo e(route('clients.create')); ?>" class="btn btn-primary">Add Client Website</a>
            <a href="<?php echo e(route('ai-studio.index')); ?>" class="btn btn-ghost">Open AI Website Maker</a>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\1\resources\views/clients/index.blade.php ENDPATH**/ ?>