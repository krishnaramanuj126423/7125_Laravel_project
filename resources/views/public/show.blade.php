@extends('layouts.public')

@section('title', ($content->seo_title ?: $content->title) . ' — Drishti')
@section('meta_description', $content->seo_description ?: $content->excerpt)

@section('content')
<div class="public-wrap" style="max-width:980px;">
    <a href="{{ route('showcase') }}" class="btn btn-ghost btn-sm" style="align-self:flex-start;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        <span>Back to Website Content</span>
    </a>

    <article class="glass-card card-pad-lg reveal" style="display:flex;flex-direction:column;gap:26px;">
        <div class="cover-banner grad-{{ $content->gradient_preset }}" style="min-height:260px;padding:28px;">
            @if($content->image_url)
                <img src="{{ $content->image_url }}" alt="{{ $content->title }}" class="cover-img">
                <div class="cover-scrim"></div>
            @endif
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                <span class="badge badge-glass">{{ $content->category?->name ?? 'General' }}</span>
                <div style="display:flex;gap:8px;">
                    <span class="badge badge-glass">{{ $content->type_label }}</span>
                    @if($content->is_featured)
                        <span class="badge badge-glass">&#9733; Featured</span>
                    @endif
                </div>
            </div>
            <div>
                <h1 style="margin:0 0 8px;font-size:clamp(1.6rem,3.4vw,2.6rem);font-weight:800;line-height:1.15;letter-spacing:-0.03em;">
                    {{ $content->title }}
                </h1>
                @if($content->subtitle)
                    <p style="margin:0;font-size:1.06rem;opacity:0.92;max-width:65ch;">{{ $content->subtitle }}</p>
                @endif
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;padding-bottom:18px;border-bottom:1px solid var(--border);">
            <div style="display:flex;align-items:center;gap:12px;">
                <div class="avatar grad-{{ $content->author?->avatar_gradient ?? 'indigo-aurora' }}">
                    {{ $content->author?->initials ?? 'K' }}
                </div>
                <div>
                    <div class="small fw-700">{{ $content->author?->name ?? 'Editor' }}</div>
                    <div class="xs muted">
                        {{ $content->author?->job_title ?? 'Editorial Team' }}
                        &bull; Published {{ $content->published_at?->format('F d, Y') ?? $content->created_at->format('F d, Y') }}
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:14px;align-items:center;" class="xs muted mono">
                <span>{{ $content->read_time_minutes }} min read</span>
                <span>&bull;</span>
                <span>{{ number_format($content->views_count) }} views</span>
                @auth
                    <a href="{{ route('contents.edit', $content) }}" class="btn btn-ghost btn-sm">Edit Record</a>
                @endauth
            </div>
        </div>

        @if($content->excerpt)
            <div style="padding:18px 22px;border-radius:14px;background:rgba(var(--accent-rgb),0.08);border-left:3px solid var(--accent-2);font-size:1.04rem;font-weight:500;color:var(--text-primary);">
                {{ $content->excerpt }}
            </div>
        @endif

        <div class="article-body">
            @foreach(preg_split('/\r?\n\r?\n/', trim($content->body)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        @if(count($content->tag_list))
            <div style="display:flex;gap:8px;flex-wrap:wrap;padding-top:16px;border-top:1px solid var(--border);">
                @foreach($content->tag_list as $tag)
                    <span class="tag-pill">#{{ $tag }}</span>
                @endforeach
            </div>
        @endif
    </article>

    @if($related->count())
        <section class="reveal delay-1" style="display:flex;flex-direction:column;gap:18px;">
            <h2 style="margin:0;font-size:1.35rem;font-weight:800;">Continue Exploring</h2>
            <div class="content-grid">
                @foreach($related as $item)
                    <article class="glass-card content-card">
                        <a href="{{ route('public.show', $item->slug) }}" class="cover-banner grad-{{ $item->gradient_preset }}" style="min-height:130px;">
                            <span class="badge badge-glass" style="align-self:flex-start;">{{ $item->category?->name }}</span>
                            <span class="xs mono" style="opacity:0.9;">{{ $item->read_time_minutes }} min read</span>
                        </a>
                        <div class="content-card-body">
                            <h3 class="content-card-title" style="margin:0;font-size:0.98rem;">
                                <a href="{{ route('public.show', $item->slug) }}">{{ $item->title }}</a>
                            </h3>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
