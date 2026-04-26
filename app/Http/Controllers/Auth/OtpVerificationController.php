<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class OtpVerificationController extends Controller
{
    public function showVerifyForm(Request $request)
    {
        return view('auth.verify-email', ['email' => session('email')]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp_code' => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)
                    ->where('otp_code', $request->otp_code)
                    ->first();

        if (!$user) {
            return back()->withErrors(['otp_code' => 'Invalid verification code.']);
        }

        $user->update([
            'is_verified' => true,
            'otp_code' => null,
        ]);

        Auth::login($user);

        return redirect('/home')->with('message', 'Account verified successfully!');
    }
}
