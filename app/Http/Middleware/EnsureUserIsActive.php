<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public const SESSION_FP_KEY = '_simas_auth_fp';

    public static function passwordFingerprint(User $user): string
    {
        return hash_hmac('sha256', (string) $user->getAuthPassword(), (string) config('app.key'));
    }

    public static function storeSessionFingerprint(Request $request, User $user): void
    {
        if (! $request->hasSession()) {
            return;
        }

        $request->session()->put(self::SESSION_FP_KEY, [
            'uid' => $user->id,
            'ph' => self::passwordFingerprint($user),
        ]);
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (! $user->is_active) {
            return $this->forceLogout($request, 'Akun Anda sedang dinonaktifkan. Hubungi Waka Sarpras.');
        }

        if ($request->hasSession()) {
            $stored = $request->session()->get(self::SESSION_FP_KEY);
            $currentHash = self::passwordFingerprint($user);

            if (is_array($stored) && ($stored['uid'] ?? null) === $user->id) {
                $storedHash = (string) ($stored['ph'] ?? '');
                if ($storedHash === '' || ! hash_equals($currentHash, $storedHash)) {
                    return $this->forceLogout($request, 'Kata sandi akun telah diperbarui. Silakan masuk kembali.');
                }
            } else {
                self::storeSessionFingerprint($request, $user);
            }
        }

        return $next($request);
    }

    private function forceLogout(Request $request, string $message): Response
    {
        Auth::guard('web')->logout();

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 403);
        }

        return redirect()
            ->route('login')
            ->withErrors(['identity' => $message]);
    }
}
