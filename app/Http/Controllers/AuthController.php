<?php

namespace App\Http\Controllers;

use App\Models\Caretaker;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    public function showRegister(Request $request): View
    {
        $roleParam = strtoupper((string) $request->query('role', 'PEMILIK'));
        $defaultRole = in_array($roleParam, ['PEMILIK', 'PENGASUH'], true) ? $roleParam : 'PEMILIK';

        return view('auth.register', compact('defaultRole'));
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

        $user = DB::transaction(function () use ($validated, $cleanPhone) {
            $newUser = User::create([
                'nama' => $validated['nama'],
                'email' => $validated['email'],
                'no_hp' => $cleanPhone,
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'status_akun' => 'AKTIF',
            ]);

            if ($newUser->role === 'PENGASUH') {
                Caretaker::create([
                    'user_id' => $newUser->id,
                    'bio' => 'Hunian rumahan sejuk 100% bebas kandang di Bandung dengan laporan foto dan video harian via WhatsApp.',
                    'deskripsi' => 'Hunian rumahan sejuk 100% bebas kandang di Bandung dengan laporan foto dan video harian via WhatsApp.',
                    'alamat' => 'Alamat lengkap belum diatur',
                    'kota' => 'Kota Bandung',
                    'kecamatan' => 'Dago & Coblong',
                    'tarif_harian' => 85000,
                    'kapasitas_maks' => 3,
                    'fasilitas' => 'Bebas Kandang 24J, Update WA Harian',
                    'hewan_diterima' => 'Kucing & Anjing',
                    'jenis_layanan' => 'DAYCARE,MENGINAP',
                    'status_verifikasi' => 'MENUNGGU',
                    'rating_rata' => 5.00,
                ]);
            }

            return $newUser;
        });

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