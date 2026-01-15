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

        // OTP valid → lanjut ke halaman reset password
        // Hapus OTP setelah verifikasi berhasil
        $otpData->delete();

        // Redirect ke halaman reset password
        return redirect()->route('password.reset')
            ->with('email', $request->email)
            ->with('success', 'OTP terverifikasi. Silakan buat password baru.');
    }

    // Tampilkan halaman reset password
    public function showResetForm()
    {
        $email = session('email');
        
        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Silakan mulai dari awal proses reset password']);
        }
        
        return view('auth.reset-password', compact('email'));
    }

    // Proses reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Update password
        $user = User::where('email', $request->email)->first();
        $user->hashed_password = bcrypt($request->password);
        $user->save();

        // Redirect ke login dengan pesan sukses
        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah! Silakan login dengan password baru.');
    }

    public function showSuccessPage()
    {
        return view('auth.password-success');
    }
}
