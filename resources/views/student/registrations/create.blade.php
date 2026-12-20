@extends('layouts.student')

@section('title', 'Register Event')

@section('content')
    <p class="eyebrow">New Registration</p>
    <h1 class="page-title">Add Event Registration Record</h1>
    <p class="page-sub">Enter event details, dates, and participant information.</p>

    <div class="card">
        <form action="{{ route('student.registrations.store') }}" method="POST">
            @csrf

            <div class="field">
                <label for="event_name">Event Name</label>
                <input type="text" id="event_name" name="event_name" maxlength="150"
                       placeholder="Enter event name" value="{{ old('event_name') }}" required>
                @error('event_name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="field">
                    <label for="registration_date">Registration Date</label>
                    <input type="date" id="registration_date" name="registration_date"
                           value="{{ old('registration_date', now()->toDateString()) }}" required>
                    @error('registration_date') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="student_id">Student ID</label>
                    <input type="text" id="student_id" name="student_id" maxlength="20"
                           placeholder="e.g. D20231106437" value="{{ old('student_id') }}" required>
                    @error('student_id') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="field">
                <label for="participant_info">Participant Information</label>
                <textarea id="participant_info" name="participant_info" maxlength="1000"
                          placeholder="Include relevant details, preferences, dietary requirements..." required>{{ old('participant_info') }}</textarea>
                @error('participant_info') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-submit">Submit Record</button>
        </form>
    </div>
@endsection
