@extends('layouts.student')

@section('title', 'My Registrations')

@push('styles')
<style>
    .top { display: flex; justify-content: space-between; align-items: flex-end; max-width: 1100px; }
    .btn-new { background: #3561e0; color: #fff; text-decoration: none; padding: 13px 20px; border-radius: 10px; font-weight: 700; font-size: 15px; box-shadow: 0 6px 16px rgba(53,97,224,.3); margin-bottom: 28px; }
    .btn-new:hover { background: #2b51c4; }
    .table-card { background: #fff; border-radius: 18px; box-shadow: 0 1px 3px rgba(15,23,42,.06); max-width: 1100px; overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; text-align: left; padding: 16px 20px; }
    td { padding: 18px 20px; border-top: 1px solid #f1f5f9; font-size: 15px; vertical-align: middle; }
    .event { font-weight: 700; }
    .info { color: #64748b; max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .badge { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700; }
    .badge-Pending  { background: #fef3c7; color: #92400e; }
    .badge-Approved { background: #dcfce7; color: #166534; }
    .badge-Rejected { background: #fee2e2; color: #991b1b; }
    .actions { display: flex; gap: 8px; }
    .btn-sm { padding: 8px 14px; border-radius: 8px; font: inherit; font-size: 14px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; }
    .btn-edit { background: #eef2ff; color: #3561e0; }
    .btn-edit:hover { background: #e0e7ff; }
    .btn-delete { background: #fee2e2; color: #b91c1c; }
    .btn-delete:hover { background: #fecaca; }
    .locked { color: #94a3b8; font-size: 14px; }
    .empty { padding: 50px; text-align: center; color: #64748b; }
</style>
@endpush

@section('content')
    <div class="top">
        <div>
            <p class="eyebrow">Student Records</p>
            <h1 class="page-title">My Registrations</h1>
            <p class="page-sub">View, update or delete your Pending event registrations.</p>
        </div>
        <a href="{{ route('student.registrations.create') }}" class="btn-new">+ Register Event</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="table-card">
        @if ($registrations->isEmpty())
            <p class="empty">You have not registered for any event yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Registration Date</th>
                        <th>Student ID</th>
                        <th>Participant Information</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $registration)
                        <tr>
                            <td class="event">{{ $registration->event_name }}</td>
                            <td>{{ $registration->registration_date->format('d M Y') }}</td>
                            <td>{{ $registration->student_id }}</td>
                            <td class="info" title="{{ $registration->participant_info }}">{{ $registration->participant_info }}</td>
                            <td><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></td>
                            <td>
                                @if ($registration->status === 'Pending')
                                    <div class="actions">
                                        <a href="{{ route('student.registrations.edit', $registration) }}" class="btn-sm btn-edit">Edit</a>
                                        <form action="{{ route('student.registrations.destroy', $registration) }}" method="POST"
                                              onsubmit="return confirm('Delete this registration?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-sm btn-delete">Delete</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="locked">Locked</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
