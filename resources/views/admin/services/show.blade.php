@extends('layouts.admin')

@section('title', 'Service Details | Kasimbagu Admin')
@section('page_title', 'Service Details')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Review this service and its website visibility.</p>
    <div>
        <a href="{{ route('admin.services') }}" class="btn btn-default mr-1"><i class="fas fa-arrow-left mr-1"></i> Back</a>
        <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-primary"><i class="fas fa-pencil-alt mr-1"></i> Edit Service</a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Service information</h3></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3 text-muted">Name</dt><dd class="col-sm-9">{{ $service->name }}</dd>
                    <dt class="col-sm-3 text-muted">Service code</dt><dd class="col-sm-9"><code>{{ $service->slug }}</code></dd>
                    <dt class="col-sm-3 text-muted">Category</dt><dd class="col-sm-9"><span class="badge badge-light admin-category-badge">{{ ucfirst($service->category) }}</span></dd>
                    <dt class="col-sm-3 text-muted">Summary</dt><dd class="col-sm-9">{{ $service->short_description }}</dd>
                    <dt class="col-sm-3 text-muted">Description</dt><dd class="col-sm-9" style="white-space:pre-wrap">{{ $service->full_description }}</dd>
                    @if($service->features && count($service->features))
                        <dt class="col-sm-3 text-muted">Features</dt>
                        <dd class="col-sm-9">
                            <ul class="pl-3 mb-0">@foreach($service->features as $feature)<li class="mb-1">{{ $feature }}</li>@endforeach</ul>
                        </dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card admin-card">
            <div class="card-header"><h3 class="card-title">Display settings</h3></div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small mb-1">Status</div>
                    @if($service->is_active)<span class="badge badge-success">Active</span>@else<span class="badge badge-secondary">Inactive</span>@endif
                    @if($service->is_featured)<span class="badge badge-warning ml-1">Featured</span>@endif
                </div>
                <div class="mb-3">
                    <div class="text-muted small mb-1">Icon</div>
                    <i class="bi {{ $service->icon }} mr-1" style="color:{{ $service->icon_color }}"></i>
                    <code>{{ $service->icon }}</code>
                </div>
                <div class="mb-3"><div class="text-muted small mb-1">Button text</div>{{ $service->cta_text }}</div>
                <div class="mb-3"><div class="text-muted small mb-1">Display order</div>{{ $service->sort_order }}</div>
                <div class="mb-0"><div class="text-muted small mb-1">Created</div>{{ optional($service->created_at)->format('M d, Y - g:i A') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
