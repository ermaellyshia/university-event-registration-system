<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    // Senarai pendaftaran milik pelajar yang sedang login
    public function index(): View
    {
        $registrations = EventRegistration::with('event')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('student.registrations.index', compact('registrations'));
    }

    // FR2: Papar borang pendaftaran
    public function create(): View
    {
        $events = Event::orderBy('event_date')->get();

        return view('student.registrations.create', compact('events'));
    }

    // FR2: Simpan pendaftaran baru
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'event_id' => [
                'required',
                'exists:events,id',
                // Pelajar tak boleh daftar acara yang sama dua kali
                Rule::unique('event_registrations')->where('user_id', Auth::id()),
            ],
            'participant_name'  => ['required', 'string', 'max:100'],
            'participant_email' => ['required', 'email', 'max:150'],
        ], [
            'event_id.unique' => 'You have already registered for this event.',
        ]);

        EventRegistration::create([
            ...$data,
            'user_id'           => Auth::id(),     // dari sesi, bukan dari borang
            'registration_date' => now(),
            'status'            => 'Pending',
        ]);

        return redirect()->route('student.registrations.index')
            ->with('status', 'Registration submitted successfully.');
    }

    // FR4: Papar borang kemas kini
    public function edit(EventRegistration $registration): View|RedirectResponse
    {
        $this->ensureOwner($registration);

        if ($registration->status !== 'Pending') {
            return $this->lockedResponse();
        }

        $events = Event::orderBy('event_date')->get();

        return view('student.registrations.edit', compact('registration', 'events'));
    }

    // FR4: Simpan kemas kini (hanya status Pending)
    public function update(Request $request, EventRegistration $registration): RedirectResponse
    {
        $this->ensureOwner($registration);

        if ($registration->status !== 'Pending') {
            return $this->lockedResponse();
        }

        $data = $request->validate([
            'event_id' => [
                'required',
                'exists:events,id',
                Rule::unique('event_registrations')
                    ->where('user_id', Auth::id())
                    ->ignore($registration->id),
            ],
            'participant_name'  => ['required', 'string', 'max:100'],
            'participant_email' => ['required', 'email', 'max:150'],
        ], [
            'event_id.unique' => 'You have already registered for this event.',
        ]);

        $registration->update($data);

        return redirect()->route('student.registrations.index')
            ->with('status', 'Registration updated successfully.');
    }

    // FR3: Padam pendaftaran (hanya status Pending)
    public function destroy(EventRegistration $registration): RedirectResponse
    {
        $this->ensureOwner($registration);

        if ($registration->status !== 'Pending') {
            return $this->lockedResponse();
        }

        $registration->delete();

        return redirect()->route('student.registrations.index')
            ->with('status', 'Registration deleted successfully.');
    }

    // Pelajar hanya boleh sentuh pendaftaran sendiri
    private function ensureOwner(EventRegistration $registration): void
    {
        abort_if($registration->user_id !== Auth::id(), 403, 'You are not authorised to view this page.');
    }

    // Pendaftaran yang dah Approved/Rejected adalah read-only
    private function lockedResponse(): RedirectResponse
    {
        return redirect()->route('student.registrations.index')
            ->withErrors(['registration' => 'This registration has been processed and can no longer be changed.']);
    }
}