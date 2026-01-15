<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi dasar
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
        ], [
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Username/Password incorrect',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validasi domain email
        $email = $request->email;
        $allowedDomains = ['gmail.com', 'yahoo.com', 'outlook.com'];
        $emailParts = explode('@', $email);
        
        if (count($emailParts) === 2) {
            $domain = strtolower($emailParts[1]);
            
            if (!in_array($domain, $allowedDomains)) {
                return redirect()->back()
                    ->withErrors(['email' => 'Username/Password incorrect'])
                    ->withInput();
            }
        } else {
            return redirect()->back()
                ->withErrors(['email' => 'Username/Password incorrect'])
                ->withInput();
        }

        // Cek apakah email sudah terdaftar
        if (User::where('email', $email)->exists()) {
            return redirect()->back()
                ->withErrors(['email' => 'Email sudah terdaftar'])
                ->withInput();
        }

        // Buat user baru
        try {
            User::create([
                'email' => $email,
                'hashed_password' => Hash::make($request->password),
                'status' => 'active',
            ]);

            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat registrasi: ' . $e->getMessage()])
                ->withInput();
        }
    }
}