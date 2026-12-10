@extends('layouts.admin')

@section('title', 'Create Blog Post')

@section('page_title', 'Create Blog')
@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Create an article and choose its featured image.</p>
    <a href="{{ route('admin.blogs') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Back to Blogs</a>
</div>

<div class="card admin-card">
    <div class="card-body">
    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" data-loading-form>
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                        <label for="blogTitle">Title <span class="text-danger">*</span></label>
                        <input id="blogTitle" type="text" name="title" class="form-control @error('title') is-invalid @enderror" required maxlength="255" value="{{ old('title') }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                        <label for="blogCategory">Category <span class="text-danger">*</span></label>
                        <select id="blogCategory" name="category" class="form-control @error('category') is-invalid @enderror" required>
                        <option value="">Select category...</option>
                        <option value="Legal" {{ old('category') === 'Legal' ? 'selected' : '' }}>Legal</option>
                        <option value="Research" {{ old('category') === 'Research' ? 'selected' : '' }}>Research</option>
                        <option value="Compliance" {{ old('category') === 'Compliance' ? 'selected' : '' }}>Compliance</option>
                        <option value="Business" {{ old('category') === 'Business' ? 'selected' : '' }}>Business</option>
                        <option value="Travel" {{ old('category') === 'Travel' ? 'selected' : '' }}>Travel</option>
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                        <label for="blogExcerpt">Excerpt <span class="text-danger">*</span></label>
                        <textarea id="blogExcerpt" name="excerpt" class="form-control @error('excerpt') is-invalid @enderror" rows="3" maxlength="500" required>{{ old('excerpt') }}</textarea>
                        <small class="text-secondary">Brief summary (max 500 characters)</small>
                        @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                        <label for="blogContent">Content <span class="text-danger">*</span></label>
                        <textarea id="blogContent" name="content" class="form-control @error('content') is-invalid @enderror" rows="15" required>{{ old('content') }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                        <label for="blogImage">Featured image <span class="text-muted font-weight-normal">(optional)</span></label>
                        <div class="admin-image-upload">
                            <input id="blogImage" type="file" name="image" class="form-control-file @error('image') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" aria-describedby="blogImageHelp">
                            <small id="blogImageHelp" class="form-text text-muted">JPG, PNG or WebP. Maximum 5 MB.</small>
                            <div class="admin-image-preview mt-3 d-none" id="blogImagePreviewWrap">
                                <img id="blogImagePreview" src="" alt="Selected featured image preview" class="img-fluid rounded">
                            </div>
                        </div>
                        @error('image')<div class="text-danger small mt-2" role="alert">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                        <label for="blogAuthor">Author</label>
                        <input id="blogAuthor" type="text" name="author" class="form-control @error('author') is-invalid @enderror" value="{{ old('author') }}">
                        @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                        <label for="blogSortOrder">Sort order</label>
                        <input id="blogSortOrder" type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', 0) }}">
                        <small class="text-secondary">Lower numbers appear first</small>
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                        <label for="blogPublishedAt">Publish date</label>
                        <input id="blogPublishedAt" type="date" name="published_at" class="form-control @error('published_at') is-invalid @enderror" value="{{ old('published_at') }}">
                        <small class="text-secondary">Leave empty for current date</small>
                        @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" type="checkbox" name="is_published" value="1" id="is_published" {{ old('is_published') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_published">Publish immediately</label>
                    </div>
                </div>
                <div class="admin-record-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check mr-1"></i>Create Blog
                    </button>
                    <a href="{{ route('admin.blogs') }}" class="btn btn-default">Cancel</a>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('blogImage');
    const preview = document.getElementById('blogImagePreview');
    const wrapper = document.getElementById('blogImagePreviewWrap');
    let previewUrl;

    input.addEventListener('change', function () {
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        const file = this.files && this.files[0];
        if (!file) {
            wrapper.classList.add('d-none');
            preview.removeAttribute('src');
            return;
        }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
            this.value = '';
            wrapper.classList.add('d-none');
            preview.removeAttribute('src');
            window.AdminUI.showError('Choose a JPG, PNG or WebP image under 5 MB.');
            return;
        }
        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        wrapper.classList.remove('d-none');
    });
});
</script>
@endpush
