<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember', 'selected_role'))
                ->withErrors([
                    'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
                ]);
        }

        $user = Auth::user();

        if ($user->status_akun === 'DITANGGUHKAN') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Akun Anda sedang ditangguhkan oleh Administrator.',
                ]);
        }

        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:PEMILIK,PENGASUH'],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'min:9', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'terms' => ['accepted'],
        ], [
            'role.required' => 'Silakan pilih peran Anda terlebih dahulu.',
            'role.in' => 'Peran yang dipilih tidak valid.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.min' => 'Nomor WhatsApp terlalu pendek.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'terms.accepted' => 'Anda harus menyetujui Ketentuan Layanan & Kebijakan Privasi.',
        ]);

        // Normalisasi nomor HP dari input (+62 / 812-3456-7890 -> 081234567890)
        $cleanPhone = preg_replace('/[^0-9]/', '', $validated['no_hp']);
        if (str_starts_with($cleanPhone, '62')) {
            $cleanPhone = '0' . substr($cleanPhone, 2);
        } elseif (!str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '0' . $cleanPhone;
        }

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $cleanPhone,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status_akun' => 'AKTIF',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', 'Selamat datang di PetPals, ' . $user->nama . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'ADMIN' => redirect()->route('admin.dashboard'),
            'PENGASUH' => redirect()->route('pengasuh.dashboard'),
            default => redirect()->route('pemilik.dashboard'),
        };
    }
}