@php
    $isEdit = isset($content) && $content->exists;
    $selectedPreset = old('gradient_preset', $content->gradient_preset ?? 'indigo-aurora');
@endphp

<div class="grid-form">
    {{-- Left Main Editor Column --}}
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
                       value="{{ old('title', $content->title) }}"
                       class="form-control"
                       required
                       placeholder="e.g. Launching Our Next-Gen Design System">
                @error('title') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="contentSlug">URL Slug <span class="xs muted">(auto-generated)</span></label>
                    <input type="text"
                           id="contentSlug"
                           name="slug"
                           data-locked="{{ $isEdit ? 'true' : 'false' }}"
                           value="{{ old('slug', $content->slug) }}"
                           class="form-control mono"
                           placeholder="next-gen-design-system">
                    @error('slug') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="contentTags">Tags <span class="xs muted">(comma separated)</span></label>
                    <input type="text"
                           id="contentTags"
                           name="tags"
                           value="{{ old('tags', $content->tags) }}"
                           class="form-control"
                           placeholder="cms, design, laravel">
                    @error('tags') <span class="form-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="contentSubtitle">Subtitle / Eyebrow Line</label>
                <input type="text"
                       id="contentSubtitle"
                       name="subtitle"
                       value="{{ old('subtitle', $content->subtitle) }}"
                       class="form-control"
                       placeholder="A crisp supporting line displayed beneath the hero title.">
                @error('subtitle') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="contentExcerpt">Excerpt / Card Summary</label>
                <textarea id="contentExcerpt"
                          name="excerpt"
                          class="form-control"
                          style="min-height:84px;"
                          placeholder="Short teaser shown on cards and listings...">{{ old('excerpt', $content->excerpt) }}</textarea>
                @error('excerpt') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="contentBody">Body Content * <span class="xs muted">Separate paragraphs with a blank line</span></label>
                <textarea id="contentBody"
                          name="body"
                          class="form-control"
                          style="min-height:240px;"
                          required
                          placeholder="Write your full Website Content copy here...">{{ old('body', $content->body) }}</textarea>
                @error('body') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- SEO Metadata --}}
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
                       value="{{ old('seo_title', $content->seo_title) }}"
                       class="form-control"
                       placeholder="Optional custom HTML title tag">
                @error('seo_title') <span class="form-error">{{ $message }}</span> @enderror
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
                          placeholder="Compelling 1–2 sentence search engine description...">{{ old('seo_description', $content->seo_description) }}</textarea>
                @error('seo_description') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- Right Sidebar: Live Preview, Grading & Publishing Controls --}}
    <div style="display:flex;flex-direction:column;gap:20px;position:sticky;top:88px;">
        {{-- Live Card Preview --}}
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:12px;">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span class="xs muted fw-700" style="text-transform:uppercase;letter-spacing:.12em;">Live Card Preview</span>
                <span class="badge badge-cyan">Real-time</span>
            </div>

            <div id="livePreviewBanner" class="cover-banner grad-{{ $selectedPreset }}" style="min-height:142px;">
                <img id="livePreviewImg"
                     src="{{ $isEdit && $content->image_url ? $content->image_url : '' }}"
                     alt="Preview"
                     class="cover-img"
                     style="{{ $isEdit && $content->image_url ? '' : 'display:none;' }}">
                <div class="cover-scrim" style="{{ $isEdit && $content->image_url ? '' : 'opacity:0.35;' }}"></div>
                <span class="badge badge-glass" style="align-self:flex-start;">Preview Cover</span>
                <span class="xs mono" id="livePreviewSlug" style="opacity:0.9;">/site/{{ old('slug', $content->slug ?: 'your-slug') }}</span>
            </div>

            <div>
                <div class="fw-700" id="livePreviewTitle" style="font-size:1.02rem;line-height:1.3;">
                    {{ old('title', $content->title ?: 'Your Content Headline') }}
                </div>
                <p class="xs subtle" id="livePreviewExcerpt" style="margin:6px 0 0;">
                    {{ old('excerpt', $content->excerpt ?: $content->subtitle ?: 'Your concise summary appears here with balanced glassmorphic contrast.') }}
                </p>
            </div>
        </div>

        {{-- Publishing Controls --}}
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
            <h2 style="margin:0;font-size:1.06rem;font-weight:800;">Publishing &amp; Classification</h2>

            <div class="form-group">
                <label class="form-label" for="categoryId">Category *</label>
                <select id="categoryId" name="category_id" class="form-control" required>
                    <option value="">Select category...</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('category_id', $content->category_id) === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            @if(isset($clientWebsites) && $clientWebsites->count())
                <div class="form-group">
                    <label class="form-label" for="clientWebsiteId">Client Website <span class="xs muted">(optional)</span></label>
                    <select id="clientWebsiteId" name="client_website_id" class="form-control">
                        <option value="">Shared / Portfolio Showcase</option>
                        @foreach($clientWebsites as $site)
                            <option value="{{ $site->id }}" {{ (string) old('client_website_id', $content->client_website_id) === (string) $site->id ? 'selected' : '' }}>
                                {{ $site->client_name }} — {{ $site->domain ?: $site->slug }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="contentType">Content Type *</label>
                    <select id="contentType" name="content_type" class="form-control" required>
                        @foreach(\App\Models\Content::TYPES as $key => $label)
                            <option value="{{ $key }}" {{ old('content_type', $content->content_type) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="contentStatus">Status *</label>
                    <select id="contentStatus" name="status" class="form-control" required>
                        @foreach(\App\Models\Content::STATUSES as $key => $meta)
                            <option value="{{ $key }}" {{ old('status', $content->status) === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Color-Grading Cover Preset</label>
                <div class="preset-grid">
                    @foreach(\App\Models\Content::GRADIENT_PRESETS as $key => $preset)
                        <label class="preset-option">
                            <input type="radio" name="gradient_preset" value="{{ $key }}" {{ $selectedPreset === $key ? 'checked' : '' }}>
                            <span class="preset-tile">
                                <span class="preset-swatch grad-{{ $key }}"></span>
                                <span class="xs fw-600" style="text-align:center;">{{ explode(' ', $preset['label'])[0] }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Featured Image <span class="xs muted">(optional, max 4MB)</span></label>
                <div class="dropzone" id="imageDropzone">
                    <input type="file" id="featuredImageInput" name="featured_image" accept="image/*" style="display:none;">
                    <div class="small fw-600">Drop image here or click to browse</div>
                    <div class="xs muted" id="dropzoneFilename">PNG, JPG, WebP, GIF &mdash; overrides gradient backdrop</div>
                </div>
                @if($isEdit && $content->image_url)
                    <label style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:var(--text-secondary);cursor:pointer;margin-top:4px;">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Remove currently uploaded image</span>
                    </label>
                @endif
                @error('featured_image') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="sortOrder">Display Order</label>
                <input type="number" id="sortOrder" name="sort_order" min="0" value="{{ old('sort_order', $content->sort_order ?? 0) }}" class="form-control">
            </div>

            <label class="toggle-row">
                <div>
                    <div class="small fw-700">Highlight as Featured</div>
                    <div class="xs muted">Adds animated chromatic border ring</div>
                </div>
                <span class="toggle-switch">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $content->is_featured) ? 'checked' : '' }}>
                    <span class="toggle-slider"></span>
                </span>
            </label>

            <div style="display:flex;gap:10px;padding-top:6px;">
                <a href="{{ $isEdit ? route('contents.show', $content) : route('contents.index') }}" class="btn btn-ghost" style="flex:1;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="flex:1.4;">
                    {{ $isEdit ? 'Save Changes' : 'Create Record' }}
                </button>
            </div>
        </div>
    </div>
</div>
