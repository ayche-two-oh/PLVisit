<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminVisitationSettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('admin.visitation-settings', [
            'user' => $user,
            'officeLabel' => $this->getOfficeLabel($user->assigned_office),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'visitation_enabled' => 'required|boolean',
        ]);

        $user = Auth::user();

        if (!$user->assigned_office) {
            return back()->with('error', 'This admin account is not assigned to any office.');
        }

        $user->visitation_enabled = (bool) $validated['visitation_enabled'];
        $user->save();

        return back()->with('success', 'Visitation availability updated successfully.');
    }

    private function getOfficeLabel(?string $assignedOffice): string
    {
        return match ($assignedOffice) {
            'ics' => 'Incident Command System (ICS)',
            'nurse' => "Nurse's Office",
            'guidance' => 'Guidance Office',
            'registrar' => "Registrar's Office (OUR)",
            'scholarship' => 'Scholarship Office',
            'president' => 'Office of the President',
            'vp_academic' => 'Vice President for Academic Office',
            'accounting' => 'Accounting Office',
            'gso' => 'General Services Office (GSO)',
            'library' => 'Library',
            'it_office' => 'IT Office',
            'graduate_studies' => 'Graduate Studies Office',
            default => 'Unassigned Office',
        };
    }
}