<?php

namespace App\Http\Controllers;

use App\Http\Middleware\EnsureUserIsActive;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function home(Request $request, MaintenanceController $maintenance): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect($this->homeRouteFor($request->user()));
        }

        return $maintenance->pelaporan($request);
    }

    public function showLogin(): View
    {
        return view('pages.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'identity' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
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
            Log::warning('security.login_failed', [
                'identity' => Str::limit(strtolower($identity), 120, ''),
                'ip' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 200, ''),
            ]);

            return back()
                ->withInput($request->only('identity', 'remember'))
                ->withErrors(['identity' => 'Email/NIP atau kata sandi tidak valid.']);
        }

        if (! $user->is_active) {
            Log::warning('security.login_inactive_account', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 200, ''),
            ]);

            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Akun Anda sedang dinonaktifkan. Hubungi Waka Sarpras.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        EnsureUserIsActive::storeSessionFingerprint($request, $user);

        activity('Autentikasi')
            ->causedBy($user)
            ->performedOn($user)
            ->event('login')
            ->log($user->name.' masuk ke sistem ('.$user->primaryRoleLabel().')');

        return redirect()->intended($this->homeRouteFor($user));
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            activity('Autentikasi')
                ->causedBy($user)
                ->performedOn($user)
                ->event('logout')
                ->log($user->name.' keluar dari sistem ('.$user->primaryRoleLabel().')');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function homeRouteFor(User $user): string
    {
        if ($user->hasRole('teknisi')) {
            return route('teknisi.dashboard');
        }

        if ($user->hasRole('kepala_sekolah')) {
            return route('pimpinan.dashboard');
        }

        return route('dashboard');
    }
}
