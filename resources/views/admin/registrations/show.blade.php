@extends('layouts.admin')

@section('title', 'Review Registration')

@push('styles')
<style>
    .grid { display: grid; grid-template-columns: 1.3fr 1fr; gap: 24px; max-width: 1200px; align-items: start; }
    .details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px 28px; }
    .label { color: #64748b; font-size: 12px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px; }
    .value { font-size: 16px; font-weight: 500; }
    .full { grid-column: 1 / -1; }
    .info { white-space: pre-line; background: #f8fafc; border-radius: 10px; padding: 14px 16px; }
    .decision h2 { font-size: 20px; margin-bottom: 6px; }
    .decision p.hint { color: #64748b; font-size: 14px; margin-bottom: 18px; }
    .decision form { margin-bottom: 22px; }
    .decision label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; }
    .decision textarea { width: 100%; min-height: 90px; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 10px; font: inherit; font-size: 14px; resize: vertical; margin-bottom: 10px; }
    .decision textarea:focus { outline: none; border-color: #3561e0; box-shadow: 0 0 0 3px rgba(53,97,224,.15); }
    .btn-approve { width: 100%; padding: 13px; background: #16a34a; color: #fff; border: none; border-radius: 10px; font: inherit; font-weight: 700; font-size: 15px; cursor: pointer; }
    .btn-approve:hover { background: #15803d; }
    .btn-reject { width: 100%; padding: 13px; background: #dc2626; color: #fff; border: none; border-radius: 10px; font: inherit; font-weight: 700; font-size: 15px; cursor: pointer; }
    .btn-reject:hover { background: #b91c1c; }
    .error { color: #dc2626; font-size: 13px; margin: -4px 0 10px; }
    .divider { border: none; border-top: 1px solid #f1f5f9; margin: 4px 0 22px; }
    .back { display: inline-block; margin-bottom: 18px; color: #3561e0; font-weight: 600; text-decoration: none; }
</style>
@endpush

@section('content')
    <a href="{{ route('admin.registrations.index', ['status' => $registration->status]) }}" class="back">← Back to registrations</a>
    <p class="eyebrow">Registration #{{ $registration->id }}</p>
    <h1 class="page-title">{{ $registration->event_name }}</h1>
    <p class="page-sub">Submitted on {{ $registration->created_at->format('d M Y, h:i A') }}</p>

    <div class="grid">
        <div class="card">
            <div class="details">
                <div>
                    <div class="label">Participant Name</div>
                    <div class="value">{{ $registration->participant_name }}</div>
                </div>
                <div>
                    <div class="label">Participant Email</div>
                    <div class="value">{{ $registration->participant_email }}</div>
                </div>
                <div>
                    <div class="label">Student ID</div>
                    <div class="value">{{ $registration->student_id }}</div>
                </div>
                <div>
                    <div class="label">Registration Date</div>
                    <div class="value">{{ $registration->registration_date->format('d M Y') }}</div>
                </div>
                <div>
                    <div class="label">Account</div>
                    <div class="value">{{ $registration->user?->username }}</div>
                </div>
                <div>
                    <div class="label">Status</div>
                    <div class="value"><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></div>
                </div>
                <div class="full">
                    <div class="label">Participant Information</div>
                    <div class="value info">{{ $registration->participant_info }}</div>
                </div>
            </div>
        </div>

        <div class="card decision">
            @if ($registration->status === 'Pending')
                <h2>Make a Decision</h2>
                <p class="hint">Only Pending registrations can be approved or rejected.</p>

                <form action="{{ route('admin.registrations.approve', $registration) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <label for="approve_remarks">Remarks (optional)</label>
                    <textarea id="approve_remarks" name="admin_remarks" maxlength="500" placeholder="e.g. Approved. See you at the event."></textarea>
                    <button type="submit" class="btn-approve">Approve Registration</button>
                </form>

                <hr class="divider">

                <form action="{{ route('admin.registrations.reject', $registration) }}" method="POST"
                      onsubmit="return confirm('Reject this registration?');">
                    @csrf
                    @method('PATCH')
                    <label for="reject_remarks">Reason for rejection (required)</label>
                    <textarea id="reject_remarks" name="admin_remarks" maxlength="500" placeholder="e.g. Event is full." required>{{ old('admin_remarks') }}</textarea>
                    @error('admin_remarks') <div class="error">{{ $message }}</div> @enderror
                    <button type="submit" class="btn-reject">Reject Registration</button>
                </form>
            @else
                <h2>Decision</h2>
                <p class="hint">This registration has been processed and is now read-only.</p>
                <div class="details">
                    <div>
                        <div class="label">Result</div>
                        <div class="value"><span class="badge badge-{{ $registration->status }}">{{ $registration->status }}</span></div>
                    </div>
                    <div>
                        <div class="label">Processed By</div>
                        <div class="value">{{ $registration->processor?->name ?? '-' }}</div>
                    </div>
                    <div class="full">
                        <div class="label">Processed At</div>
                        <div class="value">{{ $registration->processed_at?->format('d M Y, h:i A') ?? '-' }}</div>
                    </div>
                    <div class="full">
                        <div class="label">Remarks</div>
                        <div class="value info">{{ $registration->admin_remarks ?: '-' }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
