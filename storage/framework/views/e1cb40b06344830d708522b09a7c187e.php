<?php
    $isEdit = isset($content) && $content->exists;
    $selectedPreset = old('gradient_preset', $content->gradient_preset ?? 'indigo-aurora');
?>

<div class="grid-form">
    
    <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:16px;">
            <div>
                <h2 style="margin:0;font-size:1.1rem;font-weight:800;">Core Content Details</h2>
                <p class="xs muted" style="margin:2px 0 0;">Headline, slug, summary, and full body copy.</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="contentTitle">Title *</label>
                <input type="text"
                       id="contentTitle"
                       name="title"
                       value="<?php echo e(old('title', $content->title)); ?>"
                       class="form-control"
                       required
                       placeholder="e.g. Launching Our Next-Gen Design System">
                <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="contentSlug">URL Slug <span class="xs muted">(auto-generated)</span></label>
                    <input type="text"
                           id="contentSlug"
                           name="slug"
                           data-locked="<?php echo e($isEdit ? 'true' : 'false'); ?>"
                           value="<?php echo e(old('slug', $content->slug)); ?>"
                           class="form-control mono"
                           placeholder="next-gen-design-system">
                    <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="contentTags">Tags <span class="xs muted">(comma separated)</span></label>
                    <input type="text"
                           id="contentTags"
                           name="tags"
                           value="<?php echo e(old('tags', $content->tags)); ?>"
                           class="form-control"
                           placeholder="cms, design, laravel">
                    <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="contentSubtitle">Subtitle / Eyebrow Line</label>
                <input type="text"
                       id="contentSubtitle"
                       name="subtitle"
                       value="<?php echo e(old('subtitle', $content->subtitle)); ?>"
                       class="form-control"
                       placeholder="A crisp supporting line displayed beneath the hero title.">
                <?php $__errorArgs = ['subtitle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="contentExcerpt">Excerpt / Card Summary</label>
                <textarea id="contentExcerpt"
                          name="excerpt"
                          class="form-control"
                          style="min-height:84px;"
                          placeholder="Short teaser shown on cards and listings..."><?php echo e(old('excerpt', $content->excerpt)); ?></textarea>
                <?php $__errorArgs = ['excerpt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="contentBody">Body Content * <span class="xs muted">Separate paragraphs with a blank line</span></label>
                <textarea id="contentBody"
                          name="body"
                          class="form-control"
                          style="min-height:240px;"
                          required
                          placeholder="Write your full Website Content copy here..."><?php echo e(old('body', $content->body)); ?></textarea>
                <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:16px;">
            <div>
                <h2 style="margin:0;font-size:1.1rem;font-weight:800;">Search Engine Optimization (SEO)</h2>
                <p class="xs muted" style="margin:2px 0 0;">Live length indicators help prevent search snippet truncation.</p>
            </div>

            <div class="form-group">
                <label class="form-label" for="seoTitle">
                    <span>Meta Title</span>
                    <span class="xs muted mono" id="seoTitleCount">0/60 recommended</span>
                </label>
                <input type="text"
                       id="seoTitle"
                       name="seo_title"
                       value="<?php echo e(old('seo_title', $content->seo_title)); ?>"
                       class="form-control"
                       placeholder="Optional custom HTML title tag">
                <?php $__errorArgs = ['seo_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="seoDescription">
                    <span>Meta Description</span>
                    <span class="xs muted mono" id="seoDescCount">0/160 recommended</span>
                </label>
                <textarea id="seoDescription"
                          name="seo_description"
                          class="form-control"
                          style="min-height:82px;"
                          placeholder="Compelling 1–2 sentence search engine description..."><?php echo e(old('seo_description', $content->seo_description)); ?></textarea>
                <?php $__errorArgs = ['seo_description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>
    </div>

    
    <div style="display:flex;flex-direction:column;gap:20px;position:sticky;top:88px;">
        
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span class="xs muted fw-700" style="text-transform:uppercase;letter-spacing:.12em;">Live Card Preview</span>
                <span class="badge badge-cyan">Real-time</span>
            </div>

            <div id="livePreviewBanner" class="cover-banner grad-<?php echo e($selectedPreset); ?>" style="min-height:142px;">
                <img id="livePreviewImg"
                     src="<?php echo e($isEdit && $content->image_url ? $content->image_url : ''); ?>"
                     alt="Preview"
                     class="cover-img"
                     style="<?php echo e($isEdit && $content->image_url ? '' : 'display:none;'); ?>">
                <div class="cover-scrim" style="<?php echo e($isEdit && $content->image_url ? '' : 'opacity:0.35;'); ?>"></div>
                <span class="badge badge-glass" style="align-self:flex-start;">Preview Cover</span>
                <span class="xs mono" id="livePreviewSlug" style="opacity:0.9;">/site/<?php echo e(old('slug', $content->slug ?: 'your-slug')); ?></span>
            </div>

            <div>
                <div class="fw-700" id="livePreviewTitle" style="font-size:1.02rem;line-height:1.3;">
                    <?php echo e(old('title', $content->title ?: 'Your Content Headline')); ?>

                </div>
                <p class="xs subtle" id="livePreviewExcerpt" style="margin:6px 0 0;">
                    <?php echo e(old('excerpt', $content->excerpt ?: $content->subtitle ?: 'Your concise summary appears here with balanced glassmorphic contrast.')); ?>

                </p>
            </div>
        </div>

        
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
            <h2 style="margin:0;font-size:1.06rem;font-weight:800;">Publishing &amp; Classification</h2>

            <div class="form-group">
                <label class="form-label" for="categoryId">Category *</label>
                <select id="categoryId" name="category_id" class="form-control" required>
                    <option value="">Select category...</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php echo e((string) old('category_id', $content->category_id) === (string) $category->id ? 'selected' : ''); ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <?php if(isset($clientWebsites) && $clientWebsites->count()): ?>
                <div class="form-group">
                    <label class="form-label" for="clientWebsiteId">Client Website <span class="xs muted">(optional)</span></label>
                    <select id="clientWebsiteId" name="client_website_id" class="form-control">
                        <option value="">Shared / Portfolio Showcase</option>
                        <?php $__currentLoopData = $clientWebsites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $site): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($site->id); ?>" <?php echo e((string) old('client_website_id', $content->client_website_id) === (string) $site->id ? 'selected' : ''); ?>>
                                <?php echo e($site->client_name); ?> — <?php echo e($site->domain ?: $site->slug); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="contentType">Content Type *</label>
                    <select id="contentType" name="content_type" class="form-control" required>
                        <?php $__currentLoopData = \App\Models\Content::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php echo e(old('content_type', $content->content_type) === $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="contentStatus">Status *</label>
                    <select id="contentStatus" name="status" class="form-control" required>
                        <?php $__currentLoopData = \App\Models\Content::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($key); ?>" <?php echo e(old('status', $content->status) === $key ? 'selected' : ''); ?>><?php echo e($meta['label']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Color-Grading Cover Preset</label>
                <div class="preset-grid">
                    <?php $__currentLoopData = \App\Models\Content::GRADIENT_PRESETS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $preset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="preset-option">
                            <input type="radio" name="gradient_preset" value="<?php echo e($key); ?>" <?php echo e($selectedPreset === $key ? 'checked' : ''); ?>>
                            <span class="preset-tile">
                                <span class="preset-swatch grad-<?php echo e($key); ?>"></span>
                                <span class="xs fw-600" style="text-align:center;"><?php echo e(explode(' ', $preset['label'])[0]); ?></span>
                            </span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Featured Image <span class="xs muted">(optional, max 4MB)</span></label>
                <div class="dropzone" id="imageDropzone">
                    <input type="file" id="featuredImageInput" name="featured_image" accept="image/*" style="display:none;">
                    <div class="small fw-600">Drop image here or click to browse</div>
                    <div class="xs muted" id="dropzoneFilename">PNG, JPG, WebP, GIF &mdash; overrides gradient backdrop</div>
                </div>
                <?php if($isEdit && $content->image_url): ?>
                    <label style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:var(--text-secondary);cursor:pointer;margin-top:4px;">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Remove currently uploaded image</span>
                    </label>
                <?php endif; ?>
                <?php $__errorArgs = ['featured_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label class="form-label" for="sortOrder">Display Order</label>
                <input type="number" id="sortOrder" name="sort_order" min="0" value="<?php echo e(old('sort_order', $content->sort_order ?? 0)); ?>" class="form-control">
            </div>

            <label class="toggle-row">
                <div>
                    <div class="small fw-700">Highlight as Featured</div>
                    <div class="xs muted">Adds animated chromatic border ring</div>
                </div>
                <span class="toggle-switch">
                    <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured', $content->is_featured) ? 'checked' : ''); ?>>
                    <span class="toggle-slider"></span>
                </span>
            </label>

            <div style="display:flex;gap:10px;padding-top:6px;">
                <a href="<?php echo e($isEdit ? route('contents.show', $content) : route('contents.index')); ?>" class="btn btn-ghost" style="flex:1;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="flex:1.4;">
                    <?php echo e($isEdit ? 'Save Changes' : 'Create Record'); ?>

                </button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\drishti\resources\views\contents\_form.blade.php ENDPATH**/ ?>