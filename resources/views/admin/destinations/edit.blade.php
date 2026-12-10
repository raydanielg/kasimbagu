@extends('layouts.admin')

@section('title', 'Edit Destination | Kasimbagu Admin')
@section('page_title', 'Edit Destination')

@section('content')
<div class="admin-page-heading">
    <p class="text-muted mb-0">Update travel destination information.</p>
    <a href="{{ route('admin.destinations') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Back to Destinations</a>
</div>

<div class="card admin-card">
    <div class="card-body">
        <form action="{{ route('admin.destinations.update', $destination->id) }}" method="POST" data-loading-form>
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="destinationName">Destination Name <span class="text-danger">*</span></label>
                            <input id="destinationName" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $destination->name) }}" placeholder="e.g. Dubai" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="destinationCountry">Country <span class="text-danger">*</span></label>
                            <input id="destinationCountry" type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', $destination->country) }}" placeholder="e.g. United Arab Emirates" required>
                            @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="destinationRegion">Region <span class="text-danger">*</span></label>
                        <select id="destinationRegion" name="region" class="form-control @error('region') is-invalid @enderror" required>
                            <option value="">Select Region</option>
                            @foreach($regions as $region)
                                <option value="{{ $region }}" {{ old('region', $destination->region) === $region ? 'selected' : '' }}>{{ $region }}</option>
                            @endforeach
                        </select>
                        @error('region')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="destinationDescription">Description <span class="text-danger">*</span></label>
                        <textarea id="destinationDescription" name="description" class="form-control @error('description') is-invalid @enderror" rows="5" required>{{ old('description', $destination->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="destinationVisaType">Visa Type</label>
                            <input id="destinationVisaType" type="text" name="visa_type" class="form-control @error('visa_type') is-invalid @enderror" value="{{ old('visa_type', $destination->visa_type) }}" placeholder="e.g. E-Visa / Visa Required">
                            @error('visa_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="destinationFlightDuration">Flight Duration</label>
                            <input id="destinationFlightDuration" type="text" name="flight_duration" class="form-control @error('flight_duration') is-invalid @enderror" value="{{ old('flight_duration', $destination->flight_duration) }}" placeholder="e.g. 5 hours">
                            @error('flight_duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="destinationBestSeason">Best Season to Visit</label>
                        <input id="destinationBestSeason" type="text" name="best_season" class="form-control @error('best_season') is-invalid @enderror" value="{{ old('best_season', $destination->best_season) }}" placeholder="e.g. November to March">
                        @error('best_season')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="mb-4">
                        <label for="destinationImageUrl">Destination Image URL</label>
                        <input id="destinationImageUrl" type="url" name="image_url" class="form-control @error('image_url') is-invalid @enderror" value="{{ old('image_url', $destination->image_url) }}" placeholder="https://images.unsplash.com/...">
                        <small class="text-muted">Direct link to an Unsplash or similar image file</small>
                        @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="visa_required" id="visa_required" value="1" {{ old('visa_required', $destination->visa_required) ? 'checked' : '' }}>
                            <label class="form-check-label" for="visa_required">Visa Required</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_popular" id="is_popular" value="1" {{ old('is_popular', $destination->is_popular) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_popular">Popular Destination</label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $destination->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active & Visible</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="destinationSortOrder">Sort order</label>
                        <input id="destinationSortOrder" type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $destination->sort_order) }}" required>
                        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex flex-wrap mt-4">
                        <button type="submit" class="btn btn-primary flex-grow-1">Update Destination</button>
                        <a href="{{ route('admin.destinations') }}" class="btn btn-light">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
