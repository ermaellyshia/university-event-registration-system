@extends('layouts.admin')

@section('title', 'Manage Registrations')

@push('styles')
<style>
    .tabs { display: flex; gap: 10px; margin-bottom: 20px; }
    .tab { padding: 10px 18px; border-radius: 999px; background: #fff; color: #334155; text-decoration: none; font-weight: 700; font-size: 14px; box-shadow: 0 1px 2px rgba(15,23,42,.06); }
    .tab.active { background: #3561e0; color: #fff; }
    .tab .count { display: inline-block; margin-left: 6px; padding: 1px 8px; border-radius: 999px; background: rgba(15,23,42,.08); font-size: 12px; }
    .tab.active .count { background: rgba(255,255,255,.25); }
</style>
@endpush

@section('content')
    <p class="eyebrow">Approval</p>
    <h1 class="page-title">Manage Registrations</h1>
    <p class="page-sub">Review Pending registrations and approve or reject them.</p>

    <div class="tabs">
        @foreach (['Pending', 'Approved', 'Rejected'] as $tab)
            <a href="{{ route('admin.registrations.index', ['status' => $tab]) }}"
               class="tab {{ $status === $tab ? 'active' : '' }}">
                {{ $tab }} <span class="count">{{ $counts[$tab] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="table-card">
        @if ($registrations->isEmpty())
            <p class="empty">No {{ strtolower($status) }} registrations.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <tr>
                            <td><strong>{{ $registration->event_name }}</strong></td>
                            <td>{{ $registration->participant_name }}<br><span class="muted">{{ $registration->participant_email }}</span></td>
                            <td>{{ $registration->student_id }}</td>
                            <td>{{ $registration->registration_date->format('d M Y') }}</td>
                            <td><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></td>
                            <td>
                                <a href="{{ route('admin.registrations.show', $registration) }}" class="btn {{ $registration->status === 'Pending' ? 'btn-primary' : 'btn-light' }}">
                                    {{ $registration->status === 'Pending' ? 'Review' : 'View' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

<div class="pager">{{ $registrations->links('pagination::bootstrap-4') }}</div>
@endsection
