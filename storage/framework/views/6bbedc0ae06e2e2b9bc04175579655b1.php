<?php $__env->startSection('title', ($content->seo_title ?: $content->title) . ' — Drishti'); ?>
<?php $__env->startSection('meta_description', $content->seo_description ?: $content->excerpt); ?>

<?php $__env->startSection('content'); ?>
<div class="public-wrap" style="max-width:980px;">
    <a href="<?php echo e(route('showcase')); ?>" class="btn btn-ghost btn-sm" style="align-self:flex-start;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        <span>Back to Website Content</span>
    </a>

    <article class="glass-card card-pad-lg reveal" style="display:flex;flex-direction:column;gap:26px;">
        <div class="cover-banner grad-<?php echo e($content->gradient_preset); ?>" style="min-height:260px;padding:28px;">
            <?php if($content->image_url): ?>
                <img src="<?php echo e($content->image_url); ?>" alt="<?php echo e($content->title); ?>" class="cover-img">
                <div class="cover-scrim"></div>
            <?php endif; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                <span class="badge badge-glass"><?php echo e($content->category?->name ?? 'General'); ?></span>
                <div style="display:flex;gap:8px;">
                    <span class="badge badge-glass"><?php echo e($content->type_label); ?></span>
                    <?php if($content->is_featured): ?>
                        <span class="badge badge-glass">&#9733; Featured</span>
                    <?php endif; ?>
                </div>
            </div>
            <div>
                <h1 style="margin:0 0 8px;font-size:clamp(1.6rem,3.4vw,2.6rem);font-weight:800;line-height:1.15;letter-spacing:-0.03em;">
                    <?php echo e($content->title); ?>

                </h1>
                <?php if($content->subtitle): ?>
                    <p style="margin:0;font-size:1.06rem;opacity:0.92;max-width:65ch;"><?php echo e($content->subtitle); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding-bottom:18px;border-bottom:1px solid var(--border);">
            <div style="display:flex;align-items:center;gap:12px;">
                <div class="avatar grad-<?php echo e($content->author?->avatar_gradient ?? 'indigo-aurora'); ?>">
                    <?php echo e($content->author?->initials ?? 'K'); ?>

                </div>
                <div>
                    <div class="small fw-700"><?php echo e($content->author?->name ?? 'Editor'); ?></div>
                    <div class="xs muted">
                        <?php echo e($content->author?->job_title ?? 'Editorial Team'); ?>

                        &bull; Published <?php echo e($content->published_at?->format('F d, Y') ?? $content->created_at->format('F d, Y')); ?>

                    </div>
                </div>
            </div>

            <div style="display:flex;gap:14px;align-items:center;" class="xs muted mono">
                <span><?php echo e($content->read_time_minutes); ?> min read</span>
                <span>&bull;</span>
                <span><?php echo e(number_format($content->views_count)); ?> views</span>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('contents.edit', $content)); ?>" class="btn btn-ghost btn-sm">Edit Record</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if($content->excerpt): ?>
            <div style="padding:18px 22px;border-radius:14px;background:rgba(var(--accent-rgb),0.08);border-left:3px solid var(--accent-2);font-size:1.04rem;font-weight:500;color:var(--text-primary);">
                <?php echo e($content->excerpt); ?>

            </div>
        <?php endif; ?>

        <div class="article-body">
            <?php $__currentLoopData = preg_split('/\r?\n\r?\n/', trim($content->body)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p><?php echo e($paragraph); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if(count($content->tag_list)): ?>
            <div style="display:flex;gap:8px;flex-wrap:wrap;padding-top:16px;border-top:1px solid var(--border);">
                <?php $__currentLoopData = $content->tag_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="tag-pill">#<?php echo e($tag); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </article>

    <?php if($related->count()): ?>
        <section class="reveal delay-1" style="display:flex;flex-direction:column;gap:18px;">
            <h2 style="margin:0;font-size:1.35rem;font-weight:800;">Continue Exploring</h2>
            <div class="content-grid">
                <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="glass-card content-card">
                        <a href="<?php echo e(route('public.show', $item->slug)); ?>" class="cover-banner grad-<?php echo e($item->gradient_preset); ?>" style="min-height:130px;">
                            <span class="badge badge-glass" style="align-self:flex-start;"><?php echo e($item->category?->name); ?></span>
                            <span class="xs mono" style="opacity:0.9;"><?php echo e($item->read_time_minutes); ?> min read</span>
                        </a>
                        <div class="content-card-body">
                            <h3 class="content-card-title" style="margin:0;font-size:0.98rem;">
                                <a href="<?php echo e(route('public.show', $item->slug)); ?>"><?php echo e($item->title); ?></a>
                            </h3>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\public\show.blade.php ENDPATH**/ ?>