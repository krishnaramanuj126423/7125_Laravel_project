@extends('layouts.public')

@section('title', 'Drishti — Website Content Showcase')

@section('content')
<div class="public-wrap">
    {{-- Cinematic Hero Stage --}}
    <section class="glass-card featured-ring hero-stage reveal">
        <div>
            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                Live Laravel 10 CMS &bull; Color-Graded Edition
            </span>
            <h1 class="hero-title">
                @if($heroContent)
                    {{ $heroContent->title }}
                @else
                    Craft &amp; Publish <span class="text-gradient">Website Content</span> Without Friction
                @endif
            </h1>
            <p class="subtle" style="font-size:1.06rem;max-width:58ch;margin:0 0 26px;">
                {{ $heroContent?->excerpt ?? 'A modern Laravel MVC platform featuring Blade templates, MySQL connectivity, complete CRUD operations, approval workflows, and live LUT color grading.' }}
            </p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                @if($heroContent)
                    <a href="{{ route('public.show', $heroContent->slug) }}" class="btn btn-primary">
                        <span>Explore Featured Story</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                @endif
                @auth
                    <a href="{{ route('ai-studio.index') }}" class="btn btn-ghost">Launch AI Builder Studio</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Admin Workspace Sign In</a>
                @endauth
            </div>

            <div style="display:flex;gap:28px;flex-wrap:wrap;margin-top:32px;padding-top:22px;border-top:1px solid var(--border);">
                <div>
                    <div class="fw-800" style="font-size:1.55rem;" data-countup="{{ $stats['published'] }}">0</div>
                    <div class="xs muted fw-600" style="text-transform:uppercase;letter-spacing:.08em;">Published Records</div>
                </div>
                <div>
                    <div class="fw-800" style="font-size:1.55rem;" data-countup="{{ $stats['categories'] }}">0</div>
                    <div class="xs muted fw-600" style="text-transform:uppercase;letter-spacing:.08em;">Content Channels</div>
                </div>
                <div>
                    <div class="fw-800 text-gradient" style="font-size:1.55rem;" data-countup="{{ $stats['views'] }}">0</div>
                    <div class="xs muted fw-600" style="text-transform:uppercase;letter-spacing:.08em;">Total Reads</div>
                </div>
            </div>
        </div>

        <div class="cover-banner grad-{{ $heroContent->gradient_preset ?? 'indigo-aurora' }}" style="min-height:310px;padding:24px;">
            @if($heroContent?->image_url)
                <img src="{{ $heroContent->image_url }}" alt="{{ $heroContent->title }}" class="cover-img">
                <div class="cover-scrim"></div>
            @endif
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                <span class="badge badge-glass">Featured Hero</span>
                <span class="badge badge-glass mono">{{ $heroContent?->read_time_minutes ?? 3 }} min read</span>
            </div>
            <div>
                <div class="xs" style="opacity:0.86;font-weight:700;text-transform:uppercase;letter-spacing:.12em;margin-bottom:6px;">
                    {{ $heroContent?->category?->name ?? 'Landing & Hero' }}
                </div>
                <div style="font-size:1.35rem;font-weight:800;line-height:1.25;margin-bottom:10px;">
                    {{ $heroContent?->subtitle ?? 'Manage every client website, craft layouts with our AI Website Agent, and publish live content.' }}
                </div>
                <div style="display:flex;align-items:center;gap:10px;font-size:0.8rem;opacity:0.9;">
                    <span>By {{ $heroContent?->author?->name ?? 'Krishna Ramanuj' }}</span>
                    <span>&bull;</span>
                    <span>{{ $heroContent?->published_at?->format('M d, Y') ?? now()->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter & Search Bar --}}
    <section class="reveal delay-1" style="display:flex;flex-direction:column;gap:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;font-size:1.55rem;font-weight:800;letter-spacing:-0.025em;">Published Website Content</h2>
                <p class="small muted" style="margin:2px 0 0;">Live records served dynamically from MySQL via Eloquent ORM and Blade views.</p>
            </div>

            <form action="{{ route('home') }}" method="GET" style="display:flex;gap:8px;min-width:280px;max-width:420px;width:100%;">
                @if($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search published pages &amp; articles...">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>
        </div>

        <div class="filter-tabs">
            <a href="{{ route('home', $search ? ['q' => $search] : []) }}" class="filter-tab {{ !$activeCategory ? 'active' : '' }}">
                All Channels
            </a>
            @foreach($categories as $category)
                <a href="{{ route('home', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                   class="filter-tab {{ $activeCategory === $category->slug ? 'active' : '' }}">
                    <span>{{ $category->name }}</span>
                    <span class="count">{{ $category->published_count }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Published Content Cards Grid --}}
    @if($contents->count())
        <section class="content-grid reveal delay-2">
            @foreach($contents as $item)
                <article class="glass-card content-card {{ $item->is_featured ? 'featured-ring' : '' }}">
                    <a href="{{ route('public.show', $item->slug) }}" class="cover-banner grad-{{ $item->gradient_preset }}">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="cover-img">
                            <div class="cover-scrim"></div>
                        @endif
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <span class="badge badge-glass">{{ $item->category?->name ?? 'General' }}</span>
                            @if($item->is_featured)
                                <span class="badge badge-glass">&#9733; Featured</span>
                            @endif
                        </div>
                        <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;opacity:0.9;">
                            <span>{{ $item->type_label }}</span>
                            <span class="mono">{{ $item->read_time_minutes }} min</span>
                        </div>
                    </a>

                    <div class="content-card-body">
                        <h3 class="content-card-title" style="margin:0;">
                            <a href="{{ route('public.show', $item->slug) }}">{{ $item->title }}</a>
                        </h3>
                        <p class="small subtle" style="margin:0;">
                            {{ \Illuminate\Support\Str::limit($item->excerpt ?: $item->subtitle ?: strip_tags($item->body), 118) }}
                        </p>
                    </div>

                    <div class="content-card-footer">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="avatar avatar-sm grad-{{ $item->author?->avatar_gradient ?? 'indigo-aurora' }}">
                                {{ $item->author?->initials ?? 'K' }}
                            </div>
                            <span class="xs subtle fw-600">{{ $item->author?->name ?? 'Editor' }}</span>
                        </div>
                        <span class="xs muted mono">{{ number_format($item->views_count) }} views</span>
                    </div>
                </article>
            @endforeach
        </section>

        {{ $contents->links() }}
    @else
        <div class="glass-card card-pad-lg" style="text-align:center;">
            <h3 style="margin:0 0 8px;">No matching published content found</h3>
            <p class="small muted" style="margin:0 0 18px;">Try another search keyword or clear the selected category filter.</p>
            <a href="{{ route('home') }}" class="btn btn-ghost">Reset Filters</a>
        </div>
    @endif

    {{-- Recent Studio Results Showcase --}}
    <section class="reveal" style="margin-top:48px;">
        <div style="text-align:center;max-width:620px;margin:0 auto 28px;">
            <span class="eyebrow" style="justify-content:center;">
                <span class="eyebrow-dot"></span>
                Proven Craft
            </span>
            <h2 style="margin:8px 0 10px;font-size:2rem;font-weight:800;letter-spacing:-0.025em;">Our Recent Studio Results</h2>
            <p class="small muted" style="margin:0;">See the difference high-craft web engineering and AI-assisted design make for modern brands.</p>
        </div>

        <div class="content-grid">
            <article class="glass-card" style="padding:18px;border-top:3px solid var(--accent-1);">
                <img src="{{ asset('images/showcase-1.jpg') }}" alt="AI Studio Dark UI" class="showcase-thumb">
                <div class="xs fw-700" style="color:var(--accent-1);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;">AI Website Maker</div>
                <h3 style="margin:0 0 8px;font-size:1.1rem;font-weight:700;">Interactive Studio Dashboard</h3>
                <p class="small muted" style="margin:0;">Custom dark-mode interface with real-time waveform telemetry and golden amber accents.</p>
            </article>

            <article class="glass-card" style="padding:18px;border-top:3px solid var(--accent-2);">
                <img src="{{ asset('images/showcase-2.jpg') }}" alt="Editorial Layout Preview" class="showcase-thumb">
                <div class="xs fw-700" style="color:var(--accent-2);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;">Editorial &amp; Brand</div>
                <h3 style="margin:0 0 8px;font-size:1.1rem;font-weight:700;">Warm Minimalist Web Grid</h3>
                <p class="small muted" style="margin:0;">Responsive multi-device editorial layout crafted in warm cream and deep espresso tones.</p>
            </article>

            <article class="glass-card" style="padding:18px;border-top:3px solid var(--accent-4);">
                <img src="{{ asset('images/showcase-3.jpg') }}" alt="Agency Workspace" class="showcase-thumb">
                <div class="xs fw-700" style="color:var(--accent-4);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;">Full-Stack Delivery</div>
                <h3 style="margin:0 0 8px;font-size:1.1rem;font-weight:700;">Client Portal &amp; CMS</h3>
                <p class="small muted" style="margin:0;">End-to-end Laravel 10 content management with instant HTML export and live preview.</p>
            </article>
        </div>
    </section>

    {{-- Full-Bleed Feature Photo Section --}}
    <section class="section-feature-photo reveal" style="margin-top:48px;">
        <div style="position:relative;z-index:1;max-width:780px;">
            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                Why Trust Us
            </span>
            <h2 style="margin:10px 0 0;font-size:clamp(1.6rem,3vw,2.35rem);font-weight:800;line-height:1.2;letter-spacing:-0.02em;">
                "We build reliable digital experiences for businesses, protecting brands and elevating spaces year-round."
            </h2>
        </div>

        <div class="feature-photo-grid">
            <div class="feature-glass-card">
                <h3 style="margin:0 0 8px;font-size:1.05rem;font-weight:700;">Fast Turnaround</h3>
                <p class="small muted" style="margin:0;">Rapid prototyping and AI-accelerated website generation so your team launches on schedule.</p>
            </div>
            <div class="feature-glass-card">
                <h3 style="margin:0 0 8px;font-size:1.05rem;font-weight:700;">Clean &amp; Scalable Code</h3>
                <p class="small muted" style="margin:0;">Built on Laravel MVC with modular Blade components, clean CSS tokens, and zero bloat.</p>
            </div>
            <div class="feature-glass-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:16px;">
                <div>
                    <h3 style="margin:0 0 8px;font-size:1.05rem;font-weight:700;">Experienced Studio</h3>
                    <p class="small muted" style="margin:0;">Crafted with attention to typography, contrast, and responsive polish across every screen.</p>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    @auth
                        <a href="{{ route('ai-studio.index') }}" class="amber-pill">Launch AI Maker</a>
                        <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm">Open Studio</a>
                    @else
                        <a href="{{ route('login') }}" class="amber-pill">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Warm Cream Testimonials Section --}}
    <section class="section-cream reveal" style="margin-top:48px;">
        <div style="text-align:center;max-width:600px;margin:0 auto 28px;">
            <div class="xs fw-700" style="text-transform:uppercase;letter-spacing:.1em;color:#8c6220;margin-bottom:8px;">Testimonials</div>
            <h2 style="margin:0 0 16px;font-size:2rem;font-weight:800;letter-spacing:-0.025em;color:#1c1411;">What Our Clients Say About Drishti</h2>
            <span class="amber-pill">4.9 &#9733; Studio Rating &mdash; 500+ Builds</span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">
            <div class="cream-card">
                <p class="small" style="margin:0 0 14px;line-height:1.6;">"Impressed by the level of craft from the initial concept to final launch. The warm palette and layout feel genuinely bespoke."</p>
                <div class="xs fw-700" style="color:#5c524c;">&mdash; Aarav M., Product Lead</div>
            </div>
            <div class="cream-card">
                <p class="small" style="margin:0 0 14px;line-height:1.6;">"We needed a fast, clean client portal and AI website generator. Everything worked out of the box with zero friction."</p>
                <div class="xs fw-700" style="color:#5c524c;">&mdash; Priya S., Agency Director</div>
            </div>
            <div class="cream-card">
                <p class="small" style="margin:0 0 14px;line-height:1.6;">"This platform exceeded our expectations. Exporting clean HTML and managing client sites from one studio saves hours."</p>
                <div class="xs fw-700" style="color:#5c524c;">&mdash; Rohan K., Founder</div>
            </div>
            <div class="cream-card">
                <p class="small" style="margin:0 0 14px;line-height:1.6;">"Fantastic experience! The typography, dark espresso surfaces, and golden accents give our brand an instant upgrade."</p>
                <div class="xs fw-700" style="color:#5c524c;">&mdash; Neha D., Creative Studio</div>
            </div>
        </div>
    </section>
</div>
@endsection
