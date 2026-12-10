@extends('layouts.admin')

@section('title', 'Edit Event')

@section('page_title', 'Edit Event')
@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Update {{ $event->title }}.</p>
    <a href="{{ route('admin.events') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Back to Events</a>
</div>

<div class="card admin-card">
    <div class="card-body">
    <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" data-loading-form>
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="eventTitle">Title <span class="text-danger">*</span></label>
                    <input id="eventTitle" type="text" name="title" class="form-control @error('title') is-invalid @enderror" required maxlength="255" value="{{ old('title', $event->title) }}">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="eventDescription">Description <span class="text-danger">*</span></label>
                    <textarea id="eventDescription" name="description" class="form-control @error('description') is-invalid @enderror" rows="5" required>{{ old('description', $event->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="eventLocation">Location <span class="text-danger">*</span></label>
                    <input id="eventLocation" type="text" name="location" class="form-control @error('location') is-invalid @enderror" required maxlength="255" value="{{ old('location', $event->location) }}">
                    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="eventMapLink">Google Maps Link</label>
                    <input id="eventMapLink" type="url" name="google_maps_link" class="form-control @error('google_maps_link') is-invalid @enderror" value="{{ old('google_maps_link', $event->google_maps_link) }}" placeholder="https://maps.google.com/...">
                    <small class="text-secondary">Optional: Google Maps URL for the location</small>
                    @error('google_maps_link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="eventDate">Event Date <span class="text-danger">*</span></label>
                    <input id="eventDate" type="date" name="event_date" class="form-control @error('event_date') is-invalid @enderror" required value="{{ old('event_date', $event->event_date ? $event->event_date->format('Y-m-d') : '') }}">
                    @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="eventTime">Event Time</label>
                    <input id="eventTime" type="text" name="event_time" class="form-control @error('event_time') is-invalid @enderror" value="{{ old('event_time', $event->event_time) }}" placeholder="e.g., 2:00 PM">
                    @error('event_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="eventImage">Event Image</label>
                    <input type="file" name="image" id="eventImage" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    <small class="text-secondary">Optional: Upload new image to replace current (JPG, PNG, GIF, WebP max 2MB)</small>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div id="imagePreview" class="mt-3 {{ $event->image ? '' : 'd-none' }}">
                        <img src="{{ $event->image_url }}" alt="Event image" class="img-fluid rounded border" style="max-height: 200px; object-fit: cover;">
                    </div>
                </div>
                <div class="form-group">
                    <label for="eventSortOrder">Sort order</label>
                    <input id="eventSortOrder" type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $event->sort_order) }}">
                    <small class="text-secondary">Lower numbers appear first</small>
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input class="custom-control-input" type="checkbox" name="is_published" value="1" id="is_published" {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="is_published">Published</label>
                    </div>
                </div>
                <div class="admin-record-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>Update Event
                    </button>
                    <a href="{{ route('admin.events') }}" class="btn btn-default">Cancel</a>
                </div>
            </div>
        </div>
    </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('eventImage')?.addEventListener('change', function(e) {
    const preview = document.getElementById('imagePreview');
    const img = preview?.querySelector('img');
    if (e.target.files && e.target.files[0] && img) {
        img.src = URL.createObjectURL(e.target.files[0]);
        preview.classList.remove('d-none');
    }
});
</script>
@endpush
