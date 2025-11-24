<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('is_active', true)->get();
        $attendances = null;
        $summary = null;

        if ($request->has('generate')) {
            $query = Attendance::with(['user', 'location']);

            // Filter by date range
            if ($request->filled('start_date')) {
                $query->whereDate('date', '>=', $request->start_date);
            }
            if ($request->filled('end_date')) {
                $query->whereDate('date', '<=', $request->end_date);
            }

            // Filter by user
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            // Filter by role
            if ($request->filled('role')) {
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('role', $request->role);
                });
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $attendances = $query->orderBy('date', 'desc')->get();

            // Calculate summary
            $summary = [
                'total' => $attendances->count(),
                'hadir' => $attendances->where('status', 'hadir')->count(),
                'izin' => $attendances->where('status', 'izin')->count(),
                'sakit' => $attendances->where('status', 'sakit')->count(),
                'alpha' => $attendances->where('status', 'alpha')->count(),
            ];
        }

        return view('admin.reports', compact('users', 'attendances', 'summary'));
    }

    public function export(Request $request)
    {
        // This would typically export to Excel/PDF
        // For now, we'll just return a JSON response
        // You can implement actual export using packages like Laravel Excel or DomPDF
        
        $query = Attendance::with(['user', 'location']);

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('role')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('role', $request->role);
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        // Return as downloadable CSV for now
        $filename = 'laporan-absensi-' . Carbon::now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($attendances) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Tanggal', 'Nama', 'NIP/NIS', 'Role', 'Lokasi', 'Check In', 'Check Out', 'Status']);

            foreach ($attendances as $attendance) {
                fputcsv($file, [
                    $attendance->date->format('Y-m-d'),
                    $attendance->user->name,
                    $attendance->user->nip_nis,
                    $attendance->user->role,
                    $attendance->location->name,
                    $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '-',
                    $attendance->check_out_time ? $attendance->check_out_time->format('H:i') : '-',
                    $attendance->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
