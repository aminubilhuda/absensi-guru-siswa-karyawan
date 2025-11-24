<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }
        
        return $this->userDashboard($user);
    }

    private function adminDashboard()
    {
        $today = Carbon::today();
        
        $stats = [
            'total_users' => User::where('is_active', true)->count(),
            'total_hadir' => Attendance::whereDate('date', $today)
                ->where('status', 'hadir')
                ->count(),
            'total_izin' => Attendance::whereDate('date', $today)
                ->where('status', 'izin')
                ->count(),
            'total_alpha' => User::where('is_active', true)->count() - 
                Attendance::whereDate('date', $today)->count(),
        ];

        $recent_attendance = Attendance::with(['user', 'location'])
            ->whereDate('date', $today)
            ->orderBy('check_in_time', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.admin', compact('stats', 'recent_attendance'));
    }

    private function userDashboard($user)
    {
        $today = Carbon::today();
        
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        $recentAttendance = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->limit(7)
            ->get();

        $monthlyStats = [
            'hadir' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', Carbon::now()->month)
                ->where('status', 'hadir')
                ->count(),
            'izin' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', Carbon::now()->month)
                ->where('status', 'izin')
                ->count(),
            'sakit' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', Carbon::now()->month)
                ->where('status', 'sakit')
                ->count(),
        ];

        return view('dashboard.user', compact('todayAttendance', 'recentAttendance', 'monthlyStats'));
    }
}
