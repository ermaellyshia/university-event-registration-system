@extends('layouts.admin')

@section('title', 'Registration History')

@push('styles')
<style>
    .filters { display: flex; gap: 12px; align-items: center; margin-bottom: 20px; max-width: 1200px; }
    .filters input, .filters select { padding: 11px 14px; border: 1px solid #e2e8f0; border-radius: 10px; font: inherit; font-size: 14px; background: #fff; }
    .filters input { flex: 1; }
    .filters input:focus, .filters select:focus { outline: none; border-color: #3561e0; box-shadow: 0 0 0 3px rgba(53,97,224,.15); }
    .remarks { max-width: 220px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
</style>
@endpush

@section('content')
    <p class="eyebrow">FR6</p>
    <h1 class="page-title">Registration History</h1>
    <p class="page-sub">All registrations that have been approved or rejected, newest decision first.</p>

    <form action="{{ route('admin.history') }}" method="GET" class="filters">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search by event name, Student ID or participant name">
        <select name="status">
            <option value="">All decisions</option>
            <option value="Approved" @selected($status === 'Approved')>Approved</option>
            <option value="Rejected" @selected($status === 'Rejected')>Rejected</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('admin.history') }}" class="btn btn-light">Reset</a>
    </form>

    <div class="table-card">
        @if ($registrations->isEmpty())
            <p class="empty">No processed registrations found.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Student</th>
                        <th>Registration Date</th>
                        <th>Decision</th>
                        <th>Remarks</th>
                        <th>Processed By</th>
                        <th>Processed At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <tr>
                            <td>
                                <a href="{{ route('admin.registrations.show', $registration) }}" style="color:#0f172a;font-weight:700;text-decoration:none">
                                    {{ $registration->event_name }}
                                </a>
                            </td>
                            <td>{{ $registration->participant_name }}<br><span class="muted">{{ $registration->student_id }}</span></td>
                            <td>{{ $registration->registration_date->format('d M Y') }}</td>
                            <td><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></td>
                            <td class="remarks muted" title="{{ $registration->admin_remarks }}">{{ $registration->admin_remarks ?: '-' }}</td>
                            <td>{{ $registration->processor?->name ?? '-' }}</td>
                            <td class="muted">{{ $registration->processed_at?->format('d M Y, h:i A') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

<div class="pager">{{ $registrations->links('pagination::bootstrap-4') }}</div>
@endsection
