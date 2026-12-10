@extends('layouts.admin')

@section('title', 'Edit Service | Kasimbagu Admin')
@section('page_title', 'Edit Service')

@section('breadcrumb_parent', 'Services')
@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Update the information and visibility for <strong>{{ $service->name }}</strong>.</p>
    <a href="{{ route('admin.services') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Back to Services</a>
</div>

@if($errors->any())
    <div class="alert alert-danger" role="alert" aria-live="assertive">
        <strong>Please correct the following:</strong>
        <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('admin.services.update', $service->id) }}" method="POST" data-loading-form>
    @csrf
    @method('PUT')
    <div class="card admin-card">
        <div class="card-header"><h3 class="card-title">Service information</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-8">
                    <div class="form-group">
                        <label for="serviceName">Service name <span class="text-danger">*</span></label>
                        <input id="serviceName" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service->name) }}" maxlength="255" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="serviceCategory">Category <span class="text-danger">*</span></label>
                        <select id="serviceCategory" name="category" class="form-control @error('category') is-invalid @enderror" required>
                            <option value="">Choose a category</option>
                            @foreach($categories as $value => $label)
                                <option value="{{ $value }}" {{ old('category', $service->category) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="serviceSummary">Short description <span class="text-danger">*</span></label>
                        <textarea id="serviceSummary" name="short_description" class="form-control @error('short_description') is-invalid @enderror" rows="3" maxlength="500" required>{{ old('short_description', $service->short_description) }}</textarea>
                        <small class="form-text text-muted">Up to 500 characters.</small>
                        @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="serviceDescription">Full description <span class="text-danger">*</span></label>
                        <textarea id="serviceDescription" name="full_description" class="form-control @error('full_description') is-invalid @enderror" rows="7" required>{{ old('full_description', $service->full_description) }}</textarea>
                        @error('full_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group mb-lg-0">
                        <label for="serviceFeatures">Features</label>
                        <textarea id="serviceFeatures" name="features" class="form-control @error('features') is-invalid @enderror" rows="5" placeholder="Enter one feature per line">{{ old('features', implode("\n", $service->features ?? [])) }}</textarea>
                        <small class="form-text text-muted">Optional. Enter one feature on each line.</small>
                        @error('features')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="serviceIcon">Bootstrap icon class <span class="text-danger">*</span></label>
                        <input id="serviceIcon" type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', $service->icon) }}" maxlength="50" required>
                        <small class="form-text text-muted">Bootstrap Icons class, for example <code>bi-briefcase</code>.</small>
                        @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="serviceIconColor">Icon color <span class="text-danger">*</span></label>
                        <input id="serviceIconColor" type="color" name="icon_color" class="form-control admin-color-input @error('icon_color') is-invalid @enderror" value="{{ old('icon_color', $service->icon_color) }}" required>
                        @error('icon_color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="serviceCta">Button text <span class="text-danger">*</span></label>
                        <input id="serviceCta" type="text" name="cta_text" class="form-control @error('cta_text') is-invalid @enderror" value="{{ old('cta_text', $service->cta_text) }}" maxlength="255" required>
                        @error('cta_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="serviceSort">Display order</label>
                        <input id="serviceSort" type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $service->sort_order) }}">
                        <small class="form-text text-muted">Lower numbers appear first.</small>
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="admin-option-list">
                        <div class="custom-control custom-checkbox">
                            <input id="serviceActive" type="checkbox" name="is_active" value="1" class="custom-control-input" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="serviceActive">Active on website</label>
                        </div>
                        <div class="custom-control custom-checkbox mt-2">
                            <input id="serviceFeatured" type="checkbox" name="is_featured" value="1" class="custom-control-input" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="serviceFeatured">Mark as featured</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('admin.services') }}" class="btn btn-default mr-2">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Changes</button>
        </div>
    </div>
</form>
@endsection
