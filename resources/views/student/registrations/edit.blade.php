@extends('layouts.student')

@section('title', 'Update Registration')

@push('styles')
<style>
    .status-note { display: inline-flex; align-items: center; gap: 8px; background: #fef3c7; color: #92400e; padding: 8px 14px; border-radius: 999px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
    .btn-row { display: flex; gap: 12px; }
    .btn-row .btn-submit { flex: 1; }
    .btn-cancel { display: flex; align-items: center; justify-content: center; padding: 16px 28px; background: #f1f5f9; color: #334155; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 16px; }
    .btn-cancel:hover { background: #e2e8f0; }
</style>
@endpush

@section('content')
    <p class="eyebrow">Update Registration</p>
    <h1 class="page-title">Edit Event Registration Record</h1>
    <p class="page-sub">Only registrations with Pending status can be updated.</p>

    <div class="card">
        <span class="status-note">Status: {{ $registration->status }}</span>

        <form action="{{ route('student.registrations.update', $registration) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="event_name">Event Name</label>
                <input type="text" id="event_name" name="event_name" maxlength="150"
                       placeholder="Enter event name"
                       value="{{ old('event_name', $registration->event_name) }}" required>
                @error('event_name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="field">
                    <label for="registration_date">Registration Date</label>
                    <input type="date" id="registration_date" name="registration_date"
                           value="{{ old('registration_date', $registration->registration_date->toDateString()) }}" required>
                    @error('registration_date') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="student_id">Student ID</label>
                    <input type="text" id="student_id" name="student_id" maxlength="20"
                           placeholder="e.g. D20231106437"
                           value="{{ old('student_id', $registration->student_id) }}" required>
                    @error('student_id') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="field">
                <label for="participant_info">Participant Information</label>
                <textarea id="participant_info" name="participant_info" maxlength="1000"
                          placeholder="Include relevant details, preferences, dietary requirements..." required>{{ old('participant_info', $registration->participant_info) }}</textarea>
                @error('participant_info') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="btn-row">
                <a href="{{ route('student.registrations.index') }}" class="btn-cancel">Cancel</a>
                <button type="submit" class="btn-submit">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
