@extends('layouts.student')

@section('title', 'Dashboard')

@push('styles')
<style>
    .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; max-width: 1100px; margin-bottom: 28px; }
    .stat { background: #fff; border-radius: 16px; padding: 22px 24px; box-shadow: 0 1px 3px rgba(15,23,42,.06); }
    .stat-label { color: #64748b; font-size: 13px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .stat-value { font-size: 36px; font-weight: 700; margin-top: 8px; }
    .stat-total .stat-value    { color: #3561e0; }
    .stat-pending .stat-value  { color: #b45309; }
    .stat-approved .stat-value { color: #15803d; }
    .stat-rejected .stat-value { color: #b91c1c; }

    .section-head { display: flex; justify-content: space-between; align-items: center; max-width: 1100px; margin-bottom: 14px; }
    .section-head h2 { font-size: 20px; }
    .link { color: #3561e0; font-weight: 600; text-decoration: none; }
    .table-card { background: #fff; border-radius: 18px; box-shadow: 0 1px 3px rgba(15,23,42,.06); max-width: 1100px; overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; text-align: left; padding: 14px 20px; }
    td { padding: 16px 20px; border-top: 1px solid #f1f5f9; font-size: 15px; }
    .badge { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700; }
    .badge-Pending  { background: #fef3c7; color: #92400e; }
    .badge-Approved { background: #dcfce7; color: #166534; }
    .badge-Rejected { background: #fee2e2; color: #991b1b; }
    .empty { padding: 40px; text-align: center; color: #64748b; }
    .btn-new { display: inline-block; margin-top: 14px; background: #3561e0; color: #fff; text-decoration: none; padding: 12px 20px; border-radius: 10px; font-weight: 700; }
</style>
@endpush

@section('content')
    <p class="eyebrow">Student Dashboard</p>
    <h1 class="page-title">Welcome, {{ auth()->user()->name }}</h1>
    <p class="page-sub">Here is a summary of your event registrations.</p>

    <div class="stats">
        <div class="stat stat-total">
            <div class="stat-label">Total</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
        </div>
        <div class="stat stat-pending">
            <div class="stat-label">Pending</div>
            <div class="stat-value">{{ $stats['pending'] }}</div>
        </div>
        <div class="stat stat-approved">
            <div class="stat-label">Approved</div>
            <div class="stat-value">{{ $stats['approved'] }}</div>
        </div>
        <div class="stat stat-rejected">
            <div class="stat-label">Rejected</div>
            <div class="stat-value">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <div class="section-head">
        <h2>Recent Registrations</h2>
        <a href="{{ route('student.registrations.index') }}" class="link">View all →</a>
    </div>

    <div class="table-card">
        @if ($recent->isEmpty())
            <div class="empty">
                You have not registered for any event yet.<br>
                <a href="{{ route('student.registrations.create') }}" class="btn-new">+ Register Event</a>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recent as $registration)
                        <tr>
                            <td><strong>{{ $registration->event_name }}</strong></td>
                            <td>{{ $registration->registration_date->format('d M Y') }}</td>
                            <td><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
