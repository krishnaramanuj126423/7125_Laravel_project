@extends('layouts.app')

@section('title', $client->website_name)
@section('breadcrumb', 'Client Websites / ' . $client->client_name)

@section('content')
<div class="page-header reveal">
    <div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
            <span class="badge badge-{{ $client->status_meta['tone'] }}"><span class="badge-dot"></span>{{ $client->status_meta['label'] }}</span>
            <span class="badge badge-indigo">{{ $client->industry }}</span>
            @if($client->has_ai_site)
                <span class="badge badge-emerald">AI Website Attached</span>
            @endif
        </div>
        <h1 class="page-title" style="margin-top:0;">{{ $client->website_name }}</h1>
        <p class="small mono muted" style="margin:0;">{{ $client->domain ?: 'No custom domain yet' }} &bull; {{ $client->tech_stack }} &bull; {{ $client->client_email ?: 'No client email' }}</p>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('ai-studio.index', ['client_id' => $client->id]) }}" class="btn btn-cyan btn-sm">Open in AI Website Maker</a>
        @if($client->has_ai_site)
            <a href="{{ route('clients.preview', $client) }}" target="_blank" class="btn btn-emerald btn-sm">Fullscreen Preview &nearr;</a>
            <a href="{{ route('clients.download', $client) }}" class="btn btn-ghost btn-sm">Download ZIP</a>
        @endif
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary btn-sm">Edit Details</a>
        <button type="button"
                class="btn btn-danger btn-sm"
                data-confirm-delete
                data-action="{{ route('clients.destroy', $client) }}"
                data-label="client site “{{ $client->website_name }}”">
            Delete
        </button>
    </div>
</div>

@if($client->has_ai_site)
    <section class="glass-card reveal delay-1">
        <div class="preview-toolbar">
            <div>
                <strong class="small">Live AI-Generated Website Preview</strong>
                <div class="xs muted">{{ \Illuminate\Support\Str::limit($client->last_ai_prompt, 110) }}</div>
            </div>
            <div style="display:flex;gap:8px;align-items:center;">
                <div class="segmented">
                    <button type="button" class="seg-btn active" data-viewport="desktop">Desktop</button>
                    <button type="button" class="seg-btn" data-viewport="tablet">Tablet</button>
                    <button type="button" class="seg-btn" data-viewport="mobile">Mobile</button>
                </div>
            </div>
        </div>
        <div class="iframe-stage" id="aiIframeStage">
            <iframe id="aiPreviewIframe" class="preview-iframe" sandbox="allow-same-origin allow-scripts" src="{{ route('clients.preview', $client) }}" title="{{ $client->website_name }}"></iframe>
        </div>
    </section>
@else
    <section class="glass-card card-pad-lg reveal delay-1" style="text-align:center;">
        <h3 style="margin:0 0 8px;">No AI website generated for {{ $client->client_name }} yet</h3>
        <p class="small muted" style="margin:0 0 18px;">Launch the Master AI Website Builder Agent with this client pre-selected to generate their complete responsive website from a prompt.</p>
        <a href="{{ route('ai-studio.index', ['client_id' => $client->id]) }}" class="btn btn-primary">Generate Website with AI Agent</a>
    </section>
@endif

<section class="grid-2 reveal delay-2">
    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h2 style="margin:0;font-size:1.1rem;font-weight:800;">Linked CMS Content Records</h2>
            <a href="{{ route('contents.create') }}" class="btn btn-ghost btn-sm">+ Add Page</a>
        </div>
        @forelse($client->contents as $item)
            <a href="{{ route('contents.show', $item) }}" style="display:flex;justify-content:space-between;align-items:center;padding:11px 13px;border-radius:11px;border:1px solid var(--border);background:var(--surface-input);">
                <div>
                    <div class="small fw-700">{{ $item->title }}</div>
                    <div class="xs muted">{{ $item->category?->name }} &bull; {{ $item->type_label }}</div>
                </div>
                <span class="badge badge-{{ $item->status_meta['tone'] }}">{{ $item->status_meta['label'] }}</span>
            </a>
        @empty
            <p class="small muted" style="margin:0;">No CMS records linked yet. Assign this client when creating/editing Website Content.</p>
        @endforelse
    </div>

    <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
        <h2 style="margin:0;font-size:1.1rem;font-weight:800;">AI Generation History</h2>
        @forelse($client->aiGenerations as $gen)
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:11px 13px;border-radius:11px;border:1px solid var(--border);background:var(--surface-input);">
                <div style="min-width:0;flex:1;">
                    <div class="small fw-700">{{ \Illuminate\Support\Str::limit($gen->prompt, 62) }}</div>
                    <div class="xs muted">{{ ucfirst($gen->layout_style) }} &bull; {{ $gen->created_at->diffForHumans() }}</div>
                </div>
                <a href="{{ route('ai-studio.index', ['generation_id' => $gen->id, 'client_id' => $client->id]) }}" class="btn btn-ghost btn-sm">Open</a>
            </div>
        @empty
            <p class="small muted" style="margin:0;">No AI prompts saved for this client yet.</p>
        @endforelse
    </div>
</section>
@endsection
