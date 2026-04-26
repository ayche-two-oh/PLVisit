<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\LoginHistory;
use App\Models\Notification;
use App\Models\EmergencyRoute;

class UserController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'loginemail' => ['required', 'email'],
                'loginpassword' => ['required'],
            ],
            [
                'loginemail.required' => 'Please enter your email address.',
                'loginemail.email' => 'Please enter a valid email address.',
                'loginpassword.required' => 'Please enter your password.',
            ]
        );

        if (Auth::attempt([
            'email' => $credentials['loginemail'],
            'password' => $credentials['loginpassword']
        ])) {
            $request->session()->regenerate();

            $user = Auth::user();

            LoginHistory::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'device' => $this->getDeviceInfo($request->userAgent()),
                'ip_address' => $request->ip(),
                'status' => 'success',
                'logged_in_at' => now(),
            ]);

            // Show visitation status popup only for regular users
            if (!in_array($user->role, ['admin', 'security_guard'])) {
                $popupNotification = Notification::where('user_id', $user->id)
                    ->whereIn('title', ['Visitation Approved', 'Visitation Rejected'])
                    ->where('is_popup_shown', false)
                    ->latest()
                    ->first();

                if ($popupNotification) {
                    $cleanMessage = $popupNotification->message;

                    if ($popupNotification->visitor_id) {
                        $visitor = \App\Models\Visitor::find($popupNotification->visitor_id);

                        if ($visitor) {
                            $formattedDate = $visitor->visit_date
                                ? \Carbon\Carbon::parse($visitor->visit_date)->format('M d, Y')
                                : 'N/A';

                            $formattedTime = $visitor->visit_time
                                ? \Carbon\Carbon::parse($visitor->visit_time)->format('g:i A')
                                : 'N/A';

                            $cleanMessage = $popupNotification->title === 'Visitation Approved'
                                ? "Your visitation request for {$formattedDate} at {$formattedTime} has been approved."
                                : "Your visitation request for {$formattedDate} at {$formattedTime} has been rejected.";
                        }
                    }

                    session()->flash('visitation_popup', [
                        'icon' => $popupNotification->title === 'Visitation Approved' ? 'success' : 'error',
                        'title' => $popupNotification->title,
                        'text' => $cleanMessage,
                    ]);

                    $popupNotification->is_popup_shown = true;
                    $popupNotification->save();
                }
            }

            return match ($user->role) {
                'admin' => $user->is_core_admin
                    ? redirect()
                        ->route('admin.dashboard')
                        ->with('success', 'Welcome back, Super Admin!')
                    : redirect()
                        ->route('admin.dashboard')
                        ->with('success', 'Welcome back, Admin!'),

                'security_guard' => redirect()
                    ->route('security.guard')
                    ->with('success', 'Welcome back, Security Guard!'),

                default => redirect()
                    ->route('home')
                    ->with('success', 'Logged in successfully!'),
            };
        }

        $user = User::where('email', $credentials['loginemail'])->first();

        LoginHistory::create([
            'user_id' => optional($user)->id,
            'email' => $credentials['loginemail'],
            'device' => $this->getDeviceInfo($request->userAgent()),
            'ip_address' => $request->ip(),
            'status' => 'failed',
            'logged_in_at' => now(),
        ]);

        return back()
            ->withInput($request->only('loginemail', 'remember'))
            ->with('error', 'Invalid email or password.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out successfully.');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate(
            [
                'first_name' => ['required', 'regex:/^[A-Za-z\s]+$/', 'max:255'],
                'last_name' => ['required', 'regex:/^[A-Za-z\s]+$/', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'phone_number' => ['required', 'regex:/^\d{11}$/', 'unique:users,phone_number'],
                'password' => ['required', 'string', 'min:8', 'max:20'],
            ],
            [
                'first_name.required' => 'Please enter your first name.',
                'first_name.regex' => 'First name must contain letters only.',
                'last_name.required' => 'Please enter your last name.',
                'last_name.regex' => 'Last name must contain letters only.',

                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email is already registered.',

                'phone_number.required' => 'Please enter your phone number.',
                'phone_number.regex' => 'Phone number must be exactly 11 digits.',
                'phone_number.unique' => 'This phone number is already registered.',

                'password.required' => 'Please enter your password.',
                'password.min' => 'Password must be at least 8 characters.',
                'password.max' => 'Password must not exceed 20 characters.',
            ]
        );

        $otp = rand(100000, 999999);

        $user = User::create([
            'name' => trim($validated['first_name'] . ' ' . $validated['last_name']),
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => bcrypt($validated['password']),
            'otp_code' => $otp,
            'is_verified' => false,
        ]);

        session(['email' => $user->email]);

        try {
            Mail::raw("Your PLV verification code is: {$otp}", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('PLV Account Verification Code');
            });
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Failed to send verification email. Please try again.');
        }

        return redirect()
            ->route('user.verify.show')
            ->with('info', 'A verification code has been sent to your email.');
    }

    public function showVerifyForm()
    {
        $email = session('email');

        if (!$email) {
            return redirect()
                ->route('login')
                ->with('warning', 'Session expired. Please log in or register again.');
        }

        $resendAvailableAt = session('otp_resend_available_at');
        $remainingSeconds = 0;

        if ($resendAvailableAt) {
            $remainingSeconds = max(0, (int) now()->diffInSeconds(Carbon::parse($resendAvailableAt), false));
        }

        return view('auth.verify-email', compact('email', 'remainingSeconds'));
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(
            [
                'otp_code' => 'required|digits:6',
            ],
            [
                'otp_code.required' => 'Please enter the verification code.',
                'otp_code.digits' => 'The verification code must be exactly 6 digits.',
            ]
        );

        $email = session('email');
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()
                ->route('user.verify.show')
                ->with('warning', 'Session expired. Please register again.');
        }

        if ($user->otp_code == $request->otp_code) {
            $user->is_verified = true;
            $user->otp_code = null;
            $user->email_verified_at = now();
            $user->save();

            session()->forget('email');

            return redirect()
                ->route('login')
                ->with('success', 'Your account has been verified! You can now log in.');
        }

        return back()->with('error', 'Invalid OTP. Please try again.');
    }

    public function resendOtp(Request $request)
    {
        $request->validate(
            [
                'email' => ['required', 'email'],
            ],
            [
                'email.required' => 'Email is required.',
                'email.email' => 'Please enter a valid email address.',
            ]
        );

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        $nextResendAt = session('otp_resend_available_at');

        if ($nextResendAt && now()->lt(Carbon::parse($nextResendAt))) {
            $secondsLeft = (int) now()->diffInSeconds(Carbon::parse($nextResendAt), false);

            return back()->with('error', "Please wait {$secondsLeft} seconds before requesting another OTP.");
        }

        $user->otp_code = rand(100000, 999999);
        $user->save();

        try {
            Mail::raw("Your new PLV verification code is: {$user->otp_code}", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('PLV Account Verification Code (Resent)');
            });
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to resend verification email. Please try again.');
        }

        session([
            'otp_resend_available_at' => now()->addSeconds(30)->toDateTimeString(),
        ]);

        return back()->with('info', 'A new verification code has been sent to your email.');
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

    public function emergencyRoutes()
    {
        $routes = EmergencyRoute::orderBy('building')
            ->orderByRaw("
                CASE floor
                    WHEN 'Ground' THEN 1
                    WHEN '1st' THEN 2
                    WHEN '2nd' THEN 3
                    WHEN '3rd' THEN 4
                    WHEN '4th' THEN 5
                    WHEN '5th' THEN 6
                    WHEN '6th' THEN 7
                    ELSE 99
                END
            ")
            ->get();

        $groupedRoutes = $routes->groupBy('building')->map(function ($items, $building) {
            return [
                'title' => $building,
                'floors' => $items->map(function ($route) {
                    return [
                        'label' => $route->floor,
                        'file' => asset('storage/' . $route->image),
                    ];
                })->values(),
            ];
        });

        return view('user.emergency', [
            'emergencyRoutes' => $groupedRoutes->values(),
        ]);
    }
}