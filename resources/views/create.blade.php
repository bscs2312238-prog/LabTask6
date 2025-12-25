@extends('layouts.app')

@section('title', 'Add New Event')

@section('content')
    <div class="apextech-section">
        <h2 class="apextech-heading mb-4">
            <i class="bi bi-plus-circle-fill me-2 text-gradient"></i>Add New Event
        </h2>
        <form method="POST" action="{{ route('events.store') }}" class="needs-validation" novalidate>
            @csrf
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label for="name" class="form-label">
                        <i class="bi bi-tag-fill me-1"></i>Event Name
                    </label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter event name" required>
                    <div class="invalid-feedback">Please provide an event name.</div>
                </div>
                <div class="col-md-6 mb-4">
                    <label for="date" class="form-label">
                        <i class="bi bi-calendar3 me-1"></i>Date
                    </label>
                    <input type="date" class="form-control" id="date" name="date" required>
                    <div class="invalid-feedback">Please select a date.</div>
                </div>
            </div>
            <div class="mb-4">
                <label for="location" class="form-label">
                    <i class="bi bi-geo-alt-fill me-1"></i>Location
                </label>
                <input type="text" class="form-control" id="location" name="location" placeholder="Enter event location" required>
                <div class="invalid-feedback">Please provide a location.</div>
            </div>
            <div class="mb-4">
                <label for="description" class="form-label">
                    <i class="bi bi-file-text me-1"></i>Description
                </label>
                <textarea class="form-control" id="description" name="description" rows="5" placeholder="Enter event description" required></textarea>
                <div class="invalid-feedback">Please provide a description.</div>
            </div>
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle me-2"></i>Add Event
                </button>
                <a href="{{ route('events.index') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-left me-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function() {
    'use strict';
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
@endpush
