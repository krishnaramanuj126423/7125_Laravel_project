@extends('layouts.app')

@section('title', 'Add Client Website')
@section('breadcrumb', 'Client Websites / Add New')

@section('content')
<div class="page-header reveal">
    <div>
        <span class="eyebrow">New Client Project</span>
        <h1 class="page-title">Add <span class="text-gradient">Client Website</span></h1>
        <p class="small subtle" style="margin:0;">Register a client website so you can build it with the AI Agent and manage all linked pages.</p>
    </div>
    <a href="{{ route('clients.index') }}" class="btn btn-ghost btn-sm">&larr; Back to Clients</a>
</div>

<form action="{{ route('clients.store') }}" method="POST" class="reveal delay-1">
    @csrf
    @include('clients._form')
</form>
@endsection
