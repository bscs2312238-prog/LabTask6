@extends('layouts.app')

@section('title', 'Upcoming Events')

@section('content')
    <div class="apextech-hero d-flex flex-column flex-md-row align-items-center justify-content-between">
        <div class="mb-3 mb-md-0">
            <h1 class="mb-2">
                <i class="bi bi-calendar-event me-2"></i>
                ApexTech Events
            </h1>
            <p class="mb-0">Manage and discover upcoming events with ease.</p>
        </div>
        <a href="{{ route('events.create') }}" class="btn btn-light btn-lg">
            <i class="bi bi-plus-circle me-2"></i>Add Event
        </a>
    </div>

    <div class="apextech-section">
        <h2 class="apextech-heading mb-4">
            <i class="bi bi-list-ul me-2 text-gradient"></i>Upcoming Events
        </h2>
        @isset($events)
            @empty($events)
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>No events available at this time.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th><i class="bi bi-star-fill me-1"></i>Name</th>
                                <th><i class="bi bi-calendar-date me-1"></i>Date</th>
                                <th><i class="bi bi-geo-alt-fill me-1"></i>Location</th>
                                <th><i class="bi bi-info-circle-fill me-1"></i>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr>
                                    <td class="fw-semibold">{{ $event['name'] }}</td>
                                    <td>{{ \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}</td>
                                    <td>{{ $event['location'] }}</td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <a href="{{ route('events.details', $event['id']) }}" class="btn btn-outline-info btn-sm">
                                            <i class="bi bi-eye me-1"></i>View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endempty
        @endisset
    </div>
@endsection
