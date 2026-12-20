@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; max-width: 1200px; margin-bottom: 28px; }
    .stat { background: #fff; border-radius: 16px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,.06); text-decoration: none; color: inherit; }
    .stat-label { color: #64748b; font-size: 13px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .stat-value { font-size: 36px; font-weight: 700; margin-top: 8px; }
    .stat-total .stat-value    { color: #3561e0; }
    .stat-pending .stat-value  { color: #b45309; }
    .stat-approved .stat-value { color: #15803d; }
    .stat-rejected .stat-value { color: #b91c1c; }
    .panels { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; max-width: 1200px; }
    .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .panel-head h2 { font-size: 20px; }
    .link { color: #3561e0; font-weight: 600; text-decoration: none; font-size: 14px; }
</style>
@endpush

@section('content')
    <p class="eyebrow">Administrator Dashboard</p>
    <h1 class="page-title">Welcome, {{ auth()->user()->name }}</h1>
    <p class="page-sub">Overview of all event registrations.</p>

    <div class="stats">
        <a href="{{ route('admin.registrations.index') }}" class="stat stat-total">
            <div class="stat-label">Total</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'Pending']) }}" class="stat stat-pending">
            <div class="stat-label">Pending</div>
            <div class="stat-value">{{ $stats['pending'] }}</div>
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'Approved']) }}" class="stat stat-approved">
            <div class="stat-label">Approved</div>
            <div class="stat-value">{{ $stats['approved'] }}</div>
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'Rejected']) }}" class="stat stat-rejected">
            <div class="stat-label">Rejected</div>
            <div class="stat-value">{{ $stats['rejected'] }}</div>
        </a>
    </div>

    <div class="panels">
        <div>
            <div class="panel-head">
                <h2>Awaiting Decision</h2>
                <a href="{{ route('admin.registrations.index') }}" class="link">View all →</a>
            </div>
            <div class="table-card">
                @if ($pending->isEmpty())
                    <p class="empty">No pending registrations.</p>
                @else
                    <table>
                        <thead><tr><th>Event</th><th>Student</th><th></th></tr></thead>
                        <tbody>
                            @foreach ($pending as $registration)
                                <tr>
                                    <td><strong>{{ $registration->event_name }}</strong></td>
                                    <td>{{ $registration->participant_name }}<br><span class="muted">{{ $registration->student_id }}</span></td>
                                    <td><a href="{{ route('admin.registrations.show', $registration) }}" class="btn btn-light">Review</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <div>
            <div class="panel-head">
                <h2>Recent Decisions</h2>
                <a href="{{ route('admin.history') }}" class="link">View history →</a>
            </div>
            <div class="table-card">
                @if ($recentDecisions->isEmpty())
                    <p class="empty">No decisions yet.</p>
                @else
                    <table>
                        <thead><tr><th>Event</th><th>Status</th><th>Processed</th></tr></thead>
                        <tbody>
                            @foreach ($recentDecisions as $registration)
                                <tr>
                                    <td><strong>{{ $registration->event_name }}</strong><br><span class="muted">{{ $registration->participant_name }}</span></td>
                                    <td><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></td>
                                    <td class="muted">{{ $registration->processed_at?->format('d M Y, h:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
@endsection
