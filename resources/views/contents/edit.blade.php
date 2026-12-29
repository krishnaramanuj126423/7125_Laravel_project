@extends('layouts.app')

@section('title', 'Edit: ' . $content->title)
@section('breadcrumb', 'Website Content / Edit Record')

@section('content')
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> Updating Record #{{ $content->id }}</span>
        <h1 class="page-title">Edit <span class="text-gradient">{{ \Illuminate\Support\Str::limit($content->title, 42) }}</span></h1>
        <p class="small subtle" style="margin:0;">Validated by <code class="mono">UpdateContentRequest</code> with unique slug enforcement.</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('contents.show', $content) }}" class="btn btn-ghost btn-sm">&larr; View Record</a>
    </div>
</div>

<form action="{{ route('contents.update', $content) }}" method="POST" enctype="multipart/form-data" class="reveal delay-1">
    @csrf
    @method('PUT')
    @include('contents._form')
</form>
@endsection
