<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Location;
use App\Models\QrCode;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    public function index()
    {
        $attendances = Attendance::where('user_id', auth()->id())
            ->with('location')
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('attendance.history', compact('attendances'));
    }

    public function showCheckIn()
    {
        $today = Carbon::today();
        $existing = Attendance::where('user_id', auth()->id())
            ->whereDate('date', $today)
            ->first();

        if ($existing && $existing->check_in_time) {
            return redirect('/dashboard')->with('error', 'Anda sudah check-in hari ini');
        }

        $locations = Location::where('is_active', true)->get();
        
        return view('attendance.check-in', compact('locations'));
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'attendance_type' => 'required|in:qr,face', // Add type to distinguish
            'qr_code' => 'required_if:attendance_type,qr',
            'photo' => 'required_if:attendance_type,face|image|max:2048',
        ]);

        $location = null;

        // 1. QR Code Mode
        if ($request->attendance_type === 'qr') {
            $qrCode = QrCode::where('code', $request->qr_code)
                ->where('type', 'check_in')
                ->first();

            if (!$qrCode || !$qrCode->isValid()) {
                return response()->json(['error' => 'QR Code tidak valid atau sudah kadaluarsa'], 400);
            }
            
            $location = $qrCode->location;
        } 
        // 2. Face Recognition Mode
        else {
            // Find nearest active location within radius
            $locations = Location::where('is_active', true)->get();
            
            foreach ($locations as $loc) {
                if ($loc->isWithinRadius($request->latitude, $request->longitude)) {
                    $location = $loc;
                    break;
                }
            }

            if (!$location) {
                return response()->json(['error' => 'Anda tidak berada di lokasi absensi manapun.'], 400);
            }
        }

        // Validate Location Radius (Double check for QR mode too)
        if (!$location->isWithinRadius($request->latitude, $request->longitude)) {
            return response()->json(['error' => 'Anda berada di luar radius lokasi (' . $location->name . ')'], 400);
        }

        // Validate Time
        $timeValidation = $this->attendanceService->validateAttendanceTime('check_in');
        if (!$timeValidation['valid']) {
            return response()->json(['error' => $timeValidation['message']], 400);
        }

        // Check Duplicate
        $today = Carbon::today();
        if ($this->attendanceService->checkDuplicateAttendance(auth()->id(), $today)) {
            return response()->json(['error' => 'Anda sudah check-in hari ini'], 400);
        }

        // Save Photo if exists
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('attendance/check-in', 'public');
        }

        // Create Attendance
        $attendance = Attendance::create([
            'user_id' => auth()->id(),
            'location_id' => $location->id,
            'date' => $today,
            'check_in_time' => Carbon::now(),
            'check_in_latitude' => $request->latitude,
            'check_in_longitude' => $request->longitude,
            'check_in_photo' => $photoPath,
            'status' => 'hadir',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-in berhasil',
            'attendance' => $attendance,
        ]);
    }

    public function showCheckOut()
    {
        $today = Carbon::today();
        $attendance = Attendance::where('user_id', auth()->id())
            ->whereDate('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in_time) {
            return redirect('/dashboard')->with('error', 'Anda belum check-in hari ini');
        }

        if ($attendance->check_out_time) {
            return redirect('/dashboard')->with('error', 'Anda sudah check-out hari ini');
        }

        $locations = Location::where('is_active', true)->get();
        
        return view('attendance.check-out', compact('attendance', 'locations'));
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'required|image|max:2048',
        ]);

        // Get today's attendance
        $today = Carbon::today();
        $attendance = Attendance::where('user_id', auth()->id())
            ->whereDate('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in_time) {
            return response()->json(['error' => 'Anda belum check-in hari ini'], 400);
        }

        if ($attendance->check_out_time) {
            return response()->json(['error' => 'Anda sudah check-out hari ini'], 400);
        }

        // Validate QR Code
        $qrCode = QrCode::where('code', $request->qr_code)
            ->where('type', 'check_out')
            ->first();

        if (!$qrCode || !$qrCode->isValid()) {
            return response()->json(['error' => 'QR Code tidak valid atau sudah kadaluarsa'], 400);
        }

        // Validate Time
        $timeValidation = $this->attendanceService->validateAttendanceTime('check_out');
        if (!$timeValidation['valid']) {
            return response()->json(['error' => $timeValidation['message']], 400);
        }

        // Validate Location
        $location = $qrCode->location;
        if (!$location->isWithinRadius($request->latitude, $request->longitude)) {
            return response()->json(['error' => 'Anda berada di luar radius lokasi'], 400);
        }

        // Save Photo
        $photoPath = $request->file('photo')->store('attendance/check-out', 'public');

        // Update Attendance
        $attendance->update([
            'check_out_time' => Carbon::now(),
            'check_out_latitude' => $request->latitude,
            'check_out_longitude' => $request->longitude,
            'check_out_photo' => $photoPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-out berhasil',
            'attendance' => $attendance,
        ]);
    }

    public function validateLocation(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $location = Location::find($request->location_id);
        $isValid = $location->isWithinRadius($request->latitude, $request->longitude);
        
        $distance = $this->attendanceService->calculateDistance(
            $location->latitude,
            $location->longitude,
            $request->latitude,
            $request->longitude
        );

        return response()->json([
            'valid' => $isValid,
            'distance' => round($distance, 2),
            'radius' => $location->radius,
            'message' => $isValid 
                ? 'Lokasi valid' 
                : "Anda berada {$distance}m dari lokasi (radius: {$location->radius}m)",
        ]);
    }

    // ================= KIOSK MODE =================

    public function kiosk()
    {
        return view('attendance.kiosk');
    }

    public function kioskData()
    {
        // Get all active users with photos
        $users = \App\Models\User::where('is_active', true)
            ->whereNotNull('photo')
            ->select('id', 'name', 'photo')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'photo_url' => Storage::url($user->photo),
                ];
            });

        return response()->json($users);
    }

    public function kioskCheckIn(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'photo' => 'required|image|max:2048',
        ]);

        $user = \App\Models\User::find($request->user_id);
        $today = Carbon::today();

        // Find nearest active location within radius
        $locations = Location::where('is_active', true)->get();
        $location = null;
        
        // Debug logging
        \Log::info('Kiosk Check-in attempt', [
            'user' => $user->name,
            'user_coords' => [$request->latitude, $request->longitude],
            'locations_count' => $locations->count()
        ]);
        
        $distances = [];
        foreach ($locations as $loc) {
            $distance = $this->attendanceService->calculateDistance(
                $loc->latitude,
                $loc->longitude,
                $request->latitude,
                $request->longitude
            );
            $distances[] = [
                'name' => $loc->name,
                'distance' => round($distance, 2),
                'radius' => $loc->radius,
                'within' => $distance <= $loc->radius
            ];
            
            if ($loc->isWithinRadius($request->latitude, $request->longitude)) {
                $location = $loc;
                break;
            }
        }
        
        \Log::info('Location check results', ['distances' => $distances]);

        if (!$location) {
            $nearestLocation = collect($distances)->sortBy('distance')->first();
            $errorMsg = 'Anda tidak berada di lokasi absensi manapun.';
            if ($nearestLocation) {
                $errorMsg .= " Lokasi terdekat: {$nearestLocation['name']} ({$nearestLocation['distance']}m dari radius {$nearestLocation['radius']}m)";
            }
            return response()->json(['error' => $errorMsg], 400);
        }

        // Check Existing Attendance
        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        // CASE 1: CHECK-IN (No record yet)
        if (!$attendance) {
            // Validate Time
            $timeValidation = $this->attendanceService->validateAttendanceTime('check_in');
            if (!$timeValidation['valid']) {
                return response()->json(['error' => $timeValidation['message']], 400);
            }

            $photoPath = $request->file('photo')->store('attendance/kiosk', 'public');

            $attendance = Attendance::create([
                'user_id' => $user->id,
                'location_id' => $location->id,
                'date' => $today,
                'check_in_time' => Carbon::now(),
                'check_in_latitude' => $request->latitude,
                'check_in_longitude' => $request->longitude,
                'check_in_photo' => $photoPath,
                'status' => 'hadir',
                'notes' => 'Kiosk Mode',
            ]);

            return response()->json([
                'success' => true,
                'type' => 'check_in',
                'message' => "Selamat Datang, {$user->name}! (Check-in Berhasil)",
                'attendance' => $attendance,
            ]);
        }

        // CASE 2: CHECK-OUT (Record exists, but no check-out time)
        if (!$attendance->check_out_time) {
            // Validate Time
            $timeValidation = $this->attendanceService->validateAttendanceTime('check_out');
            if (!$timeValidation['valid']) {
                return response()->json(['error' => $timeValidation['message']], 400);
            }

            $photoPath = $request->file('photo')->store('attendance/kiosk', 'public');

            $attendance->update([
                'check_out_time' => Carbon::now(),
                'check_out_latitude' => $request->latitude,
                'check_out_longitude' => $request->longitude,
                'check_out_photo' => $photoPath,
            ]);

            return response()->json([
                'success' => true,
                'type' => 'check_out',
                'message' => "Sampai Jumpa, {$user->name}! (Check-out Berhasil)",
                'attendance' => $attendance,
            ]);
        }

        // CASE 3: ALREADY COMPLETED
        return response()->json(['error' => "Halo {$user->name}, Anda sudah menyelesaikan absensi hari ini."], 400);
    }
}
