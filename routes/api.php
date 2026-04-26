<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Visitor;

Route::middleware(['auth'])->group(function () {
    Route::get('/security-guard/visitor/{referenceId}', function ($referenceId) {
        $visitor = Visitor::where('reference_id', $referenceId)
            ->where('status', 'approved')
            ->first();

        if (!$visitor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Visitor not found or visitation not approved.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'visitor' => $visitor
        ]);
    })->name('security.guard.visitor');
});
