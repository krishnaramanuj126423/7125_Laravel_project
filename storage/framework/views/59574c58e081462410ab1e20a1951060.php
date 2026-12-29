<?php $__env->startSection('title', 'Drishti — Website Content Showcase'); ?>

<?php $__env->startSection('content'); ?>
<div class="public-wrap">
    
    <section class="glass-card featured-ring hero-stage reveal">
        <div>
            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                Live Laravel 10 CMS &bull; Color-Graded Edition
            </span>
            <h1 class="hero-title">
                <?php if($heroContent): ?>
                    <?php echo e($heroContent->title); ?>

                <?php else: ?>
                    Craft &amp; Publish <span class="text-gradient">Website Content</span> Without Friction
                <?php endif; ?>
            </h1>
            <p class="subtle" style="font-size:1.06rem;max-width:58ch;margin:0 0 26px;">
                <?php echo e($heroContent?->excerpt ?? 'A modern Laravel MVC platform featuring Blade templates, MySQL connectivity, complete CRUD operations, approval workflows, and live LUT color grading.'); ?>

            </p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <?php if($heroContent): ?>
                    <a href="<?php echo e(route('public.show', $heroContent->slug)); ?>" class="btn btn-primary">
                        <span>Explore Featured Story</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                <?php endif; ?>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('ai-studio.index')); ?>" class="btn btn-ghost">Launch AI Builder Studio</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-ghost">Admin Workspace Sign In</a>
                <?php endif; ?>
            </div>

            <div style="display:flex;gap:28px;flex-wrap:wrap;margin-top:32px;padding-top:22px;border-top:1px solid var(--border);">
                <div>
                    <div class="fw-800" style="font-size:1.55rem;" data-countup="<?php echo e($stats['published']); ?>">0</div>
                    <div class="xs muted fw-600" style="text-transform:uppercase;letter-spacing:.08em;">Published Records</div>
                </div>
                <div>
                    <div class="fw-800" style="font-size:1.55rem;" data-countup="<?php echo e($stats['categories']); ?>">0</div>
                    <div class="xs muted fw-600" style="text-transform:uppercase;letter-spacing:.08em;">Content Channels</div>
                </div>
                <div>
                    <div class="fw-800 text-gradient" style="font-size:1.55rem;" data-countup="<?php echo e($stats['views']); ?>">0</div>
                    <div class="xs muted fw-600" style="text-transform:uppercase;letter-spacing:.08em;">Total Reads</div>
                </div>
            </div>
        </div>

        <div class="cover-banner grad-<?php echo e($heroContent->gradient_preset ?? 'indigo-aurora'); ?>" style="min-height:310px;padding:24px;">
            <?php if($heroContent?->image_url): ?>
                <img src="<?php echo e($heroContent->image_url); ?>" alt="<?php echo e($heroContent->title); ?>" class="cover-img">
                <div class="cover-scrim"></div>
            <?php endif; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                <span class="badge badge-glass">Featured Hero</span>
                <span class="badge badge-glass mono"><?php echo e($heroContent?->read_time_minutes ?? 3); ?> min read</span>
            </div>
            <div>
                <div class="xs" style="opacity:0.86;font-weight:700;text-transform:uppercase;letter-spacing:.12em;margin-bottom:6px;">
                    <?php echo e($heroContent?->category?->name ?? 'Landing & Hero'); ?>

                </div>
                <div style="font-size:1.35rem;font-weight:800;line-height:1.25;margin-bottom:10px;">
                    <?php echo e($heroContent?->subtitle ?? 'Manage every client website, craft layouts with our AI Website Agent, and publish live content.'); ?>

                </div>
                <div style="display:flex;align-items:center;gap:10px;font-size:0.8rem;opacity:0.9;">
                    <span>By <?php echo e($heroContent?->author?->name ?? 'Krishna Ramanuj'); ?></span>
                    <span>&bull;</span>
                    <span><?php echo e($heroContent?->published_at?->format('M d, Y') ?? now()->format('M d, Y')); ?></span>
                </div>
            </div>
        </div>
    </section>

    
    <section class="reveal delay-1" style="display:flex;flex-direction:column;gap:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;font-size:1.55rem;font-weight:800;letter-spacing:-0.025em;">Published Website Content</h2>
                <p class="small muted" style="margin:2px 0 0;">Live records served dynamically from MySQL via Eloquent ORM and Blade views.</p>
            </div>

            <form action="<?php echo e(route('home')); ?>" method="GET" style="display:flex;gap:8px;min-width:280px;max-width:420px;width:100%;">
                <?php if($activeCategory): ?>
                    <input type="hidden" name="category" value="<?php echo e($activeCategory); ?>">
                <?php endif; ?>
                <input type="text" name="q" value="<?php echo e($search); ?>" class="form-control" placeholder="Search published pages &amp; articles...">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>
        </div>

        <div class="filter-tabs">
            <a href="<?php echo e(route('home', $search ? ['q' => $search] : [])); ?>" class="filter-tab <?php echo e(!$activeCategory ? 'active' : ''); ?>">
                All Channels
            </a>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('home', array_filter(['category' => $category->slug, 'q' => $search]))); ?>"
                   class="filter-tab <?php echo e($activeCategory === $category->slug ? 'active' : ''); ?>">
                    <span><?php echo e($category->name); ?></span>
                    <span class="count"><?php echo e($category->published_count); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    
    <?php if($contents->count()): ?>
        <section class="content-grid reveal delay-2">
            <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="glass-card content-card <?php echo e($item->is_featured ? 'featured-ring' : ''); ?>">
                    <a href="<?php echo e(route('public.show', $item->slug)); ?>" class="cover-banner grad-<?php echo e($item->gradient_preset); ?>">
                        <?php if($item->image_url): ?>
                            <img src="<?php echo e($item->image_url); ?>" alt="<?php echo e($item->title); ?>" class="cover-img">
                            <div class="cover-scrim"></div>
                        <?php endif; ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <span class="badge badge-glass"><?php echo e($item->category?->name ?? 'General'); ?></span>
                            <?php if($item->is_featured): ?>
                                <span class="badge badge-glass">&#9733; Featured</span>
                            <?php endif; ?>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;opacity:0.9;">
                            <span><?php echo e($item->type_label); ?></span>
                            <span class="mono"><?php echo e($item->read_time_minutes); ?> min</span>
                        </div>
                    </a>

                    <div class="content-card-body">
                        <h3 class="content-card-title" style="margin:0;">
                            <a href="<?php echo e(route('public.show', $item->slug)); ?>"><?php echo e($item->title); ?></a>
                        </h3>
                        <p class="small subtle" style="margin:0;">
                            <?php echo e(\Illuminate\Support\Str::limit($item->excerpt ?: $item->subtitle ?: strip_tags($item->body), 118)); ?>

                        </p>
                    </div>

                    <div class="content-card-footer">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="avatar avatar-sm grad-<?php echo e($item->author?->avatar_gradient ?? 'indigo-aurora'); ?>">
                                <?php echo e($item->author?->initials ?? 'K'); ?>

                            </div>
                            <span class="xs subtle fw-600"><?php echo e($item->author?->name ?? 'Editor'); ?></span>
                        </div>
                        <span class="xs muted mono"><?php echo e(number_format($item->views_count)); ?> views</span>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

        <?php echo e($contents->links()); ?>

    <?php else: ?>
        <div class="glass-card card-pad-lg" style="text-align:center;">
            <h3 style="margin:0 0 8px;">No matching published content found</h3>
            <p class="small muted" style="margin:0 0 18px;">Try another search keyword or clear the selected category filter.</p>
            <a href="<?php echo e(route('home')); ?>" class="btn btn-ghost">Reset Filters</a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\public\home.blade.php ENDPATH**/ ?>