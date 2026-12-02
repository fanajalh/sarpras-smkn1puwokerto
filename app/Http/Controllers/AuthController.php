<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Email atau NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identity = trim($validated['identity']);

        $user = User::query()
            ->where('email', $identity)
            ->orWhere('nip', $identity)
            ->orWhere('username', $identity)
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withInput($request->only('identity', 'remember'))
                ->withErrors(['identity' => 'Email/NIP atau kata sandi tidak valid.']);
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Akun Anda sedang dinonaktifkan. Hubungi Waka Sarpras.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended($this->homeRouteFor($user));
    }

    public function showRegister(): View
    {
        $departments = Department::query()->where('is_active', true)->orderBy('name')->get();

        return view('pages.register', compact('departments'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => Str::before($validated['email'], '@').'-'.Str::lower(Str::random(4)),
            'department_id' => $validated['department_id'] ?? null,
            'password' => $validated['password'],
            'is_active' => true,
        ]);

        $user->assignRole('pelapor');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pelaporan')->with('success', 'Akun berhasil dibuat. Selamat datang di SIMAS Sekolah.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function showForgotPassword(): View
    {
        return view('pages.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(['email' => $validated['email']]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Tautan atur ulang kata sandi telah dikirim ke email Anda (cek log mail pada mode lokal).');
        }

        return back()->withErrors(['email' => 'Email tidak ditemukan atau gagal mengirim tautan reset.']);
    }

    public function showResetPassword(Request $request, ?string $token = null): View
    {
        return view('pages.reset-password', [
            'token' => $token ?? $request->query('token', ''),
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset(
            [
                'email' => $validated['email'],
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Token reset tidak valid atau sudah kedaluwarsa.']);
    }

    public function homeRouteFor(User $user): string
    {
        if ($user->hasRole('teknisi')) {
            return route('teknisi.dashboard');
        }

        if ($user->hasRole('kepala_sekolah')) {
            return route('pimpinan.dashboard');
        }

        if ($user->hasRole('pelapor')) {
            return route('pelaporan');
        }

        return route('dashboard');
    }
}
