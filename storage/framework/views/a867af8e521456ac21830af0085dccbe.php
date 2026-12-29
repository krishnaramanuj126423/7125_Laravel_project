<div class="grid-form">
    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:16px;">
        <h2 style="margin:0;font-size:1.1rem;font-weight:800;">Client &amp; Website Profile</h2>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Client Name *</label>
                <input type="text" name="client_name" value="<?php echo e(old('client_name', $client->client_name)); ?>" class="form-control" required placeholder="e.g. SkyLine Estates">
                <?php $__errorArgs = ['client_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group">
                <label class="form-label">Website Title *</label>
                <input type="text" name="website_name" value="<?php echo e(old('website_name', $client->website_name)); ?>" class="form-control" required placeholder="e.g. SkyLine Estates — Official Site">
                <?php $__errorArgs = ['website_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Domain Name</label>
                <input type="text" name="domain" value="<?php echo e(old('domain', $client->domain)); ?>" class="form-control mono" placeholder="skylineestates.com">
                <?php $__errorArgs = ['domain'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="form-group">
                <label class="form-label">Slug <span class="xs muted">(auto if blank)</span></label>
                <input type="text" name="slug" value="<?php echo e(old('slug', $client->slug)); ?>" class="form-control mono" placeholder="skyline-estates">
                <?php $__errorArgs = ['slug'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="form-error"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Client Email</label>
                <input type="email" name="client_email" value="<?php echo e(old('client_email', $client->client_email)); ?>" class="form-control" placeholder="contact@client.com">
            </div>
            <div class="form-group">
                <label class="form-label">Industry *</label>
                <select name="industry" class="form-control" required>
                    <?php $__currentLoopData = \App\Models\ClientWebsite::INDUSTRIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ind): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($ind); ?>" <?php echo e(old('industry', $client->industry) === $ind ? 'selected' : ''); ?>><?php echo e($ind); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Project Notes &amp; Brand Brief</label>
            <textarea name="notes" class="form-control" style="min-height:140px;" placeholder="Target audience, pages required, tone, deliverables..."><?php echo e(old('notes', $client->notes)); ?></textarea>
        </div>
    </div>

    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <h2 style="margin:0;font-size:1.06rem;font-weight:800;">Status &amp; Stack</h2>

        <div class="form-group">
            <label class="form-label">Project Status *</label>
            <select name="status" class="form-control" required>
                <?php $__currentLoopData = \App\Models\ClientWebsite::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($key); ?>" <?php echo e(old('status', $client->status) === $key ? 'selected' : ''); ?>><?php echo e($meta['label']); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Tech Stack</label>
            <input type="text" name="tech_stack" value="<?php echo e(old('tech_stack', $client->tech_stack)); ?>" class="form-control" placeholder="Laravel 10 + AI Website Maker">
        </div>

        <div class="form-group">
            <label class="form-label">Brand Tone</label>
            <input type="text" name="brand_tone" value="<?php echo e(old('brand_tone', $client->brand_tone)); ?>" class="form-control" placeholder="Executive & Modern">
        </div>

        <label class="toggle-row">
            <div>
                <div class="small fw-700">Pin to Featured Portfolio</div>
                <div class="xs muted">Highlights card at top of directory</div>
            </div>
            <span class="toggle-switch">
                <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured', $client->is_featured) ? 'checked' : ''); ?>>
                <span class="toggle-slider"></span>
            </span>
        </label>

        <div style="display:flex;gap:10px;padding-top:8px;">
            <a href="<?php echo e($client->exists ? route('clients.show', $client) : route('clients.index')); ?>" class="btn btn-ghost" style="flex:1;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="flex:1.4;"><?php echo e($client->exists ? 'Save Changes' : 'Add Client Site'); ?></button>
        </div>
    </div>
</div>
<?php /**PATH E:\laragon\www\drishti\resources\views\clients\_form.blade.php ENDPATH**/ ?>