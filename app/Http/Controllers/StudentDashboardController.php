<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    // Dashboard pelajar: ringkasan pendaftaran milik pelajar yang login
    public function __invoke(): View
    {
        $registrations = EventRegistration::where('user_id', Auth::id())
            ->latest()
            ->get();

        $stats = [
            'total'    => $registrations->count(),
            'pending'  => $registrations->where('status', 'Pending')->count(),
            'approved' => $registrations->where('status', 'Approved')->count(),
            'rejected' => $registrations->where('status', 'Rejected')->count(),
        ];

        $recent = $registrations->take(5);   // 5 pendaftaran terkini

        return view('student.dashboard', compact('stats', 'recent'));
    }
}