<div class="grid-form">
    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:16px;">
        <h2 style="margin:0;font-size:1.1rem;font-weight:800;">Client &amp; Website Profile</h2>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Client Name *</label>
                <input type="text" name="client_name" value="{{ old('client_name', $client->client_name) }}" class="form-control" required placeholder="e.g. SkyLine Estates">
                @error('client_name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Website Title *</label>
                <input type="text" name="website_name" value="{{ old('website_name', $client->website_name) }}" class="form-control" required placeholder="e.g. SkyLine Estates — Official Site">
                @error('website_name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Domain Name</label>
                <input type="text" name="domain" value="{{ old('domain', $client->domain) }}" class="form-control mono" placeholder="skylineestates.com">
                @error('domain') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Slug <span class="xs muted">(auto if blank)</span></label>
                <input type="text" name="slug" value="{{ old('slug', $client->slug) }}" class="form-control mono" placeholder="skyline-estates">
                @error('slug') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Client Email</label>
                <input type="email" name="client_email" value="{{ old('client_email', $client->client_email) }}" class="form-control" placeholder="contact@client.com">
            </div>
            <div class="form-group">
                <label class="form-label">Industry *</label>
                <select name="industry" class="form-control" required>
                    @foreach(\App\Models\ClientWebsite::INDUSTRIES as $ind)
                        <option value="{{ $ind }}" {{ old('industry', $client->industry) === $ind ? 'selected' : '' }}>{{ $ind }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Project Notes &amp; Brand Brief</label>
            <textarea name="notes" class="form-control" style="min-height:140px;" placeholder="Target audience, pages required, tone, deliverables...">{{ old('notes', $client->notes) }}</textarea>
        </div>
    </div>

    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <h2 style="margin:0;font-size:1.06rem;font-weight:800;">Status &amp; Stack</h2>

        <div class="form-group">
            <label class="form-label">Project Status *</label>
            <select name="status" class="form-control" required>
                @foreach(\App\Models\ClientWebsite::STATUSES as $key => $meta)
                    <option value="{{ $key }}" {{ old('status', $client->status) === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Tech Stack</label>
            <input type="text" name="tech_stack" value="{{ old('tech_stack', $client->tech_stack) }}" class="form-control" placeholder="Laravel 10 + AI Website Maker">
        </div>

        <div class="form-group">
            <label class="form-label">Brand Tone</label>
            <input type="text" name="brand_tone" value="{{ old('brand_tone', $client->brand_tone) }}" class="form-control" placeholder="Executive & Modern">
        </div>

        <label class="toggle-row">
            <div>
                <div class="small fw-700">Pin to Featured Portfolio</div>
                <div class="xs muted">Highlights card at top of directory</div>
            </div>
            <span class="toggle-switch">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $client->is_featured) ? 'checked' : '' }}>
                <span class="toggle-slider"></span>
            </span>
        </label>

        <div style="display:flex;gap:10px;padding-top:8px;">
            <a href="{{ $client->exists ? route('clients.show', $client) : route('clients.index') }}" class="btn btn-ghost" style="flex:1;">Cancel</a>
            <button type="submit" class="btn btn-primary" style="flex:1.4;">{{ $client->exists ? 'Save Changes' : 'Add Client Site' }}</button>
        </div>
    </div>
</div>
