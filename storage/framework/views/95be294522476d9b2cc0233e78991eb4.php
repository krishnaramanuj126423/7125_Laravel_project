<?php $__env->startSection('title', 'Website Content'); ?>
<?php $__env->startSection('breadcrumb', 'CMS / Website Content Records'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Complete CRUD Directory</span>
        <h1 class="page-title">Website <span class="text-gradient">Content</span></h1>
        <p class="small subtle" style="margin:0;">Search, filter, preview, approve, publish, and manage every record stored in MySQL.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?php echo e(route('contents.export', request()->query())); ?>" class="btn btn-ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span>Export CSV</span>
        </a>
        <a href="<?php echo e(route('contents.create')); ?>" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Create Record</span>
        </a>
    </div>
</div>


<div class="filter-tabs reveal delay-1">
    <?php
        $currentStatus = $filters['status'] ?? '';
        $baseQuery = array_filter(\Illuminate\Support\Arr::except($filters, ['status']));
    ?>
    <a href="<?php echo e(route('contents.index', $baseQuery)); ?>" class="filter-tab <?php echo e($currentStatus === '' ? 'active' : ''); ?>">
        <span>All</span>
        <span class="count"><?php echo e($statusCounts['all']); ?></span>
    </a>
    <?php $__currentLoopData = \App\Models\Content::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('contents.index', array_merge($baseQuery, ['status' => $key]))); ?>"
           class="filter-tab <?php echo e($currentStatus === $key ? 'active' : ''); ?>">
            <span><?php echo e($meta['label']); ?></span>
            <span class="count"><?php echo e($statusCounts[$key] ?? 0); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<form method="GET" action="<?php echo e(route('contents.index')); ?>" class="glass-card card-pad-sm reveal delay-1">
    <?php if($currentStatus): ?>
        <input type="hidden" name="status" value="<?php echo e($currentStatus); ?>">
    <?php endif; ?>
    <input type="hidden" name="view" value="<?php echo e($viewMode); ?>">

    <div style="display:grid;grid-template-columns:2fr 1.1fr 1fr 1fr auto auto;gap:10px;align-items:center;" class="filter-row">
        <input type="text" name="search" value="<?php echo e($filters['search'] ?? ''); ?>" class="form-control" placeholder="Search by title, slug, excerpt, or tags...">

        <select name="category_id" class="form-control">
            <option value="">All Categories</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($category->id); ?>" <?php echo e((string)($filters['category_id'] ?? '') === (string)$category->id ? 'selected' : ''); ?>>
                    <?php echo e($category->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select name="content_type" class="form-control">
            <option value="">All Types</option>
            <?php $__currentLoopData = \App\Models\Content::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $typeKey => $typeLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($typeKey); ?>" <?php echo e(($filters['content_type'] ?? '') === $typeKey ? 'selected' : ''); ?>>
                    <?php echo e($typeLabel); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select name="sort" class="form-control">
            <option value="latest" <?php echo e(($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : ''); ?>>Recently Updated</option>
            <option value="views_desc" <?php echo e(($filters['sort'] ?? '') === 'views_desc' ? 'selected' : ''); ?>>Most Viewed</option>
            <option value="title_asc" <?php echo e(($filters['sort'] ?? '') === 'title_asc' ? 'selected' : ''); ?>>Title A–Z</option>
            <option value="order_asc" <?php echo e(($filters['sort'] ?? '') === 'order_asc' ? 'selected' : ''); ?>>Sort Order</option>
            <option value="oldest" <?php echo e(($filters['sort'] ?? '') === 'oldest' ? 'selected' : ''); ?>>Oldest First</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">Apply</button>

        <div style="display:flex;gap:4px;">
            <a href="<?php echo e(route('contents.index', array_merge(request()->query(), ['view' => 'grid']))); ?>"
               class="btn <?php echo e($viewMode === 'grid' ? 'btn-primary' : 'btn-ghost'); ?> btn-icon" title="Grid View">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            </a>
            <a href="<?php echo e(route('contents.index', array_merge(request()->query(), ['view' => 'table']))); ?>"
               class="btn <?php echo e($viewMode === 'table' ? 'btn-primary' : 'btn-ghost'); ?> btn-icon" title="Table View">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            </a>
        </div>
    </div>
</form>

<?php $__env->startPush('scripts'); ?>
<style>
@media (max-width: 1120px) {
    .filter-row { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 640px) {
    .filter-row { grid-template-columns: 1fr !important; }
}
</style>
<?php $__env->stopPush(); ?>


<?php if($contents->count()): ?>
    <?php if($viewMode === 'grid'): ?>
        <section class="content-grid reveal delay-2">
            <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="glass-card content-card <?php echo e($item->is_featured ? 'featured-ring' : ''); ?>">
                    <a href="<?php echo e(route('contents.show', $item)); ?>" class="cover-banner grad-<?php echo e($item->gradient_preset); ?>">
                        <?php if($item->image_url): ?>
                            <img src="<?php echo e($item->image_url); ?>" alt="<?php echo e($item->title); ?>" class="cover-img">
                            <div class="cover-scrim"></div>
                        <?php endif; ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <span class="badge badge-<?php echo e($item->status_meta['tone']); ?>" style="background:rgba(6,8,16,0.68);backdrop-filter:blur(8px);">
                                <span class="badge-dot"></span><?php echo e($item->status_meta['label']); ?>

                            </span>
                            <?php if($item->is_featured): ?>
                                <span class="badge badge-glass">&#9733; Featured</span>
                            <?php endif; ?>
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.74rem;opacity:0.92;">
                            <span><?php echo e($item->category?->name); ?></span>
                            <span class="mono"><?php echo e($item->type_label); ?></span>
                        </div>
                    </a>

                    <div class="content-card-body">
                        <h3 class="content-card-title" style="margin:0;">
                            <a href="<?php echo e(route('contents.show', $item)); ?>"><?php echo e($item->title); ?></a>
                        </h3>
                        <p class="xs muted mono" style="margin:0;">/site/<?php echo e($item->slug); ?></p>
                        <p class="small subtle" style="margin:0;">
                            <?php echo e(\Illuminate\Support\Str::limit($item->excerpt ?: $item->subtitle ?: strip_tags($item->body), 104)); ?>

                        </p>
                    </div>

                    <div class="content-card-footer">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="xs muted mono"><?php echo e(number_format($item->views_count)); ?> views</span>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <a href="<?php echo e(route('contents.show', $item)); ?>" class="btn btn-ghost btn-sm">View</a>
                            <a href="<?php echo e(route('contents.edit', $item)); ?>" class="btn btn-ghost btn-sm">Edit</a>
                            <button type="button"
                                    class="btn btn-danger btn-icon"
                                    title="Delete record"
                                    data-confirm-delete
                                    data-action="<?php echo e(route('contents.destroy', $item)); ?>"
                                    data-label="“<?php echo e($item->title); ?>”">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            </button>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>
    <?php else: ?>
        <section class="glass-card reveal delay-2">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Content Record</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Updated</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $contents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:12px;">
                                        <span class="grad-<?php echo e($item->gradient_preset); ?>" style="width:42px;height:42px;border-radius:10px;flex-shrink:0;display:grid;place-items:center;color:#fff;font-weight:800;font-size:0.78rem;">
                                            <?php echo e(strtoupper(substr($item->title, 0, 2))); ?>

                                        </span>
                                        <div style="min-width:0;">
                                            <a href="<?php echo e(route('contents.show', $item)); ?>" class="fw-700" style="display:block;">
                                                <?php echo e($item->title); ?>

                                                <?php if($item->is_featured): ?>
                                                    <span style="color:#fbbf24;" title="Featured">&#9733;</span>
                                                <?php endif; ?>
                                            </a>
                                            <span class="xs muted mono">/site/<?php echo e($item->slug); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td class="small"><?php echo e($item->category?->name); ?></td>
                                <td class="small muted"><?php echo e($item->type_label); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo e($item->status_meta['tone']); ?>">
                                        <span class="badge-dot"></span><?php echo e($item->status_meta['label']); ?>

                                    </span>
                                </td>
                                <td class="mono small"><?php echo e(number_format($item->views_count)); ?></td>
                                <td class="xs muted"><?php echo e($item->updated_at->diffForHumans()); ?></td>
                                <td style="text-align:right;">
                                    <div style="display:inline-flex;gap:6px;">
                                        <a href="<?php echo e(route('contents.show', $item)); ?>" class="btn btn-ghost btn-sm">View</a>
                                        <a href="<?php echo e(route('contents.edit', $item)); ?>" class="btn btn-ghost btn-sm">Edit</a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-confirm-delete
                                                data-action="<?php echo e(route('contents.destroy', $item)); ?>"
                                                data-label="“<?php echo e($item->title); ?>”">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>

    <?php echo e($contents->links()); ?>

<?php else: ?>
    <div class="glass-card card-pad-lg reveal delay-2" style="text-align:center;">
        <h3 style="margin:0 0 8px;">No Website Content records match these filters</h3>
        <p class="small muted" style="margin:0 0 20px;">Clear your active filters or create a brand new content item.</p>
        <div style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
            <a href="<?php echo e(route('contents.index')); ?>" class="btn btn-ghost">Reset Filters</a>
            <a href="<?php echo e(route('contents.create')); ?>" class="btn btn-primary">Create First Record</a>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\contents\index.blade.php ENDPATH**/ ?>