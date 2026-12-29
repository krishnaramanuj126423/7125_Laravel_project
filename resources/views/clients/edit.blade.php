@extends('layouts.app')

@section('title', 'Edit: ' . $client->website_name)
@section('breadcrumb', 'Client Websites / Edit')

@section('content')
<div class="page-header reveal">
    <div>
        <span class="eyebrow">Editing Client #{{ $client->id }}</span>
        <h1 class="page-title">{{ $client->website_name }}</h1>
    </div>
    <a href="{{ route('clients.show', $client) }}" class="btn btn-ghost btn-sm">&larr; Back to Project</a>
</div>

<form action="{{ route('clients.update', $client) }}" method="POST" class="reveal delay-1">
    @csrf
    @method('PUT')
    @include('clients._form')
</form>
@endsection
