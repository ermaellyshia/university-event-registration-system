<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AdminReportController extends Controller
{
    // CR-03: Laporan pendaftaran bulanan untuk admin (ikut Registration Date)
    public function __invoke(Request $request): View
    {
        // ?month=2026-12 ; nilai tidak sah atau kosong -> bulan semasa
        $input = (string) $request->query('month', '');
        $start = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $input)
            ? Carbon::createFromFormat('!Y-m', $input)->startOfMonth()
            : now()->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $registrations = EventRegistration::with(['user', 'processor'])
            ->whereBetween('registration_date', [$start, $end])
            ->orderBy('registration_date')
            ->orderBy('id')
            ->get();

        $stats = [
            'total'    => $registrations->count(),
            'pending'  => $registrations->where('status', 'Pending')->count(),
            'approved' => $registrations->where('status', 'Approved')->count(),
            'rejected' => $registrations->where('status', 'Rejected')->count(),
        ];

        return view('admin.reports.monthly', [
            'month'         => $start->format('Y-m'),     // untuk input <input type="month">
            'monthLabel'    => $start->format('F Y'),     // contoh: December 2026
            'registrations' => $registrations,
            'stats'         => $stats,
        ]);
    }
}