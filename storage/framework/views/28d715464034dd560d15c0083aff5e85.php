<?php $__env->startSection('title', 'MVC Architecture'); ?>
<?php $__env->startSection('breadcrumb', 'Documentation / Clean Laravel CMS Architecture'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> System Blueprint</span>
        <h1 class="page-title">Clean Laravel CMS <span class="text-gradient">MVC Request Flow</span></h1>
        <p class="small subtle" style="margin:0;">Interactive overview of how every HTTP request moves through Drishti layers to MySQL and Blade templates.</p>
    </div>
    <a href="<?php echo e(route('contents.index')); ?>" class="btn btn-primary btn-sm">Explore Live CRUD</a>
</div>

<section class="glass-card card-pad-lg reveal delay-1" style="display:flex;flex-direction:column;gap:22px;">
    <div class="arch-flow">
        <div class="arch-node">
            <span class="badge badge-indigo" style="align-self:flex-start;">01 &bull; Entry &amp; Guards</span>
            <strong class="small">public/index.php</strong>
            <span class="xs subtle">Bootstraps Laravel 10 kernel and passes traffic into middleware.</span>
            <div class="mono xs muted" style="margin-top:auto;">Global &bull; web &bull; auth &bull; CSRF</div>
        </div>

        <div class="arch-node">
            <span class="badge badge-cyan" style="align-self:flex-start;">02 &bull; Routing</span>
            <strong class="small">routes/web.php</strong>
            <span class="xs subtle">Named resource routes dispatch requests to focused MVC controllers.</span>
            <div class="mono xs muted" style="margin-top:auto;">home &bull; dashboard &bull; contents.* &bull; categories.*</div>
        </div>

        <div class="arch-node">
            <span class="badge badge-amber" style="align-self:flex-start;">03 &bull; Controllers</span>
            <strong class="small">App\Http\Controllers</strong>
            <span class="xs subtle">Dashboard, Content, Category, ContentWorkflow, PublicSite, Auth.</span>
            <div class="mono xs muted" style="margin-top:auto;">Form Requests validate input</div>
        </div>

        <div class="arch-node">
            <span class="badge badge-emerald" style="align-self:flex-start;">04 &bull; Eloquent &amp; DB</span>
            <strong class="small">App\Models + MySQL</strong>
            <span class="xs subtle">Content, Category, User, WorkflowLog backed by indexed tables.</span>
            <div class="mono xs muted" style="margin-top:auto;"><?php echo e($stats['contents']); ?> contents &bull; <?php echo e($stats['workflow_logs']); ?> logs</div>
        </div>

        <div class="arch-node">
            <span class="badge badge-rose" style="align-self:flex-start;">05 &bull; Blade UI</span>
            <strong class="small">resources/views</strong>
            <span class="xs subtle">Color-graded glassmorphic templates returned as crisp HTML responses.</span>
            <div class="mono xs muted" style="margin-top:auto;">4 LUT Themes + Responsive</div>
        </div>
    </div>
</section>

<section class="grid-2 reveal delay-2">
    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <h2 style="margin:0;font-size:1.15rem;font-weight:800;">Implemented Controllers</h2>
        <div style="display:flex;flex-direction:column;gap:10px;">
            <div style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--surface-input);">
                <div class="small fw-700 mono">DashboardController</div>
                <div class="xs subtle">Aggregates live KPI metrics, status distribution, review queue &amp; audit logs.</div>
            </div>
            <div style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--surface-input);">
                <div class="small fw-700 mono">ContentController</div>
                <div class="xs subtle">Full CRUD (index, create, store, show, edit, update, destroy), filtering, image uploads &amp; CSV export.</div>
            </div>
            <div style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--surface-input);">
                <div class="small fw-700 mono">CategoryController</div>
                <div class="xs subtle">Complete taxonomy CRUD (index, store, update, destroy) with referential safety checks.</div>
            </div>
            <div style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--surface-input);">
                <div class="small fw-700 mono">ContentWorkflowController</div>
                <div class="xs subtle">Handles submit, approve, publish, reject, archive &amp; restore transitions into workflow_logs.</div>
            </div>
        </div>
    </div>

    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <h2 style="margin:0;font-size:1.15rem;font-weight:800;">MySQL Database Tables</h2>
        <div class="table-wrap">
            <table class="data-table" style="min-width:0;">
                <thead>
                    <tr>
                        <th>Table</th>
                        <th>Live Rows</th>
                        <th>Purpose</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="mono fw-700">client_websites</td>
                        <td><span class="badge badge-indigo"><?php echo e($stats['client_websites']); ?></span></td>
                        <td class="small subtle">All managed client sites &amp; AI HTML previews</td>
                    </tr>
                    <tr>
                        <td class="mono fw-700">ai_generations</td>
                        <td><span class="badge badge-cyan"><?php echo e($stats['ai_generations']); ?></span></td>
                        <td class="small subtle">Prompt history &amp; AI-generated website versions</td>
                    </tr>
                    <tr>
                        <td class="mono fw-700">contents</td>
                        <td><span class="badge badge-indigo"><?php echo e($stats['contents']); ?></span></td>
                        <td class="small subtle">Website pages, heroes, guides, SEO &amp; status</td>
                    </tr>
                    <tr>
                        <td class="mono fw-700">categories</td>
                        <td><span class="badge badge-cyan"><?php echo e($stats['categories']); ?></span></td>
                        <td class="small subtle">Color-coded taxonomy channels</td>
                    </tr>
                    <tr>
                        <td class="mono fw-700">workflow_logs</td>
                        <td><span class="badge badge-amber"><?php echo e($stats['workflow_logs']); ?></span></td>
                        <td class="small subtle">Immutable editorial transition history</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\architecture.blade.php ENDPATH**/ ?>