<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function show()
    {
        $user = Auth::user();

        $activities = ActivityLog::where('user_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subHours(24))
            ->take(7)
            ->latest()
            ->get();

        return view('user.profile', compact('user', 'activities'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $fullName = trim($user->name ?? '');
        $nameParts = preg_split('/\s+/', $fullName);
        $currentLastName = count($nameParts) > 1 ? array_pop($nameParts) : '';
        $currentFirstName = implode(' ', $nameParts);

        $mergedFirstName = trim(
            $request->first_name !== null && $request->first_name !== ''
                ? $request->first_name
                : $currentFirstName
        );

        $mergedLastName = trim(
            $request->last_name !== null && $request->last_name !== ''
                ? $request->last_name
                : $currentLastName
        );

        $mergedEmail = trim(
            $request->email !== null && $request->email !== ''
                ? $request->email
                : $user->email
        );

        $mergedPhone = trim(
            $request->phone !== null && $request->phone !== ''
                ? $request->phone
                : ($user->phone_number ?? '')
        );

        $request->merge([
            'first_name' => $mergedFirstName,
            'last_name'  => $mergedLastName,
            'email'      => $mergedEmail,
            'phone'      => $mergedPhone,
        ]);

        $request->validate(
            [
                'first_name' => ['required', 'regex:/^[A-Za-z\s]+$/', 'max:255'],
                'last_name'  => ['required', 'regex:/^[A-Za-z\s]+$/', 'max:255'],
                'email'      => ['required', 'email', 'max:255'],
                'phone'      => ['nullable', 'regex:/^09\d{9}$/'],
                'avatar'     => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ],
            [
                'first_name.required' => 'First name is required.',
                'first_name.regex'    => 'First name must contain letters only.',
                'last_name.required'  => 'Last name is required.',
                'last_name.regex'     => 'Last name must contain letters only.',
                'email.required'      => 'Email is required.',
                'email.email'         => 'Please enter a valid email address.',
                'phone.regex'         => 'Phone number must be 11 digits and start with 09.',
                'avatar.image'        => 'The profile picture must be an image.',
                'avatar.mimes'        => 'The profile picture must be a JPG, JPEG, or PNG file.',
                'avatar.max'          => 'The profile picture must not exceed 2MB.',
            ]
        );

        $newFullName = trim($mergedFirstName . ' ' . $mergedLastName);

        $emailChanged = $mergedEmail !== $user->email;
        $phoneChanged = $mergedPhone !== ($user->phone_number ?? '');
        $nameChanged = $newFullName !== $user->name;
        $avatarChanged = $request->hasFile('avatar');

        if (!$emailChanged && !$phoneChanged && !$nameChanged && !$avatarChanged) {
            return back()->with('info', 'No changes were detected.');
        }

        if (!$emailChanged) {
            $changes = [];

            if ($nameChanged) {
                $user->name = $newFullName;
                $changes[] = 'Full Name';
            }

            if ($phoneChanged) {
                $user->phone_number = $mergedPhone;
                $changes[] = 'Phone Number';
            }

            if ($avatarChanged) {
                $destinationPath = public_path('storage/avatar');

                if (!is_dir($destinationPath)) {
                    mkdir($destinationPath, 0775, true);
                }

                if (!empty($user->avatar)) {
                    $oldFile = $destinationPath . '/' . $user->avatar;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }

                $filename = time() . '_' . uniqid() . '.' . $request->file('avatar')->getClientOriginalExtension();
                $request->file('avatar')->move($destinationPath, $filename);

                $user->avatar = $filename;
                $changes[] = 'Profile Picture';
            }

            $user->save();

            ActivityLog::create([
                'user_id' => $user->id,
                'title' => 'Updated profile information',
                'description' => implode(', ', $changes),
            ]);

            return redirect()
                ->route('profile.show')
                ->with('success', 'Profile updated successfully.');
        }

        // If email changed, require OTP
        $otp = rand(100000, 999999);

        $user->pending_name = $newFullName;
        $user->pending_email = $mergedEmail;
        $user->pending_phone_number = $mergedPhone;
        $user->profile_otp_code = $otp;
        $user->profile_otp_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        try {
            Mail::raw("Your profile update verification code is: {$otp}", function ($message) use ($user) {
                $message->to($user->pending_email ?: $user->email)
                    ->subject('PLV Profile Update Verification Code');
            });
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send verification code. Please try again.');
        }

        return redirect()
            ->route('profile.show')
            ->with('info', 'We sent a verification code to your new email to confirm the profile changes.')
            ->with('show_profile_otp_modal', true);
    }

    public function verifyProfileOtp(Request $request)
    {
        $request->validate(
            [
                'otp_code' => ['required', 'digits:6'],
            ],
            [
                'otp_code.required' => 'Please enter the verification code.',
                'otp_code.digits'   => 'The verification code must be exactly 6 digits.',
            ]
        );

        $user = Auth::user();

        if (!$user->profile_otp_code || !$user->profile_otp_expires_at) {
            return redirect()
                ->route('profile.show')
                ->with('error', 'No pending profile changes found.');
        }

        if (Carbon::now()->gt($user->profile_otp_expires_at)) {
            return redirect()
                ->route('profile.show')
                ->with('error', 'The verification code has expired.')
                ->with('show_profile_otp_modal', true);
        }

        if ($request->otp_code != $user->profile_otp_code) {
            return redirect()
                ->route('profile.show')
                ->with('error', 'Invalid verification code.')
                ->with('show_profile_otp_modal', true);
        }

        $changes = [];

        if ($user->pending_name && $user->pending_name !== $user->name) {
            $changes[] = 'Full Name';
            $user->name = $user->pending_name;
        }

        if ($user->pending_email && $user->pending_email !== $user->email) {
            $changes[] = 'Email';
            $user->email = $user->pending_email;
            $user->email_verified_at = now();
        }

        if ($user->pending_phone_number && $user->pending_phone_number !== $user->phone_number) {
            $changes[] = 'Phone Number';
            $user->phone_number = $user->pending_phone_number;
        }

        $user->pending_name = null;
        $user->pending_email = null;
        $user->pending_phone_number = null;
        $user->profile_otp_code = null;
        $user->profile_otp_expires_at = null;
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'title' => 'Updated profile information',
            'description' => implode(', ', $changes),
        ]);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Profile updated successfully.');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $destinationPath = public_path('storage/avatar');

        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0775, true);
        }

        if (!empty($user->avatar)) {
            $oldFile = $destinationPath . '/' . $user->avatar;
            if (file_exists($oldFile)) {
                unlink($oldFile);
            }
        }

        $filename = time() . '_' . uniqid() . '.' . $request->file('avatar')->getClientOriginalExtension();
        $request->file('avatar')->move($destinationPath, $filename);

        $user->avatar = $filename;
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'title' => 'Updated profile picture',
            'description' => 'Avatar changed',
        ]);

        return back()->with('success', 'Profile picture updated successfully!');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}