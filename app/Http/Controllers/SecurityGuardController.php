<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;

class SecurityGuardController extends Controller
{
    public function index()
    {
        $visitors = Visitor::where('status', 'approved')
            ->orderBy('visit_date', 'desc')
            ->paginate(7);

        $todaysApproved = Visitor::where('status', 'approved')
            ->whereDate('updated_at', today())
            ->count();

        $currentlyOnCampus = Visitor::where('status', 'approved')
            ->whereNotNull('checked_in_at')
            ->whereNull('checked_out_at')
            ->count();

        $exitedToday = Visitor::where('status', 'approved')
            ->whereNotNull('checked_out_at')
            ->whereDate('checked_out_at', today())
            ->count();

        $totalScheduled = Visitor::count();

        return view('security.security-guard', compact(
            'visitors',
            'todaysApproved',
            'currentlyOnCampus',
            'exitedToday',
            'totalScheduled'
        ));
    }

    public function show($id)
    {
        // Get visitation details by ID
        $visitor = Visitor::findOrFail($id);

        // Pass visitation data to the view
        return view('visitation-details', ['visitor' => $visitor]);
    }

    public function scanner() {
        return view('security.scanner');
    }

    // Scan the QR code and check visitor in
    public function scanReference($reference_id)
    {
        $visitor = Visitor::where('reference_id', $reference_id)->first();

        if (!$visitor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Reference ID not found.'
            ], 404);
        }

        // Mark as checked in if not already
        if (!$visitor->checked_in_at) {
            $visitor->checked_in_at = now();
            $visitor->save();
        }

        return response()->json([
            'status' => 'success',
            'visitor' => $visitor,
            'message' => $visitor->first_name . ' ' . $visitor->last_name . ' has been checked in.'
        ]);
    }

    // Check in visitor (entry)
    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'reference_id' => 'required|string',
        ]);

        $visitor = Visitor::where('reference_id', $validated['reference_id'])
                        ->where('status', 'approved')
                        ->first();

        if (!$visitor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Visitor not found or visitation not approved.'
            ], 404);
        }

        // Check if already checked in
        if ($visitor->checked_in_at && !$visitor->checked_out_at) {
            return response()->json([
                'status' => 'warning',
                'message' => $visitor->first_name . ' ' . $visitor->last_name . ' is already on campus (checked in at ' . $visitor->checked_in_at->format('H:i') . ').',
                'visitor' => $visitor
            ]);
        }

        // Mark as checked in
        $visitor->checked_in_at = now();
        $visitor->checked_out_at = null; // Reset checkout in case of re-entry
        $visitor->save();

        return response()->json([
            'status' => 'success',
            'visitor' => $visitor,
            'message' => $visitor->first_name . ' ' . $visitor->last_name . ' has been checked in successfully.'
        ]);
    }

    // Mark the visitor as "checked out"
    public function markExit(Request $request)
    {
        $validated = $request->validate([
            'reference_id' => 'required|string',
        ]);

        $visitor = Visitor::where('reference_id', $validated['reference_id'])
                        ->where('status', 'approved')
                        ->first();

        if (!$visitor) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Visitor not found or visitation not approved.'
                ], 404);
            }
            return redirect()->route('security.guard')->with('error', 'Invalid reference ID.');
        }

        // Check if visitor has checked in
        if (!$visitor->checked_in_at) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $visitor->first_name . ' ' . $visitor->last_name . ' has not checked in yet. Cannot process exit.'
                ], 422);
            }
            return redirect()->route('security.guard')->with('error', 'Visitor has not checked in yet.');
        }

        // Check if already checked out
        if ($visitor->checked_out_at) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'warning',
                    'message' => $visitor->first_name . ' ' . $visitor->last_name . ' already checked out at ' . $visitor->checked_out_at->format('H:i') . '.'
                ], 422);
            }
            return redirect()->route('security.guard')->with('warning', 'Visitor already checked out.');
        }

        // Mark as checked out
        $visitor->checked_out_at = now();
        $visitor->completed = true;
        $visitor->save();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'visitor' => $visitor,
                'message' => 'Visitor ' . $visitor->first_name . ' ' . $visitor->last_name . ' has been checked out successfully.'
            ]);
        }

        return redirect()->route('security.guard')->with('message', 'Visitor checked out successfully.');
    }
}
