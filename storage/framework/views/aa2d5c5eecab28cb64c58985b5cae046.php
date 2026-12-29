<?php $__env->startSection('title', $content->title); ?>
<?php $__env->startSection('breadcrumb', 'Website Content / Record #' . $content->id); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
            <span class="badge badge-<?php echo e($content->status_meta['tone']); ?>">
                <span class="badge-dot"></span><?php echo e($content->status_meta['label']); ?>

            </span>
            <span class="badge badge-indigo"><?php echo e($content->category?->name); ?></span>
            <span class="badge badge-slate"><?php echo e($content->type_label); ?></span>
            <?php if($content->is_featured): ?>
                <span class="badge badge-amber">&#9733; Featured</span>
            <?php endif; ?>
        </div>
        <h1 class="page-title" style="margin-top:0;"><?php echo e($content->title); ?></h1>
        <p class="small mono muted" style="margin:0;">/site/<?php echo e($content->slug); ?> &bull; <?php echo e($content->read_time_minutes); ?> min read &bull; <?php echo e(number_format($content->views_count)); ?> views</p>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <?php if($content->status === 'published'): ?>
            <a href="<?php echo e(route('public.show', $content->slug)); ?>" target="_blank" class="btn btn-emerald btn-sm">Open Live Page &nearr;</a>
        <?php endif; ?>
        <a href="<?php echo e(route('contents.edit', $content)); ?>" class="btn btn-primary btn-sm">Edit Record</a>
        <button type="button"
                class="btn btn-danger btn-sm"
                data-confirm-delete
                data-action="<?php echo e(route('contents.destroy', $content)); ?>"
                data-label="“<?php echo e($content->title); ?>”">
            Delete
        </button>
    </div>
</div>


<?php
    $steps = [
        'draft' => ['step' => '01', 'title' => 'Draft', 'sub' => 'Authoring & setup'],
        'in_review' => ['step' => '02', 'title' => 'In Review', 'sub' => 'Editorial check'],
        'approved' => ['step' => '03', 'title' => 'Approved', 'sub' => 'Ready for release'],
        'published' => ['step' => '04', 'title' => 'Published', 'sub' => 'Live on public site'],
    ];
    $order = array_keys($steps);
    $currentIndex = array_search($content->status, $order, true);
?>
<section class="glass-card card-pad reveal delay-1" style="display:flex;flex-direction:column;gap:16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <div>
            <h2 style="margin:0;font-size:1.05rem;font-weight:800;">Editorial Workflow Pipeline</h2>
            <p class="xs muted" style="margin:2px 0 0;">Managed via <code class="mono">ContentWorkflowController</code></p>
        </div>
        <?php if($content->status === 'archived'): ?>
            <span class="badge badge-rose">Currently Archived</span>
        <?php endif; ?>
    </div>

    <div class="pipeline">
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $info): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $idx = array_search($key, $order, true);
                $stateClass = '';
                if ($currentIndex !== false) {
                    if ($idx < $currentIndex) $stateClass = 'done';
                    elseif ($idx === $currentIndex) $stateClass = 'current';
                }
            ?>
            <div class="pipeline-step <?php echo e($stateClass); ?>">
                <span class="xs mono muted fw-700">STEP <?php echo e($info['step']); ?></span>
                <strong class="small"><?php echo e($info['title']); ?></strong>
                <span class="xs muted"><?php echo e($info['sub']); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;padding-top:6px;">
        <?php if($content->canTransitionTo('submit')): ?>
            <form action="<?php echo e(route('contents.workflow.submit', $content)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-amber btn-sm">Submit for Review</button>
            </form>
        <?php endif; ?>
        <?php if($content->canTransitionTo('approve')): ?>
            <form action="<?php echo e(route('contents.workflow.approve', $content)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-cyan btn-sm">Approve Content</button>
            </form>
        <?php endif; ?>
        <?php if($content->canTransitionTo('publish')): ?>
            <form action="<?php echo e(route('contents.workflow.publish', $content)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-emerald btn-sm">Publish Live Now</button>
            </form>
        <?php endif; ?>
        <?php if($content->canTransitionTo('reject')): ?>
            <form action="<?php echo e(route('contents.workflow.reject', $content)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-ghost btn-sm">Send Back to Draft</button>
            </form>
        <?php endif; ?>
        <?php if($content->canTransitionTo('archive')): ?>
            <form action="<?php echo e(route('contents.workflow.archive', $content)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-danger btn-sm">Archive</button>
            </form>
        <?php endif; ?>
        <?php if($content->canTransitionTo('restore')): ?>
            <form action="<?php echo e(route('contents.workflow.restore', $content)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-ghost btn-sm">Restore to Draft</button>
            </form>
        <?php endif; ?>
    </div>
</section>

<section class="grid-form reveal delay-2">
    
    <article class="glass-card card-pad" style="display:flex;flex-direction:column;gap:22px;">
        <div class="cover-banner grad-<?php echo e($content->gradient_preset); ?>" style="min-height:220px;padding:24px;">
            <?php if($content->image_url): ?>
                <img src="<?php echo e($content->image_url); ?>" alt="<?php echo e($content->title); ?>" class="cover-img">
                <div class="cover-scrim"></div>
            <?php endif; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span class="badge badge-glass">Cover Preset: <?php echo e(\App\Models\Content::GRADIENT_PRESETS[$content->gradient_preset]['label'] ?? $content->gradient_preset); ?></span>
                <span class="badge badge-glass mono">#<?php echo e($content->id); ?></span>
            </div>
            <div>
                <h2 style="margin:0 0 6px;font-size:1.65rem;font-weight:800;line-height:1.2;"><?php echo e($content->title); ?></h2>
                <?php if($content->subtitle): ?>
                    <p style="margin:0;opacity:0.9;font-size:0.96rem;"><?php echo e($content->subtitle); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <?php if($content->excerpt): ?>
            <div style="padding:16px 18px;border-radius:12px;background:rgba(var(--accent-rgb),0.08);border-left:3px solid var(--accent-2);font-size:0.96rem;">
                <?php echo e($content->excerpt); ?>

            </div>
        <?php endif; ?>

        <div class="article-body">
            <?php $__currentLoopData = preg_split('/\r?\n\r?\n/', trim($content->body)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($paragraph); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if(count($content->tag_list)): ?>
            <div style="display:flex;gap:8px;flex-wrap:wrap;padding-top:12px;border-top:1px solid var(--border);">
                <?php $__currentLoopData = $content->tag_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="tag-pill">#<?php echo e($tag); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </article>

    
    <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:12px;">
            <h3 style="margin:0;font-size:1rem;font-weight:800;">Record Metadata</h3>
            <div style="display:flex;flex-direction:column;gap:8px;font-size:0.84rem;">
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Author</span><strong><?php echo e($content->author?->name ?? '—'); ?></strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Reviewer</span><strong><?php echo e($content->reviewer?->name ?? 'Unassigned'); ?></strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Sort Order</span><strong class="mono"><?php echo e($content->sort_order); ?></strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Created</span><strong><?php echo e($content->created_at->format('M d, Y H:i')); ?></strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Published</span><strong><?php echo e($content->published_at?->format('M d, Y H:i') ?? 'Not yet live'); ?></strong></div>
            </div>
        </div>

        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:10px;">
            <span class="xs muted fw-700" style="text-transform:uppercase;letter-spacing:.1em;">Search Engine Preview</span>
            <div style="padding:14px;border-radius:12px;background:var(--surface-input);border:1px solid var(--border);">
                <div class="xs mono" style="color:var(--accent-2);margin-bottom:4px;"><?php echo e(url('/site/' . $content->slug)); ?></div>
                <div class="fw-700" style="font-size:0.96rem;margin-bottom:4px;"><?php echo e($content->seo_title ?: $content->title); ?></div>
                <div class="xs subtle"><?php echo e(\Illuminate\Support\Str::limit($content->seo_description ?: $content->excerpt ?: strip_tags($content->body), 155)); ?></div>
            </div>
        </div>

        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
            <h3 style="margin:0;font-size:1rem;font-weight:800;">Workflow Audit Log</h3>
            <div class="timeline">
                <?php $__empty_1 = true; $__currentLoopData = $content->workflowLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap;">
                                <span class="badge badge-<?php echo e($log->action_meta['tone']); ?>"><?php echo e($log->action_meta['label']); ?></span>
                                <span class="xs muted"><?php echo e($log->created_at->diffForHumans()); ?></span>
                            </div>
                            <div class="xs subtle" style="margin-top:4px;"><?php echo e($log->note); ?></div>
                            <div class="xs muted" style="margin-top:2px;">By <?php echo e($log->user?->name ?? 'System'); ?></div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="xs muted">No workflow events logged yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\contents\show.blade.php ENDPATH**/ ?>