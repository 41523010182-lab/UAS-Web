<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PasswordOtp;
use App\Mail\ForgotPasswordMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // tampil halaman input email
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // KIRIM OTP (bukan link)
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        $otp = rand(100000, 999999);

        PasswordOtp::updateOrCreate(
            ['email' => $user->email],
            [
                'otp' => $otp,
                'expired_at' => Carbon::now()->addMinutes(5)
            ]
        );

        Mail::to($user->email)->send(
            new ForgotPasswordMail($user, $otp)
        );

        return redirect()
            ->route('password.verify')
            ->with('email', $user->email)
            ->with('success', 'OTP telah dikirim ke email kamu');
    }

    // halaman input OTP
    public function showVerifyForm()
    {
        $email = session('email');
        
        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Silakan masukkan email terlebih dahulu']);
        }
        
        return view('auth.verify-otp', compact('email'));
    }

    // verifikasi OTP
    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $otpData = PasswordOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$otpData) {
            return back()
                ->withInput(['email' => $request->email])
                ->with('email', $request->email)
                ->withErrors(['otp' => 'OTP salah']);
        }

        if (Carbon::now()->gt($otpData->expired_at)) {
            return back()
                ->withInput(['email' => $request->email])
                ->with('email', $request->email)
                ->withErrors(['otp' => 'OTP sudah kedaluwarsa']);
        }

        // OTP valid → lanjut
        $otpData->delete();

        // Login user dan redirect ke dashboard
        $user = User::where('email', $request->email)->first();
        auth()->login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Verifikasi OTP berhasil. Selamat datang!');
    }

    public function showSuccessPage()
    {
        return view('auth.password-success');
    }
}
