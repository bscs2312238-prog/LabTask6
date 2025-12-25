@extends('layouts.app')

@section('title', 'Event Submission')

@section('content')
    <div class="apextech-section">
        <h2 class="apextech-heading mb-4">
            <i class="bi bi-check-circle-fill me-2 text-gradient"></i>Event Submission
        </h2>
        @isset($error)
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}
            </div>
            <a href="{{ route('events.create') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Form
            </a>
        @endisset
        @isset($event)
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>Event added successfully!
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Event Information
                    </h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-tag-fill me-2 text-primary"></i>
                            <strong class="me-2">Name:</strong>
                            <span>{{ $event['name'] }}</span>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar3-fill me-2 text-primary"></i>
                            <strong class="me-2">Date:</strong>
                            <span>{{ \Carbon\Carbon::parse($event['date'])->format('F d, Y') }}</span>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-geo-alt-fill me-2 text-primary"></i>
                            <strong class="me-2">Location:</strong>
                            <span>{{ $event['location'] }}</span>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-file-text-fill me-2 text-primary mt-1"></i>
                            <div>
                                <strong class="me-2">Description:</strong>
                                <span>{{ $event['description'] }}</span>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle-fill me-2 text-primary"></i>
                            <strong class="me-2">Status:</strong>
                            <span class="status-upcoming">
                                <i class="bi bi-clock-history"></i> Upcoming
                            </span>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="d-flex gap-3 mt-4">
                <a href="{{ route('events.index') }}" class="btn btn-primary">
                    <i class="bi bi-list-ul me-2"></i>Back to Events
                </a>
                <a href="{{ route('events.create') }}" class="btn btn-outline-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add Another Event
                </a>
            </div>
        @endisset
    </div>
@endsection
