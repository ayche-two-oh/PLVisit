<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Carbon\Carbon;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use App\Mail\VisitationApprovedMail;
use App\Mail\VisitationRejectedMail;

class AdminVisitationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $baseQuery = Visitor::query();

        if ($user->assigned_office) {
            $baseQuery->where('assigned_office', $user->assigned_office);
        }

        $pendingCount = (clone $baseQuery)
            ->where('status', 'pending')
            ->count();

        $ongoingCount = (clone $baseQuery)
            ->where('status', 'approved')
            ->whereNull('checked_out_at')
            ->count();

        $approvedTodayCount = (clone $baseQuery)
            ->whereNotNull('approved_at')
            ->whereDate('approved_at', today())
            ->count();

        $rejectedTodayCount = (clone $baseQuery)
            ->where('status', 'rejected')
            ->whereDate('updated_at', today())
            ->count();

        $pendingVisitors = (clone $baseQuery)
            ->where('status', 'pending')
            ->latest()
            ->paginate(8, ['*'], 'pending_page');

        $ongoingVisitors = (clone $baseQuery)
            ->where('status', 'approved')
            ->whereNull('checked_out_at')
            ->latest()
            ->paginate(8, ['*'], 'ongoing_page');

        $pendingVisitors->appends(request()->except('pending_page'));
        $ongoingVisitors->appends(request()->except('ongoing_page'));

        return view('admin.visitationlist', compact(
            'pendingVisitors',
            'ongoingVisitors',
            'pendingCount',
            'ongoingCount',
            'approvedTodayCount',
            'rejectedTodayCount'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,completed',
        ]);

        $user = auth()->user();
        $visitor = Visitor::findOrFail($id);

        if ($user->assigned_office && $visitor->assigned_office !== $user->assigned_office) {
            abort(403, 'You are not allowed to manage this visitation request.');
        }

        $visitor->status = $validated['status'];

        $formattedDate = $visitor->visit_date
            ? Carbon::parse($visitor->visit_date)->format('M d, Y')
            : 'N/A';

        $formattedTime = $visitor->visit_time
            ? Carbon::parse($visitor->visit_time)->format('g:i A')
            : 'N/A';

        if ($validated['status'] === 'approved') {
            $visitor->approved_at = now();
            $visitor->reference_id = strtoupper('VIS-' . Str::random(8));
            $visitor->completed = false;

            $qrData = [
                'reference_id' => $visitor->reference_id,
                'name'         => $visitor->first_name . ' ' . $visitor->last_name,
                'building'     => $visitor->building,
                'office'       => $visitor->office,
                'floor_level'  => $visitor->floor_level,
                'date'         => $visitor->visit_date,
                'time'         => $visitor->visit_time,
                'purpose'      => $visitor->purpose,
            ];

            $qrFileName = 'visit_' . $visitor->id . '_' . $visitor->reference_id . '.png';

            $qrDirectory = storage_path('app/public/qrcodes');
            if (!is_dir($qrDirectory)) {
                mkdir($qrDirectory, 0775, true);
            }

            $qrPath = $qrDirectory . DIRECTORY_SEPARATOR . $qrFileName;

            QrCode::format('png')->size(300)->generate(json_encode($qrData), $qrPath);

            $visitor->qr_code = $qrFileName;
            $visitor->save();

            $notificationMessage = "Your visitation request for {$formattedDate} at {$formattedTime} has been approved.";

            Notification::create([
                'user_id'         => $visitor->user_id,
                'visitor_id'      => $visitor->id,
                'title'           => 'Visitation Approved',
                'message'         => $notificationMessage,
                'reference_id'    => $visitor->reference_id,
                'qr_code'         => $qrFileName,
                'is_read'         => false,
                'is_popup_shown'  => false,
            ]);

            Mail::to($visitor->email)->send(new VisitationApprovedMail($visitor));
        }

        if ($validated['status'] === 'rejected') {
            $visitor->save();

            $notificationMessage = "Your visitation request for {$formattedDate} at {$formattedTime} has been rejected.";

            Notification::create([
                'user_id'         => $visitor->user_id,
                'visitor_id'      => $visitor->id,
                'title'           => 'Visitation Rejected',
                'message'         => $notificationMessage,
                'reference_id'    => $visitor->reference_id,
                'is_read'         => false,
                'is_popup_shown'  => false,
            ]);

            Mail::to($visitor->email)->send(new VisitationRejectedMail($visitor, $notificationMessage));
        }

        if ($validated['status'] === 'completed') {
            $visitor->completed = true;
            $visitor->save();
        }

        return back()->with('success', 'Visitation status updated successfully.');
    }
}