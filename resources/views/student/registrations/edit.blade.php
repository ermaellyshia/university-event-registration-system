<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Registration | UniEvent</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 30px; color: #1f2937; }
        .container { max-width: 560px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        label { display: block; font-weight: bold; margin-top: 14px; margin-bottom: 6px; font-size: 14px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        .note { background: #fef3c7; color: #92400e; padding: 8px 12px; border-radius: 6px; font-size: 13px; }
        .actions { margin-top: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 16px; border-radius: 6px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #1e3a8a; color: #fff; }
        .btn-light { background: #e5e7eb; color: #111; }
    </style>
</head>
<body>
<div class="container">
    <h2>Update Registration</h2>
    <p class="note">Status: <strong>{{ $registration->status }}</strong>. Only Pending registrations can be updated.</p>

    <form action="{{ route('student.registrations.update', $registration) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="event_id">Event</label>
        <select name="event_id" id="event_id" required>
            @foreach ($events as $event)
                <option value="{{ $event->id }}" @selected(old('event_id', $registration->event_id) == $event->id)>
                    {{ $event->event_name }} ({{ $event->event_date->format('d M Y') }})
                </option>
            @endforeach
        </select>
        @error('event_id') <div class="error">{{ $message }}</div> @enderror

        <label for="participant_name">Participant Name</label>
        <input type="text" name="participant_name" id="participant_name" maxlength="100" required
               value="{{ old('participant_name', $registration->participant_name) }}">
        @error('participant_name') <div class="error">{{ $message }}</div> @enderror

        <label for="participant_email">Participant Email</label>
        <input type="email" name="participant_email" id="participant_email" maxlength="150" required
               value="{{ old('participant_email', $registration->participant_email) }}">
        @error('participant_email') <div class="error">{{ $message }}</div> @enderror

        <div class="actions">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('student.registrations.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>