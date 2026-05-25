<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // ==========================================
    // AUTHENTICATION FORMS
    // ==========================================

    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function otpForm()
    {
        return view('auth.verify_otp');
    }

    // ==========================================
    // CORE AUTHENTICATION PROCESS
    // ==========================================

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only(['email', 'password']))) {
            /** @var User $user */
            $user = Auth::user();

            if (!$user->is_verified) {
                Auth::logout();
                return redirect('/verifikasi-otp')->with('error', 'Silakan verifikasi OTP terlebih dahulu');
            }

            if ($user->role === 'admin') {
                return redirect('/admin/dashboard');
            }

            return redirect('/');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $otp = rand(100000, 999999);

        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'otp'            => $otp,
            'otp_expired_at' => now()->addMinutes(5),
            'is_verified'    => false,
        ]);

        try {
            Mail::to($user->email)->send(new OtpMail($otp));
        } catch (Exception $e) {
            return back()->with('error', 'Gagal kirim email OTP');
        }

        Auth::login($user);

        return redirect('/verifikasi-otp')->with('success', 'Kode OTP telah dikirim ke email Anda');
    }

    public function verifikasiOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login dulu');
        }
        if (!$user->otp) {
            return back()->with('error', 'OTP tidak ditemukan');
        }
        if ((string) $request->otp !== (string) $user->otp) {
            return back()->with('error', 'OTP salah');
        }
        if (now()->gt($user->otp_expired_at)) {
            return back()->with('error', 'OTP sudah expired');
        }

        $user->update([
            'is_verified'    => true,
            'otp'            => null,
            'otp_expired_at' => null,
        ]);

        Auth::logout();

        return redirect('/login')->with('success', 'Verifikasi berhasil, silakan login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Berhasil logout');
    }

    // ==========================================
    // USER PROFILE MANAGEMENT
    // ==========================================

    public function profile()
    {
        return view('pages.profile');
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    // ==========================================
    // ADMIN - USER MANAGEMENT
    // ==========================================

    public function indexUser()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:user,admin',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'User berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == Auth::id()) {
            return back()->with('error', 'Tidak bisa hapus akun sendiri');
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus');
    }
}