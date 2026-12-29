<?php $__env->startSection('title', 'Categories'); ?>
<?php $__env->startSection('breadcrumb', 'Taxonomy / Category Manager'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Taxonomy Channels</span>
        <h1 class="page-title">Content <span class="text-gradient">Categories</span></h1>
        <p class="small subtle" style="margin:0;">Organize Website Content records with color accents, gradient presets, and clean URL slugs.</p>
    </div>
</div>

<section class="grid-form reveal delay-1">
    
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="grid-2">
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
                    <div class="cover-banner grad-<?php echo e($category->gradient_preset); ?>" style="min-height:92px;padding:14px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;">
                            <span class="badge badge-glass mono">#<?php echo e($category->sort_order); ?></span>
                            <span class="badge badge-glass"><?php echo e($category->is_active ? 'Active' : 'Hidden'); ?></span>
                        </div>
                        <div style="font-size:1.12rem;font-weight:800;"><?php echo e($category->name); ?></div>
                    </div>

                    <div style="display:flex;flex-direction:column;gap:6px;flex:1;">
                        <div class="xs mono muted">/site?category=<?php echo e($category->slug); ?></div>
                        <p class="small subtle" style="margin:0;"><?php echo e($category->description ?: 'No description added yet.'); ?></p>
                    </div>

                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:12px;border-top:1px solid var(--border);">
                        <div style="display:flex;gap:8px;align-items:center;">
                            <span style="width:12px;height:12px;border-radius:4px;background:<?php echo e($category->color); ?>;"></span>
                            <span class="xs fw-700"><?php echo e($category->contents_count); ?> records</span>
                            <span class="xs muted">(<?php echo e($category->published_count); ?> live)</span>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <?php
                                $catJson = json_encode($category->only(['name', 'slug', 'description', 'color', 'gradient_preset', 'sort_order', 'is_active']));
                            ?>
                            <button type="button"
                                    class="btn btn-ghost btn-sm"
                                    data-action="<?php echo e(route('categories.update', $category)); ?>"
                                    data-edit-category="<?php echo e($catJson); ?>">
                                Edit
                            </button>
                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-confirm-delete
                                    data-action="<?php echo e(route('categories.destroy', $category)); ?>"
                                    data-label="category “<?php echo e($category->name); ?>”">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="glass-card card-pad" style="grid-column:1/-1;text-align:center;">
                    <p class="small muted">No categories created yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="glass-card card-pad" style="position:sticky;top:88px;">
        <h2 style="margin:0 0 4px;font-size:1.15rem;font-weight:800;">Add New Category</h2>
        <p class="xs muted" style="margin:0 0 18px;">Saved via <code class="mono">CategoryController@store</code></p>

        <form action="<?php echo e(route('categories.store')); ?>" method="POST" style="display:flex;flex-direction:column;gap:14px;">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" class="form-control" required placeholder="e.g. Case Studies">
            </div>
            <div class="form-group">
                <label class="form-label">Slug <span class="xs muted">(auto if blank)</span></label>
                <input type="text" name="slug" value="<?php echo e(old('slug')); ?>" class="form-control mono" placeholder="case-studies">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" style="min-height:80px;" placeholder="Brief summary of content inside this channel..."><?php echo e(old('description')); ?></textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Accent Color</label>
                    <input type="color" name="color" value="<?php echo e(old('color', '#6366f1')); ?>" class="form-control" style="height:44px;padding:6px;">
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" value="<?php echo e(old('sort_order', 0)); ?>" min="0" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Gradient Cover Preset</label>
                <select name="gradient_preset" class="form-control">
                    <?php $__currentLoopData = \App\Models\Content::GRADIENT_PRESETS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $preset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(old('gradient_preset') === $key ? 'selected' : ''); ?>><?php echo e($preset['label']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <label class="toggle-row">
                <span class="small fw-600">Active on Live Website</span>
                <span class="toggle-switch">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span class="toggle-slider"></span>
                </span>
            </label>
            <button type="submit" class="btn btn-primary" style="width:100%;">Create Category</button>
        </form>
    </div>
</section>


<div class="modal-backdrop" id="editCategoryModal">
    <div class="glass-card modal-card" style="max-width:520px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 style="margin:0;font-size:1.2rem;font-weight:800;">Edit Category</h3>
            <button type="button" class="btn btn-ghost btn-icon" data-close-modal>&times;</button>
        </div>
        <form id="editCategoryForm" method="POST" action="" style="display:flex;flex-direction:column;gap:14px;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="form-group">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">URL Slug</label>
                <input type="text" name="slug" class="form-control mono">
            </div>
            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" style="min-height:76px;"></textarea>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Accent Color</label>
                    <input type="color" name="color" class="form-control" style="height:44px;padding:6px;">
                </div>
                <div class="form-group">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" min="0" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Gradient Cover Preset</label>
                <select name="gradient_preset" class="form-control">
                    <?php $__currentLoopData = \App\Models\Content::GRADIENT_PRESETS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $preset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>"><?php echo e($preset['label']); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <label class="toggle-row">
                <span class="small fw-600">Active on Live Website</span>
                <span class="toggle-switch">
                    <input type="checkbox" name="is_active" value="1">
                    <span class="toggle-slider"></span>
                </span>
            </label>
            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:6px;">
                <button type="button" class="btn btn-ghost" data-close-modal>Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\categories\index.blade.php ENDPATH**/ ?>