<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    // Dashboard admin: ringkasan semua pendaftaran
    public function __invoke(): View
    {
        $counts = EventRegistration::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total'    => (int) $counts->sum(),
            'pending'  => (int) ($counts['Pending'] ?? 0),
            'approved' => (int) ($counts['Approved'] ?? 0),
            'rejected' => (int) ($counts['Rejected'] ?? 0),
        ];

        // 5 pendaftaran Pending yang paling lama menunggu (FR5)
        $pending = EventRegistration::with('user')
            ->where('status', 'Pending')
            ->orderBy('created_at')
            ->take(5)
            ->get();

        // 5 keputusan terkini (FR6)
        $recentDecisions = EventRegistration::with('processor')
            ->whereIn('status', ['Approved', 'Rejected'])
            ->orderByDesc('processed_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pending', 'recentDecisions'));
    }
}