<?php

namespace App\Http\Controllers;

use App\Models\QrCode;
use App\Models\Location;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;

class QrCodeController extends Controller
{
    public function generate(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'type' => 'required|in:check_in,check_out',
        ]);

        // Deactivate old QR codes for this location and type
        QrCode::where('location_id', $request->location_id)
            ->where('type', $request->type)
            ->update(['is_active' => false]);

        // Create new QR code
        $qrCode = QrCode::createQrCode($request->location_id, $request->type, 5);

        return response()->json([
            'success' => true,
            'qr_code' => $qrCode,
            'message' => 'QR Code berhasil di-generate',
        ]);
    }

    public function show(Request $request)
    {
        $locations = Location::where('is_active', true)->get();
        
        $qrCode = null;
        $qrImage = null;
        
        if ($request->has('location_id') && $request->has('type')) {
            // Get or create QR code
            $qrCode = QrCode::where('location_id', $request->location_id)
                ->where('type', $request->type)
                ->where('is_active', true)
                ->first();

            if (!$qrCode || !$qrCode->isValid()) {
                // Create new one if not exists or expired
                $qrCode = QrCode::createQrCode($request->location_id, $request->type, 5);
            }

            // Generate QR image
            $qrImage = base64_encode(QrCodeGenerator::format('svg')
                ->size(300)
                ->generate($qrCode->code));
        }

        return view('admin.qr-display', compact('locations', 'qrCode', 'qrImage'));
    }

    public function refresh($id)
    {
        $oldQrCode = QrCode::findOrFail($id);
        
        // Deactivate old
        $oldQrCode->update(['is_active' => false]);
        
        // Create new
        $newQrCode = QrCode::createQrCode($oldQrCode->location_id, $oldQrCode->type, 5);
        
        $qrImage = base64_encode(QrCodeGenerator::format('svg')
            ->size(300)
            ->generate($newQrCode->code));

        return response()->json([
            'success' => true,
            'qr_code' => $newQrCode,
            'qr_image' => $qrImage,
        ]);
    }
}
