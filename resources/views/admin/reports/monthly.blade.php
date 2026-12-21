@extends('layouts.admin')

@section('title', 'Monthly Report')

@push('styles')
<style>
    .toolbar { display: flex; gap: 12px; align-items: center; margin-bottom: 24px; max-width: 1200px; }
    .toolbar input[type="month"] { padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 10px; font: inherit; font-size: 14px; background: #fff; }
    .toolbar input[type="month"]:focus { outline: none; border-color: #3561e0; box-shadow: 0 0 0 3px rgba(53,97,224,.15); }
    .toolbar .spacer { flex: 1; }
    .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; max-width: 1200px; margin-bottom: 28px; }
    .stat { background: #fff; border-radius: 16px; padding: 20px 22px; box-shadow: 0 1px 3px rgba(15,23,42,.06); }
    .stat-label { color: #64748b; font-size: 13px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .stat-value { font-size: 32px; font-weight: 700; margin-top: 6px; }
    .stat-total .stat-value    { color: #3561e0; }
    .stat-pending .stat-value  { color: #b45309; }
    .stat-approved .stat-value { color: #15803d; }
    .stat-rejected .stat-value { color: #b91c1c; }
    .print-header { display: none; }

    /* ---------- Cetakan / PDF ---------- */
    @media print {
        .sidebar, .no-print { display: none !important; }
        .main { margin-left: 0 !important; padding: 0 !important; }
        body { background: #fff; }
        .print-header { display: block; margin-bottom: 12px; color: #64748b; font-size: 12px; }
        .stat, .table-card { box-shadow: none; border: 1px solid #e2e8f0; }
        .stats { gap: 10px; }
        th, td { padding: 8px 10px; font-size: 12px; }
        tr { page-break-inside: avoid; }
    }
</style>
@endpush

@section('content')
    <p class="eyebrow">Report</p>
    <h1 class="page-title">Monthly Registration Report</h1>
    <p class="page-sub">{{ $monthLabel }} &middot; based on Registration Date</p>
    <p class="print-header">UniEvent &middot; University Event Registration System &middot; Printed {{ now()->format('d M Y, h:i A') }}</p>

    <form action="{{ route('admin.reports.monthly') }}" method="GET" class="toolbar no-print">
        <label for="month" class="muted">Month</label>
        <input type="month" id="month" name="month" value="{{ $month }}">
        <button type="submit" class="btn btn-primary">View Report</button>
        <span class="spacer"></span>
        <button type="button" class="btn btn-light" onclick="window.print()">Print / Save as PDF</button>
    </form>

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

    <div class="table-card">
        @if ($registrations->isEmpty())
            <p class="empty">No registrations in {{ $monthLabel }}.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Registration Date</th>
                        <th>Event Name</th>
                        <th>Student</th>
                        <th>Status</th>
                        <th>Processed By</th>
                        <th>Processed At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <tr>
                            <td class="muted">{{ $loop->iteration }}</td>
                            <td>{{ $registration->registration_date->format('d M Y') }}</td>
                            <td><strong>{{ $registration->event_name }}</strong></td>
                            <td>{{ $registration->participant_name }}<br><span class="muted">{{ $registration->student_id }}</span></td>
                            <td><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></td>
                            <td>{{ $registration->processor?->name ?? '-' }}</td>
                            <td class="muted">{{ $registration->processed_at?->format('d M Y, h:i A') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
