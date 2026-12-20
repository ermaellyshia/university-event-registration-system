<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations | UniEvent</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fb; margin: 0; padding: 30px; color: #1f2937; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #1e3a8a; color: #fff; }
        .btn-edit { background: #f59e0b; color: #fff; }
        .btn-delete { background: #dc2626; color: #fff; }
        .btn-light { background: #e5e7eb; color: #111; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
        th { background: #eef2ff; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .badge { padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .Pending { background: #fef3c7; color: #92400e; }
        .Approved { background: #dcfce7; color: #166534; }
        .Rejected { background: #fee2e2; color: #991b1b; }
        .locked { color: #6b7280; font-size: 13px; }
    </style>
</head>
<body>
<div class="container">
    <div class="top">
        <h2>My Event Registrations</h2>
        <div>
            <a href="{{ route('student.dashboard') }}" class="btn btn-light">Dashboard</a>
            <a href="{{ route('student.registrations.create') }}" class="btn btn-primary">+ Register for Event</a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    @if ($registrations->isEmpty())
        <p>You have not registered for any event yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Event Date</th>
                    <th>Participant Name</th>
                    <th>Email</th>
                    <th>Registered On</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($registrations as $registration)
                    <tr>
                        <td>{{ $registration->event->event_name }}</td>
                        <td>{{ $registration->event->event_date->format('d M Y, h:i A') }}</td>
                        <td>{{ $registration->participant_name }}</td>
                        <td>{{ $registration->participant_email }}</td>
                        <td>{{ $registration->registration_date->format('d M Y') }}</td>
                        <td><span class="badge {{ $registration->status }}">{{ $registration->status }}</span></td>
                        <td>
                            @if ($registration->status === 'Pending')
                                <a href="{{ route('student.registrations.edit', $registration) }}" class="btn btn-edit">Edit</a>

                                <form action="{{ route('student.registrations.destroy', $registration) }}" method="POST" style="display:inline"
                                      onsubmit="return confirm('Delete this registration?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Delete</button>
                                </form>
                            @else
                                <span class="locked">Locked</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <form action="{{ route('logout') }}" method="POST" style="margin-top:20px">
        @csrf
        <button type="submit" class="btn btn-light">Log out</button>
    </form>
</div>
</body>
</html>