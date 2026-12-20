<?php

namespace App\Http\Controllers;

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
        $registrations = EventRegistration::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('student.registrations.index', compact('registrations'));
    }

    // FR2: Papar borang pendaftaran
    public function create(): View
    {
        return view('student.registrations.create');
    }

    // FR2: Simpan pendaftaran baru
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRegistration($request);

        EventRegistration::create([
            ...$data,
            'user_id'           => Auth::id(),              // dari sesi, bukan dari borang
            'participant_name'  => Auth::user()->name,      // diisi automatik
            'participant_email' => Auth::user()->email,     // diisi automatik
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

        return view('student.registrations.edit', compact('registration'));
    }

    // FR4: Simpan kemas kini (hanya status Pending)
    public function update(Request $request, EventRegistration $registration): RedirectResponse
    {
        $this->ensureOwner($registration);

        if ($registration->status !== 'Pending') {
            return $this->lockedResponse();
        }

        $registration->update($this->validateRegistration($request, $registration->id));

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

    // Peraturan validasi FR2/FR4 (dikongsi oleh store dan update)
    private function validateRegistration(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'event_name' => [
                'required', 'string', 'max:150',
                // Pelajar tak boleh daftar acara yang sama dua kali
                Rule::unique('event_registrations')
                    ->where('user_id', Auth::id())
                    ->ignore($ignoreId),
            ],
            'registration_date' => ['required', 'date'],
            'student_id'        => ['required', 'string', 'max:20'],
            'participant_info'  => ['required', 'string', 'max:1000'],
        ], [
            'event_name.unique' => 'You have already registered for this event.',
        ]);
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