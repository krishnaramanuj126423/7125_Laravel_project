<?php $__env->startSection('title', 'AI Website Maker'); ?>
<?php $__env->startSection('breadcrumb', 'Drishti / AI Website Maker'); ?>

<?php $__env->startSection('content'); ?>
<div class="maker-stage reveal">
    <div class="maker-center">
        <h1 class="maker-heading">Ready when you are.</h1>

        <form id="aiGenerateForm" action="<?php echo e(route('ai-studio.generate')); ?>" method="POST" class="maker-form">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="ai_engine" value="dual_merge">
            <input type="hidden" name="create_client_if_missing" value="1">

            <div class="maker-pill">
                <button type="button" class="maker-plus-btn" id="makerOptionsToggle" title="Website options">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </button>

                <input type="text"
                       id="aiPrompt"
                       name="prompt"
                       value="<?php echo e(old('prompt', request()->filled('generation_id') ? ($activeGeneration?->prompt ?? '') : '')); ?>"
                       class="maker-input"
                       placeholder="Describe the website you want to build..."
                       required
                       autocomplete="off"
                       autofocus>

                <button type="button" class="maker-icon-btn" id="makerIdeaBtn" title="Suggest a unique prompt">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
                </button>

                <button type="submit" class="maker-submit-btn" id="makerSubmitBtn" title="Generate Website">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                </button>
            </div>
            <div id="makerLoadingNote" class="xs muted" style="display:none;text-align:center;margin-top:4px;">Building your unique website, please wait...</div>

            
            <div class="maker-options-drawer" id="makerOptionsDrawer">
                <div class="form-grid" style="grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;">
                    <div class="form-group">
                        <label class="form-label" for="aiBrand">Website Name <span class="xs muted">(optional)</span></label>
                        <input type="text" id="aiBrand" name="brand_name" value="<?php echo e(old('brand_name', $selectedClient?->client_name)); ?>" class="form-control" placeholder="Auto-detected from prompt">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="aiStyle">Theme Style</label>
                        <select id="aiStyle" name="layout_style" class="form-control">
                            <option value="executive">Executive Dark</option>
                            <option value="editorial">Editorial Luxury</option>
                            <option value="minimal">Minimal Light</option>
                            <option value="corporate">Corporate Clean</option>
                            <option value="bold">Bold Showcase</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="aiClient">Update Existing Site</label>
                        <select id="aiClient" name="client_website_id" class="form-control">
                            <option value="">Create new website</option>
                            <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($client->id); ?>" <?php echo e(($selectedClient?->id ?? old('client_website_id')) == $client->id ? 'selected' : ''); ?>>
                                    <?php echo e($client->website_name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </div>
        </form>

        <div class="maker-options-drawer" id="makerApiDrawer" style="margin-top:8px;">
            <form action="<?php echo e(route('ai-studio.api-keys')); ?>" method="POST" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:10px;align-items:end;">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label class="form-label" for="anthropicKey">Claude API Key <span class="xs muted">(<?php echo e($providerStatus['claude_connected'] ? 'Connected' : 'Not set'); ?>)</span></label>
                    <input type="password" id="anthropicKey" name="anthropic_api_key" class="form-control" placeholder="sk-ant-...">
                </div>
                <div class="form-group">
                    <label class="form-label" for="openaiKey">OpenAI API Key <span class="xs muted">(<?php echo e($providerStatus['openai_connected'] ? 'Connected' : 'Not set'); ?>)</span></label>
                    <input type="password" id="openaiKey" name="openai_api_key" class="form-control" placeholder="sk-...">
                </div>
                <button type="submit" class="btn btn-primary btn-sm" style="height:40px;">Save Keys</button>
            </form>
        </div>
    </div>

    <?php if(request()->filled('generation_id') && $activeGeneration): ?>
        <section class="glass-card reveal" style="width:100%;max-width:1120px;margin:28px auto 0;">
            <div class="preview-toolbar">
                <div>
                    <strong class="small"><?php echo e($activeGeneration->brand_name); ?></strong>
                    <div class="xs muted"><?php echo e($activeGeneration->industry); ?> &bull; <?php echo e(ucfirst($activeGeneration->layout_style)); ?></div>
                </div>
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <div class="segmented">
                        <button type="button" class="seg-btn active" data-viewport="desktop">Desktop</button>
                        <button type="button" class="seg-btn" data-viewport="tablet">Tablet</button>
                        <button type="button" class="seg-btn" data-viewport="mobile">Mobile</button>
                    </div>
                    <a href="<?php echo e(route('ai-studio.preview', $activeGeneration)); ?>" target="_blank" class="btn btn-emerald btn-sm">Preview &nearr;</a>
                    <a href="<?php echo e(route('ai-studio.download', $activeGeneration)); ?>" class="btn btn-primary btn-sm">Download ZIP</a>
                </div>
            </div>
            <div class="iframe-stage" id="aiIframeStage">
                <iframe id="aiPreviewIframe" class="preview-iframe" sandbox="allow-same-origin allow-scripts" src="<?php echo e(route('ai-studio.preview', $activeGeneration)); ?>" title="<?php echo e($activeGeneration->brand_name); ?>"></iframe>
            </div>
        </section>
    <?php endif; ?>

    <?php if($history->count()): ?>
        <div class="maker-history">
            <span class="xs muted" style="margin-right:4px;">Recent:</span>
            <?php $__currentLoopData = $history->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('ai-studio.index', ['generation_id' => $item->id])); ?>" class="maker-history-chip <?php echo e(($activeGeneration?->id === $item->id && request()->filled('generation_id')) ? 'active' : ''); ?>">
                    <?php echo e($item->brand_name); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('makerOptionsToggle');
    const drawer = document.getElementById('makerOptionsDrawer');
    const apiDrawer = document.getElementById('makerApiDrawer');
    if (toggleBtn && drawer) {
        toggleBtn.addEventListener('click', () => {
            drawer.classList.toggle('is-open');
            if (apiDrawer) apiDrawer.classList.toggle('is-open');
            toggleBtn.classList.toggle('is-active');
        });
    }

    const ideaBtn = document.getElementById('makerIdeaBtn');
    const promptInput = document.getElementById('aiPrompt');
    const ideas = [
        'Build a modern architecture portfolio website for Veridian Studio with project showcase, stats, FAQ, and contact form.',
        'Create a sleek SaaS analytics landing page for PulseFlow with pricing tiers, features, testimonials, and demo form.',
        'Design a refined cafe & roastery website for Ember & Bean with signature menu, story, reviews, and reservation form.',
        'Make a clean healthcare clinic website for Aurelia Care with specialist services, team, patient stories, and booking form.'
    ];
    let idx = 0;
    if (ideaBtn && promptInput) {
        ideaBtn.addEventListener('click', () => {
            promptInput.value = ideas[idx % ideas.length];
            idx++;
            promptInput.focus();
        });
    }
    const form = document.getElementById('aiGenerateForm');
    const submitBtn = document.getElementById('makerSubmitBtn');
    const loadingNote = document.getElementById('makerLoadingNote');
    if (form && submitBtn) {
        form.addEventListener('submit', () => {
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.65';
            if (loadingNote) loadingNote.style.display = 'block';
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\drishti\resources\views\ai-studio\index.blade.php ENDPATH**/ ?>