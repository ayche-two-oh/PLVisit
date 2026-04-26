<?php

namespace App\Http\Controllers;

use App\Models\LoginHistory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SecurityController extends Controller
{
    public function view()
    {
        $user = Auth::user();

        $loginHistories = LoginHistory::where('user_id', $user->id)
            ->latest('logged_in_at')
            ->paginate(5);

        return view('user.security', compact('loginHistories'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate(
            [
                'current_password' => ['required'],
                'password' => ['required', 'string', 'min:8', 'max:20', 'confirmed'],
            ],
            [
                'current_password.required' => 'Current password is required.',
                'password.required' => 'New password is required.',
                'password.min' => 'New password must be at least 8 characters.',
                'password.max' => 'New password must not exceed 20 characters.',
                'password.confirmed' => 'Confirm new password must match the new password.',
            ]
        );

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Current password does not match your account.',
                ])
                ->withInput();
        }

        if ($request->current_password === $request->password) {
            return back()
                ->withErrors([
                    'password' => 'New password must be different from your current password.',
                ])
                ->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        ActivityLog::create([
            'user_id' => $user->id,
            'title' => 'Changed password',
            'description' => 'Account password updated',
        ]);

        LoginHistory::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'device' => $this->getDeviceInfo($request->userAgent()),
            'ip_address' => $request->ip(),
            'status' => 'password_changed',
            'logged_in_at' => now(),
        ]);

        return back()->with('success', 'Your password has been successfully updated.');
    }

    public function checkCurrentPassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
        ]);

        $user = Auth::user();

        return response()->json([
            'valid' => Hash::check($request->current_password, $user->password),
        ]);
    }

    private function getDeviceInfo(?string $userAgent): string
    {
        $userAgent = $userAgent ?? '';

        $browser = 'Unknown Browser';
        $device = 'Unknown Device';

        if (stripos($userAgent, 'Chrome') !== false && stripos($userAgent, 'Edg') === false) {
            $browser = 'Chrome';
        } elseif (stripos($userAgent, 'Safari') !== false && stripos($userAgent, 'Chrome') === false) {
            $browser = 'Safari';
        } elseif (stripos($userAgent, 'Firefox') !== false) {
            $browser = 'Firefox';
        } elseif (stripos($userAgent, 'Edg') !== false) {
            $browser = 'Edge';
        }

        if (stripos($userAgent, 'iPhone') !== false) {
            $device = 'iPhone';
        } elseif (stripos($userAgent, 'Android') !== false) {
            $device = 'Android Device';
        } elseif (stripos($userAgent, 'Macintosh') !== false) {
            $device = 'MacBook / Mac';
        } elseif (stripos($userAgent, 'Windows') !== false) {
            $device = 'Windows PC';
        }

        return $device . ' - ' . $browser;
    }
}