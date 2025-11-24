<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->canApproveLeave()) {
            // Admin/Guru can see all requests
            $leaveRequests = LeaveRequest::with(['user', 'approver'])
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        } else {
            // Regular users see only their requests
            $leaveRequests = LeaveRequest::where('user_id', $user->id)
                ->with('approver')
                ->orderBy('created_at', 'desc')
                ->paginate(15);
        }

        return view('leave-requests.index', compact('leaveRequests'));
    }

    public function create()
    {
        return view('leave-requests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:izin,sakit,cuti',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['type', 'start_date', 'end_date', 'reason']);
        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('leave-attachments', 'public');
        }

        LeaveRequest::create($data);

        return redirect()->route('leave-requests.index')
            ->with('success', 'Pengajuan izin berhasil dibuat');
    }

    public function approve($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        if (!auth()->user()->canApproveLeave()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk approve');
        }

        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Pengajuan berhasil di-approve');
    }

    public function reject($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        if (!auth()->user()->canApproveLeave()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk reject');
        }

        $leaveRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Pengajuan berhasil di-reject');
    }
}
