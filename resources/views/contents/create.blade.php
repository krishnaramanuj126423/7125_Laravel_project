@extends('layouts.app')

@section('title', 'Create Content')
@section('breadcrumb', 'Website Content / Create Record')

@section('content')
<div class="page-header reveal">
    <div>
        <span class="eyebrow"><span class="eyebrow-dot"></span> New Record</span>
        <h1 class="page-title">Create <span class="text-gradient">Website Content</span></h1>
        <p class="small subtle" style="margin:0;">Validated by <code class="mono">StoreContentRequest</code> and logged automatically to <code class="mono">workflow_logs</code>.</p>
    </div>
    <a href="{{ route('contents.index') }}" class="btn btn-ghost btn-sm">&larr; Back to Directory</a>
</div>

<form action="{{ route('contents.store') }}" method="POST" enctype="multipart/form-data" class="reveal delay-1">
    @csrf
    @include('contents._form')
</form>
@endsection
