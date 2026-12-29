@extends('layouts.app')

@section('title', $content->title)
@section('breadcrumb', 'Website Content / Record #' . $content->id)

@section('content')
<div class="page-header reveal">
    <div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
            <span class="badge badge-{{ $content->status_meta['tone'] }}">
                <span class="badge-dot"></span>{{ $content->status_meta['label'] }}
            </span>
            <span class="badge badge-indigo">{{ $content->category?->name }}</span>
            <span class="badge badge-slate">{{ $content->type_label }}</span>
            @if($content->is_featured)
                <span class="badge badge-amber">&#9733; Featured</span>
            @endif
        </div>
        <h1 class="page-title" style="margin-top:0;">{{ $content->title }}</h1>
        <p class="small mono muted" style="margin:0;">/site/{{ $content->slug }} &bull; {{ $content->read_time_minutes }} min read &bull; {{ number_format($content->views_count) }} views</p>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @if($content->status === 'published')
            <a href="{{ route('public.show', $content->slug) }}" target="_blank" class="btn btn-emerald btn-sm">Open Live Page &nearr;</a>
        @endif
        <a href="{{ route('contents.edit', $content) }}" class="btn btn-primary btn-sm">Edit Record</a>
        <button type="button"
                class="btn btn-danger btn-sm"
                data-confirm-delete
                data-action="{{ route('contents.destroy', $content) }}"
                data-label="“{{ $content->title }}”">
            Delete
        </button>
    </div>
</div>

{{-- Visual Editorial Pipeline --}}
@php
    $steps = [
        'draft' => ['step' => '01', 'title' => 'Draft', 'sub' => 'Authoring & setup'],
        'in_review' => ['step' => '02', 'title' => 'In Review', 'sub' => 'Editorial check'],
        'approved' => ['step' => '03', 'title' => 'Approved', 'sub' => 'Ready for release'],
        'published' => ['step' => '04', 'title' => 'Published', 'sub' => 'Live on public site'],
    ];
    $order = array_keys($steps);
    $currentIndex = array_search($content->status, $order, true);
@endphp
<section class="glass-card card-pad reveal delay-1" style="display:flex;flex-direction:column;gap:16px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <div>
            <h2 style="margin:0;font-size:1.05rem;font-weight:800;">Editorial Workflow Pipeline</h2>
            <p class="xs muted" style="margin:2px 0 0;">Managed via <code class="mono">ContentWorkflowController</code></p>
        </div>
        @if($content->status === 'archived')
            <span class="badge badge-rose">Currently Archived</span>
        @endif
    </div>

    <div class="pipeline">
        @foreach($steps as $key => $info)
            @php
                $idx = array_search($key, $order, true);
                $stateClass = '';
                if ($currentIndex !== false) {
                    if ($idx < $currentIndex) $stateClass = 'done';
                    elseif ($idx === $currentIndex) $stateClass = 'current';
                }
            @endphp
            <div class="pipeline-step {{ $stateClass }}">
                <span class="xs mono muted fw-700">STEP {{ $info['step'] }}</span>
                <strong class="small">{{ $info['title'] }}</strong>
                <span class="xs muted">{{ $info['sub'] }}</span>
            </div>
        @endforeach
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;padding-top:6px;">
        @if($content->canTransitionTo('submit'))
            <form action="{{ route('contents.workflow.submit', $content) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-amber btn-sm">Submit for Review</button>
            </form>
        @endif
        @if($content->canTransitionTo('approve'))
            <form action="{{ route('contents.workflow.approve', $content) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-cyan btn-sm">Approve Content</button>
            </form>
        @endif
        @if($content->canTransitionTo('publish'))
            <form action="{{ route('contents.workflow.publish', $content) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-emerald btn-sm">Publish Live Now</button>
            </form>
        @endif
        @if($content->canTransitionTo('reject'))
            <form action="{{ route('contents.workflow.reject', $content) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">Send Back to Draft</button>
            </form>
        @endif
        @if($content->canTransitionTo('archive'))
            <form action="{{ route('contents.workflow.archive', $content) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Archive</button>
            </form>
        @endif
        @if($content->canTransitionTo('restore'))
            <form action="{{ route('contents.workflow.restore', $content) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">Restore to Draft</button>
            </form>
        @endif
    </div>
</section>

<section class="grid-form reveal delay-2">
    {{-- Main Content Preview --}}
    <article class="glass-card card-pad" style="display:flex;flex-direction:column;gap:22px;">
        <div class="cover-banner grad-{{ $content->gradient_preset }}" style="min-height:220px;padding:24px;">
            @if($content->image_url)
                <img src="{{ $content->image_url }}" alt="{{ $content->title }}" class="cover-img">
                <div class="cover-scrim"></div>
            @endif
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <span class="badge badge-glass">Cover Preset: {{ \App\Models\Content::GRADIENT_PRESETS[$content->gradient_preset]['label'] ?? $content->gradient_preset }}</span>
                <span class="badge badge-glass mono">#{{ $content->id }}</span>
            </div>
            <div>
                <h2 style="margin:0 0 6px;font-size:1.65rem;font-weight:800;line-height:1.2;">{{ $content->title }}</h2>
                @if($content->subtitle)
                    <p style="margin:0;opacity:0.9;font-size:0.96rem;">{{ $content->subtitle }}</p>
                @endif
            </div>
        </div>

        @if($content->excerpt)
            <div style="padding:16px 18px;border-radius:12px;background:rgba(var(--accent-rgb),0.08);border-left:3px solid var(--accent-2);font-size:0.96rem;">
                {{ $content->excerpt }}
            </div>
        @endif

        <div class="article-body">
            @foreach(preg_split('/\r?\n\r?\n/', trim($content->body)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        @if(count($content->tag_list))
            <div style="display:flex;gap:8px;flex-wrap:wrap;padding-top:12px;border-top:1px solid var(--border);">
                @foreach($content->tag_list as $tag)
                    <span class="tag-pill">#{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </article>

    {{-- Metadata & Audit History --}}
    <div style="display:flex;flex-direction:column;gap:20px;">
        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:12px;">
            <h3 style="margin:0;font-size:1rem;font-weight:800;">Record Metadata</h3>
            <div style="display:flex;flex-direction:column;gap:8px;font-size:0.84rem;">
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Author</span><strong>{{ $content->author?->name ?? '—' }}</strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Reviewer</span><strong>{{ $content->reviewer?->name ?? 'Unassigned' }}</strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Sort Order</span><strong class="mono">{{ $content->sort_order }}</strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Created</span><strong>{{ $content->created_at->format('M d, Y H:i') }}</strong></div>
                <div style="display:flex;justify-content:space-between;gap:8px;"><span class="muted">Published</span><strong>{{ $content->published_at?->format('M d, Y H:i') ?? 'Not yet live' }}</strong></div>
            </div>
        </div>

        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:10px;">
            <span class="xs muted fw-700" style="text-transform:uppercase;letter-spacing:.1em;">Search Engine Preview</span>
            <div style="padding:14px;border-radius:12px;background:var(--surface-input);border:1px solid var(--border);">
                <div class="xs mono" style="color:var(--accent-2);margin-bottom:4px;">{{ url('/site/' . $content->slug) }}</div>
                <div class="fw-700" style="font-size:0.96rem;margin-bottom:4px;">{{ $content->seo_title ?: $content->title }}</div>
                <div class="xs subtle">{{ \Illuminate\Support\Str::limit($content->seo_description ?: $content->excerpt ?: strip_tags($content->body), 155) }}</div>
            </div>
        </div>

        <div class="glass-card card-pad" style="display:flex;flex-direction:column;gap:14px;">
            <h3 style="margin:0;font-size:1rem;font-weight:800;">Workflow Audit Log</h3>
            <div class="timeline">
                @forelse($content->workflowLogs as $log)
                    <div class="timeline-item">
                        <span class="timeline-dot"></span>
                        <div style="flex:1;min-width:0;">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;flex-wrap:wrap;">
                                <span class="badge badge-{{ $log->action_meta['tone'] }}">{{ $log->action_meta['label'] }}</span>
                                <span class="xs muted">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="xs subtle" style="margin-top:4px;">{{ $log->note }}</div>
                            <div class="xs muted" style="margin-top:2px;">By {{ $log->user?->name ?? 'System' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="xs muted">No workflow events logged yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
