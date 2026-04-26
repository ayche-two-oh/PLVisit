<?php

namespace App\Http\Controllers;

use App\Mail\VisitationDetailsMail;
use App\Mail\VisitationApprovedMail;
use App\Mail\VisitationRejectedMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Office;

class VisitorController extends Controller
{

    public function showForm()
    {
        $user = auth()->user();

        $requestsLast24Hours = Visitor::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subHours(24))
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhere('status', 'approved');
            })
            ->count();

        $remainingRequests = max(0, 5 - $requestsLast24Hours);
        $limitReached = $requestsLast24Hours >= 5;

        $hasActiveApprovedVisitation = Visitor::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('completed', false)
            ->exists();

        $offices = Office::orderBy('building')
            ->orderBy('floor_level')
            ->orderBy('office_name')
            ->get();

        $unavailableOfficeCodes = User::where('role', 'admin')
            ->where('is_core_admin', 0)
            ->where('visitation_enabled', false)
            ->whereNotNull('assigned_office')
            ->pluck('assigned_office')
            ->toArray();

        return view('user.visitation', compact(
            'remainingRequests',
            'limitReached',
            'hasActiveApprovedVisitation',
            'offices',
            'unavailableOfficeCodes'
        ));
    }

    public function submitForm(Request $request)
    {
        $user = Auth::user();

        $requestsLast24Hours = Visitor::where('user_id', $user->id)
            ->where('created_at', '>=', now()->subHours(24))
            ->where(function ($query) {
                $query->where('status', 'pending')
                    ->orWhere('status', 'approved');
            })
            ->count();

        if ($requestsLast24Hours >= 5) {
            return redirect()
                ->route('visitation')
                ->withInput()
                ->with('error', 'You have reached the maximum of 5 visitation requests within 24 hours. Please try again later.');
        }

        $validatedData = $request->validate(
            [
                'first_name' => ['required', 'regex:/^[A-Za-z\s\-]+$/', 'max:255'],
                'last_name' => ['required', 'regex:/^[A-Za-z\s\-]+$/', 'max:255'],
                'purpose' => ['required', 'string', 'min:3', 'max:1000'],
                'building' => ['required', 'string', 'max:255'],
                'floor_level' => ['required', 'string', 'max:100'],
                'office' => ['required', 'string', 'max:255'],
                'additional_notes' => ['nullable', 'string', 'max:1000'],
                'visit_date' => ['required', 'date', 'after_or_equal:today'],
                'visit_time' => ['required', 'string', 'max:50'],
                'attachment' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
                'confirm_visit' => ['accepted'],
            ],
            [
                'first_name.required' => 'First name is required.',
                'first_name.regex' => 'First name must contain letters only.',
                'last_name.required' => 'Last name is required.',
                'last_name.regex' => 'Last name must contain letters only.',
                'purpose.required' => 'Purpose of visit is required.',
                'purpose.min' => 'Purpose of visit must not be empty.',
                'building.required' => 'Please select a building.',
                'floor_level.required' => 'Please select a floor level.',
                'office.required' => 'Please select a specific room or office.',
                'visit_date.required' => 'Date of visit is required.',
                'visit_date.after_or_equal' => 'Date of visit cannot be in the past.',
                'visit_time.required' => 'Expected time is required.',
                'attachment.required' => 'Please upload a valid ID.',
                'attachment.mimes' => 'Valid ID must be JPG, JPEG, PNG, or PDF only.',
                'attachment.max' => 'Valid ID must not exceed 5MB.',
                'confirm_visit.accepted' => 'You must confirm the checkbox before submitting.',
            ]
        );

        $officeRecord = Office::where('building', $validatedData['building'])
            ->where('office_name', $validatedData['office'])
            ->first();

        if (!$officeRecord) {
            return redirect()
                ->route('visitation')
                ->withInput()
                ->withErrors([
                    'office' => 'Invalid office selected. Please choose a valid office.'
                ]);
        }

        $assignedOffice = $officeRecord->assigned_office;
        $validatedData['floor_level'] = $officeRecord->floor_level;

        if (!$assignedOffice) {
            return redirect()
                ->route('visitation')
                ->withInput()
                ->withErrors([
                    'office' => 'Invalid office selected. Please choose a valid office.'
                ]);
        }

        $unavailableOfficeCodes = $this->getUnavailableOfficeCodes();

        if (in_array($assignedOffice, $unavailableOfficeCodes)) {
            return redirect()
                ->route('visitation')
                ->withInput()
                ->withErrors([
                    'office' => 'This office is currently not available for visitation requests.'
                ]);
        }

        

        // Block same date and time if user already has pending/approved request
        $hasTimeConflict = Visitor::where('user_id', $user->id)
            ->whereDate('visit_date', $validatedData['visit_date'])
            ->where('visit_time', $validatedData['visit_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($query) {
                $query->where('completed', false)
                    ->orWhereNull('completed');
            })
            ->whereNull('checked_out_at')
            ->exists();

        if ($hasTimeConflict) {
            return redirect()
                ->route('visitation')
                ->withInput()
                ->withErrors([
                    'visit_time' => 'You already have another pending or approved appointment scheduled for the same date and time.'
                ]);
        }

        // Block same office only if there is already an active approved request for that office
        $hasSameOfficeApproved = Visitor::where('user_id', $user->id)
            ->where('assigned_office', $assignedOffice)
            ->where('status', 'approved')
            ->where(function ($query) {
                $query->where('completed', false)
                    ->orWhereNull('completed');
            })
            ->whereNull('checked_out_at')
            ->exists();

        if ($hasSameOfficeApproved) {
            return redirect()
                ->route('visitation')
                ->withInput()
                ->withErrors([
                    'office' => 'You already have an active approved appointment for this office. Please complete it before booking this office again.'
                ]);
        }

        $validatedData['attachment'] = $this->handleFileUpload($request);
        $validatedData['user_id'] = Auth::id();
        $validatedData['email'] = $user->email;
        $validatedData['phone_number'] = $user->phone_number;
        $validatedData['status'] = 'pending';
        $validatedData['completed'] = false;
        $validatedData['assigned_office'] = $assignedOffice;

        try {
            \App\Models\ActivityLog::create([
                'user_id' => Auth::id(),
                'title' => 'Submitted visitation request',
                'description' => $validatedData['building'] . ' - ' . $validatedData['office'],
            ]);

            $visitor = Visitor::create($validatedData);

            Mail::to($visitor->email)->send(new VisitationDetailsMail($visitor));

            return redirect()
                ->route('visitation')
                ->with('success', 'Your visitation request has been submitted successfully.');
        } catch (\Exception $e) {
            \Log::error('Error submitting visitation form: ' . $e->getMessage());

            return redirect()
                ->route('visitation')
                ->withInput()
                ->with('error', 'There was an error processing your visitation request. Please try again.');
        }
    }

    private function handleFileUpload(Request $request)
    {
        if ($request->hasFile('attachment')) {
            return $request->file('attachment')->store('attachments', 'public');
        }

        return null;
    }

    public function updateStatus(Request $request, $id)
    {
        $visitor = Visitor::findOrFail($id);
        $status = $request->input('status');
        $message = 'No action performed.';

        $formattedDate = $visitor->visit_date
            ? Carbon::parse($visitor->visit_date)->format('M d, Y')
            : 'N/A';

        $formattedTime = $visitor->visit_time
            ? Carbon::parse($visitor->visit_time)->format('g:i A')
            : 'N/A';

        if ($status === 'approved') {
            $referenceId = 'VISIT-' . strtoupper(Str::random(8));

            $visitor->update([
                'status' => 'approved',
                'reference_id' => $referenceId,
                'completed' => false,
            ]);

            $qrData = [
                'reference_id' => $visitor->reference_id,
                'name' => $visitor->first_name . ' ' . $visitor->last_name,
                'building' => $visitor->building,
                'office' => $visitor->office,
                'date' => $visitor->visit_date,
                'time' => $visitor->visit_time,
                'purpose' => $visitor->purpose,
            ];

            $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(
                QrCode::format('png')->size(200)->generate(json_encode($qrData))
            );

            $notificationMessage = "Your visitation request for {$formattedDate} at {$formattedTime} has been approved.";

            Notification::create([
                'user_id' => $visitor->user_id,
                'visitor_id' => $visitor->id,
                'title' => 'Visitation Approved',
                'message' => $notificationMessage,
                'reference_id' => $visitor->reference_id,
                'qr_code' => $qrCodeBase64,
                'is_read' => false,
                'is_popup_shown' => false,
            ]);

            try {
                Mail::to($visitor->email)->send(new VisitationApprovedMail($visitor));
                $message = 'Visitation approved and notification sent successfully.';
            } catch (\Exception $e) {
                \Log::error('Error sending approval email: ' . $e->getMessage());
                $message = 'Visitation approved but email failed.';
            }
        } elseif ($status === 'rejected') {
            $visitor->update([
                'status' => 'rejected'
            ]);

            $notificationMessage = "Your visitation request for {$formattedDate} at {$formattedTime} has been rejected.";

            Notification::create([
                'user_id' => $visitor->user_id,
                'visitor_id' => $visitor->id,
                'title' => 'Visitation Rejected',
                'message' => $notificationMessage,
                'reference_id' => $visitor->reference_id,
                'is_read' => false,
                'is_popup_shown' => false,
            ]);

            try {
                Mail::to($visitor->email)->send(new VisitationRejectedMail($visitor, $notificationMessage));
                $message = 'Visitation rejected and notification sent successfully.';
            } catch (\Exception $e) {
                \Log::error('Error sending rejection email: ' . $e->getMessage());
                $message = 'Visitation rejected but email failed.';
            }
        } elseif ($status === 'completed') {
            $visitor->update([
                'completed' => true
            ]);
            $message = 'Visitation marked as completed.';
        }

        return redirect()->back()->with(
            str_contains($message, 'approved') ? 'success' :
            (str_contains($message, 'rejected') ? 'warning' :
            (str_contains($message, 'completed') ? 'info' : 'error')),
            $message
        );
    }

    private function mapAssignedOffice(string $office): ?string
    {
        return match ($office) {
            'Incident Command System (ICS)' => 'ics',
            "Nurse's Office" => 'nurse',
            'Guidance Office' => 'guidance',
            "Registrar's Office (OUR)" => 'registrar',
            'Scholarship Office' => 'scholarship',
            'Office of the President' => 'president',
            'Vice President for Academic Office' => 'vp_academic',
            'Accounting Office' => 'accounting',
            'General Services Office (GSO)' => 'gso',
            'Library' => 'library',
            'IT Office' => 'it_office',
            'Graduate Studies Office' => 'graduate_studies',
            default => null,
        };
    }

    private function getUnavailableOfficeCodes(): array
    {
        return User::where('role', 'admin')
            ->whereNotNull('assigned_office')
            ->where('visitation_enabled', false)
            ->pluck('assigned_office')
            ->toArray();
    }

    private function getOfficeAvailabilityLabels(): array
    {
        return [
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
        ];
    }
}