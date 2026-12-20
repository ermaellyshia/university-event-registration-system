<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminRegistrationController extends Controller
{
    private const STATUSES = ['Pending', 'Approved', 'Rejected'];

    // Senarai pendaftaran untuk admin (lalai: Pending), boleh tapis ikut status
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), self::STATUSES, true)
            ? $request->query('status')
            : 'Pending';

        $registrations = EventRegistration::with('user')
            ->where('status', $status)
            ->orderBy('created_at')          // yang paling lama menunggu di atas
            ->paginate(15)
            ->withQueryString();

        $counts = EventRegistration::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.registrations.index', compact('registrations', 'status', 'counts'));
    }

    // Butiran satu pendaftaran + borang keputusan
    public function show(EventRegistration $registration): View
    {
        $registration->load(['user', 'processor']);

        return view('admin.registrations.show', compact('registration'));
    }

    // FR5: Approve pendaftaran Pending (catatan pilihan)
    public function approve(Request $request, EventRegistration $registration): RedirectResponse
    {
        $data = $request->validate([
            'admin_remarks' => ['nullable', 'string', 'max:500'],
        ]);

        return $this->decide($registration, 'Approved', $data['admin_remarks'] ?? null);
    }

    // FR5: Reject pendaftaran Pending (sebab wajib diisi)
    public function reject(Request $request, EventRegistration $registration): RedirectResponse
    {
        $data = $request->validate([
            'admin_remarks' => ['required', 'string', 'max:500'],
        ], [
            'admin_remarks.required' => 'Please give a reason for rejecting this registration.',
        ]);

        return $this->decide($registration, 'Rejected', $data['admin_remarks']);
    }

    // FR6: Sejarah semua pendaftaran yang telah diproses
    public function history(Request $request): View
    {
        $status = in_array($request->query('status'), ['Approved', 'Rejected'], true)
            ? $request->query('status')
            : null;
        $search = trim((string) $request->query('search', ''));

        $registrations = EventRegistration::with(['user', 'processor'])
            ->whereIn('status', ['Approved', 'Rejected'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                $q->where('event_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('participant_name', 'like', "%{$search}%");
            }))
            ->orderByDesc('processed_at')     // keputusan terbaru di atas
            ->paginate(15)
            ->withQueryString();

        return view('admin.registrations.history', compact('registrations', 'status', 'search'));
    }

    // Logik dikongsi approve/reject: hanya Pending boleh diproses
    private function decide(EventRegistration $registration, string $status, ?string $remarks): RedirectResponse
    {
        if ($registration->status !== 'Pending') {
            return redirect()->route('admin.registrations.index')
                ->withErrors(['registration' => 'This registration has already been processed.']);
        }

        $registration->update([
            'status'        => $status,
            'admin_remarks' => $remarks,
            'processed_by'  => Auth::id(),
            'processed_at'  => now(),
        ]);

        return redirect()->route('admin.registrations.index')
            ->with('status', "Registration {$status} successfully.");
    }
}