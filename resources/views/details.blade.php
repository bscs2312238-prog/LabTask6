@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
    <div class="apextech-section">
        <h2 class="apextech-heading mb-4">
            <i class="bi bi-info-circle-fill me-2 text-gradient"></i>Event Details
        </h2>
        @isset($event)
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="bi bi-calendar-event me-2"></i>{{ $event['name'] }}
                    </h4>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-calendar3-fill me-2 text-primary"></i>
                                <strong>Date:</strong>
                            </div>
                            <p class="ms-4 mb-0">{{ \Carbon\Carbon::parse($event['date'])->format('F d, Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt-fill me-2 text-primary"></i>
                                <strong>Location:</strong>
                            </div>
                            <p class="ms-4 mb-0">{{ $event['location'] }}</p>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-file-text-fill me-2 text-primary"></i>
                            <strong>Description:</strong>
                        </div>
                        <p class="ms-4 mb-0">{{ $event['description'] }}</p>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-info-circle-fill me-2 text-primary"></i>
                            <strong>Status:</strong>
                        </div>
                        <div class="ms-4">
                            @if($event['status'] === 'Upcoming')
                                <span class="status-upcoming">
                                    <i class="bi bi-clock-history"></i> Upcoming
                                </span>
                            @elseif($event['status'] === 'Ongoing')
                                <span class="status-ongoing">
                                    <i class="bi bi-lightning-charge-fill"></i> Ongoing
                                </span>
                            @else
                                <span class="status-completed">
                                    <i class="bi bi-check-circle-fill"></i> Completed
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <a href="{{ route('events.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Back to Events
                        </a>
                        <a href="{{ route('events.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Add New Event
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>Event not found.
            </div>
        @endisset
    </div>
@endsection
