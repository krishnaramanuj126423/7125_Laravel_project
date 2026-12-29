@extends('layouts.app')

@section('title', 'Website Content')
@section('breadcrumb', 'CMS / Website Content Records')

@section('content')
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Complete CRUD Directory</span>
        <h1 class="page-title">Website <span class="text-gradient">Content</span></h1>
        <p class="small subtle" style="margin:0;">Search, filter, preview, approve, publish, and manage every record stored in MySQL.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('contents.export', request()->query()) }}" class="btn btn-ghost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span>Export CSV</span>
        </a>
        <a href="{{ route('contents.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Create Record</span>
        </a>
    </div>
</div>

{{-- Status Filter Tabs --}}
<div class="filter-tabs reveal delay-1">
    @php
        $currentStatus = $filters['status'] ?? '';
        $baseQuery = array_filter(\Illuminate\Support\Arr::except($filters, ['status']));
    @endphp
    <a href="{{ route('contents.index', $baseQuery) }}" class="filter-tab {{ $currentStatus === '' ? 'active' : '' }}">
        <span>All</span>
        <span class="count">{{ $statusCounts['all'] }}</span>
    </a>
    @foreach(\App\Models\Content::STATUSES as $key => $meta)
        <a href="{{ route('contents.index', array_merge($baseQuery, ['status' => $key])) }}"
           class="filter-tab {{ $currentStatus === $key ? 'active' : '' }}">
            <span>{{ $meta['label'] }}</span>
            <span class="count">{{ $statusCounts[$key] ?? 0 }}</span>
        </a>
    @endforeach
</div>

{{-- Search & Multi-Facet Filter Bar --}}
<form method="GET" action="{{ route('contents.index') }}" class="glass-card card-pad-sm reveal delay-1">
    @if($currentStatus)
        <input type="hidden" name="status" value="{{ $currentStatus }}">
    @endif
    <input type="hidden" name="view" value="{{ $viewMode }}">

    <div style="display:grid;grid-template-columns:2fr 1.1fr 1fr 1fr auto auto;gap:10px;align-items:center;" class="filter-row">
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Search by title, slug, excerpt, or tags...">

        <select name="category_id" class="form-control">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (string)($filters['category_id'] ?? '') === (string)$category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="content_type" class="form-control">
            <option value="">All Types</option>
            @foreach(\App\Models\Content::TYPES as $typeKey => $typeLabel)
                <option value="{{ $typeKey }}" {{ ($filters['content_type'] ?? '') === $typeKey ? 'selected' : '' }}>
                    {{ $typeLabel }}
                </option>
            @endforeach
        </select>

        <select name="sort" class="form-control">
            <option value="latest" {{ ($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : '' }}>Recently Updated</option>
            <option value="views_desc" {{ ($filters['sort'] ?? '') === 'views_desc' ? 'selected' : '' }}>Most Viewed</option>
            <option value="title_asc" {{ ($filters['sort'] ?? '') === 'title_asc' ? 'selected' : '' }}>Title A–Z</option>
            <option value="order_asc" {{ ($filters['sort'] ?? '') === 'order_asc' ? 'selected' : '' }}>Sort Order</option>
            <option value="oldest" {{ ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">Apply</button>

        <div style="display:flex;gap:4px;">
            <a href="{{ route('contents.index', array_merge(request()->query(), ['view' => 'grid'])) }}"
               class="btn {{ $viewMode === 'grid' ? 'btn-primary' : 'btn-ghost' }} btn-icon" title="Grid View">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            </a>
            <a href="{{ route('contents.index', array_merge(request()->query(), ['view' => 'table'])) }}"
               class="btn {{ $viewMode === 'table' ? 'btn-primary' : 'btn-ghost' }} btn-icon" title="Table View">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            </a>
        </div>
    </div>
</form>

@push('scripts')
<style>
@media (max-width: 1120px) {
    .filter-row { grid-template-columns: 1fr 1fr !important; }
}
@media (max-width: 640px) {
    .filter-row { grid-template-columns: 1fr !important; }
}
</style>
@endpush

{{-- Content Results --}}
@if($contents->count())
    @if($viewMode === 'grid')
        <section class="content-grid reveal delay-2">
            @foreach($contents as $item)
                <article class="glass-card content-card {{ $item->is_featured ? 'featured-ring' : '' }}">
                    <a href="{{ route('contents.show', $item) }}" class="cover-banner grad-{{ $item->gradient_preset }}">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="cover-img">
                            <div class="cover-scrim"></div>
                        @endif
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <span class="badge badge-{{ $item->status_meta['tone'] }}" style="background:rgba(6,8,16,0.68);backdrop-filter:blur(8px);">
                                <span class="badge-dot"></span>{{ $item->status_meta['label'] }}
                            </span>
                            @if($item->is_featured)
                                <span class="badge badge-glass">&#9733; Featured</span>
                            @endif
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.74rem;opacity:0.92;">
                            <span>{{ $item->category?->name }}</span>
                            <span class="mono">{{ $item->type_label }}</span>
                        </div>
                    </a>

                    <div class="content-card-body">
                        <h3 class="content-card-title" style="margin:0;">
                            <a href="{{ route('contents.show', $item) }}">{{ $item->title }}</a>
                        </h3>
                        <p class="xs muted mono" style="margin:0;">/site/{{ $item->slug }}</p>
                        <p class="small subtle" style="margin:0;">
                            {{ \Illuminate\Support\Str::limit($item->excerpt ?: $item->subtitle ?: strip_tags($item->body), 104) }}
                        </p>
                    </div>

                    <div class="content-card-footer">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="xs muted mono">{{ number_format($item->views_count) }} views</span>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('contents.show', $item) }}" class="btn btn-ghost btn-sm">View</a>
                            <a href="{{ route('contents.edit', $item) }}" class="btn btn-ghost btn-sm">Edit</a>
                            <button type="button"
                                    class="btn btn-danger btn-icon"
                                    title="Delete record"
                                    data-confirm-delete
                                    data-action="{{ route('contents.destroy', $item) }}"
                                    data-label="“{{ $item->title }}”">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            </button>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @else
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
                        @foreach($contents as $item)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:12px;">
                                        <span class="grad-{{ $item->gradient_preset }}" style="width:42px;height:42px;border-radius:10px;flex-shrink:0;display:grid;place-items:center;color:#fff;font-weight:800;font-size:0.78rem;">
                                            {{ strtoupper(substr($item->title, 0, 2)) }}
                                        </span>
                                        <div style="min-width:0;">
                                            <a href="{{ route('contents.show', $item) }}" class="fw-700" style="display:block;">
                                                {{ $item->title }}
                                                @if($item->is_featured)
                                                    <span style="color:#fbbf24;" title="Featured">&#9733;</span>
                                                @endif
                                            </a>
                                            <span class="xs muted mono">/site/{{ $item->slug }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">{{ $item->category?->name }}</td>
                                <td class="small muted">{{ $item->type_label }}</td>
                                <td>
                                    <span class="badge badge-{{ $item->status_meta['tone'] }}">
                                        <span class="badge-dot"></span>{{ $item->status_meta['label'] }}
                                    </span>
                                </td>
                                <td class="mono small">{{ number_format($item->views_count) }}</td>
                                <td class="xs muted">{{ $item->updated_at->diffForHumans() }}</td>
                                <td style="text-align:right;">
                                    <div style="display:inline-flex;gap:6px;">
                                        <a href="{{ route('contents.show', $item) }}" class="btn btn-ghost btn-sm">View</a>
                                        <a href="{{ route('contents.edit', $item) }}" class="btn btn-ghost btn-sm">Edit</a>
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-confirm-delete
                                                data-action="{{ route('contents.destroy', $item) }}"
                                                data-label="“{{ $item->title }}”">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    {{ $contents->links() }}
@else
    <div class="glass-card card-pad-lg reveal delay-2" style="text-align:center;">
        <h3 style="margin:0 0 8px;">No Website Content records match these filters</h3>
        <p class="small muted" style="margin:0 0 20px;">Clear your active filters or create a brand new content item.</p>
        <div style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('contents.index') }}" class="btn btn-ghost">Reset Filters</a>
            <a href="{{ route('contents.create') }}" class="btn btn-primary">Create First Record</a>
        </div>
    </div>
@endif
@endsection
