@extends('layouts.admin')

@section('title', 'View Blog Post')
@section('page_title', 'Blog Details')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">{{ $blog->title }}</p>
        <div class="btn-group">
            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
            <a href="{{ route('admin.blogs') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>
</div>

<div class="card admin-card">
    <div class="card-body">
    <div class="row">
        <div class="col-md-8">
            @if($blog->image_url)
            <div class="mb-4">
                <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="img-fluid rounded-3" style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
            @endif
            <h2 class="h4 mb-3">{{ $blog->title }}</h2>
            <div class="mb-3">
                <span class="badge badge-info">{{ $blog->category }}</span>
                @if($blog->is_published)
                    <span class="badge badge-success ms-2">Published</span>
                @else
                    <span class="badge badge-warning ms-2">Draft</span>
                @endif
            </div>
            <div class="mb-4">
                <p class="text-secondary small">
                    <i class="bi bi-person me-1"></i> {{ $blog->author ?? 'Unknown' }}
                    @if($blog->published_at)
                        <span class="ms-3"><i class="bi bi-calendar me-1"></i> {{ $blog->published_at->format('F d, Y') }}</span>
                    @endif
                </p>
            </div>
            <div class="mb-4 p-3 bg-light rounded-3">
                <strong class="text-secondary">Excerpt:</strong>
                <p class="mb-0">{{ $blog->excerpt }}</p>
            </div>
            <div class="blog-content" style="line-height: 1.8;">
                {!! nl2br($blog->content) !!}
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-outline card-secondary">
                <div class="card-body">
                <h5 class="fw-bold mb-3">Blog Details</h5>
                <div class="mb-3">
                    <label class="text-secondary small">Slug</label>
                    <div class="fw-medium">{{ $blog->slug }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small">Category</label>
                    <div class="fw-medium">{{ $blog->category }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small">Author</label>
                    <div class="fw-medium">{{ $blog->author ?? '-' }}</div>
                </div>
                <div class="mb-3 blog-status-cell">
                    <label class="text-secondary small">Status</label>
                    <div>
                        @if($blog->is_published)
                            <span class="badge badge-success admin-published-badge">Published</span>
                        @else
                            <span class="badge badge-warning admin-published-badge">Draft</span>
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small">Published Date</label>
                    <div class="fw-medium">{{ $blog->published_at ? $blog->published_at->format('F d, Y H:i') : '-' }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small">Sort Order</label>
                    <div class="fw-medium">{{ $blog->sort_order }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small">Created</label>
                    <div class="fw-medium">{{ $blog->created_at->format('F d, Y H:i') }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-secondary small">Updated</label>
                    <div class="fw-medium">{{ $blog->updated_at->format('F d, Y H:i') }}</div>
                </div>
                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="btn btn-outline-primary flex-grow-1">
                        <i class="bi bi-box-arrow-up-right me-2"></i>View Live
                    </a>
                    <button type="button" data-publish-url="{{ route('admin.blogs.toggle', $blog->id) }}" data-item-type="blog post" data-item-status data-is-published="{{ $blog->is_published ? '1' : '0' }}" class="btn btn-outline-{{ $blog->is_published ? 'warning' : 'success' }} admin-publish-toggle" aria-label="{{ $blog->is_published ? 'Unpublish' : 'Publish' }} blog post">
                        <i class="bi bi-{{ $blog->is_published ? 'eye-slash' : 'check-lg' }}"></i>
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
@endsection

@push('scripts')
@endpush
