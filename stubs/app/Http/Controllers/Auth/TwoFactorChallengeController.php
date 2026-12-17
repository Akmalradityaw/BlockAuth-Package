<?php

namespace App\Http\Controllers\Auth;

use App\Events\Auth\UserLoggedIn;
use App\Events\Auth\UserLoginFailed;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\TwoFactorAuthenticator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorChallengeController extends Controller
{
    /**
     * Tampilkan halaman verifikasi tantangan 2FA saat login.
     */
    public function create(Request $request): Response|\Illuminate\Http\RedirectResponse
    {
        if (! $request->session()->has('login.2fa.user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/TwoFactorChallenge');
    }

    /**
     * Verifikasi kode TOTP atau kode pemulihan darurat.
     */
    public function store(Request $request)
    {
        if (! $request->session()->has('login.2fa.user_id')) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($request->session()->get('login.2fa.user_id'));
        $remember = (bool) $request->session()->get('login.2fa.remember', false);

        // Opsi 1: Verifikasi via TOTP 6-digit code
        if ($request->filled('code')) {
            $code = trim($request->code);

            if (! TwoFactorAuthenticator::verifyCode($user->two_factor_secret, $code)) {
                event(new UserLoginFailed(reason: '2fa_totp', userId: $user->id));

                throw ValidationException::withMessages([
                    'code' => ['Kode autentikasi tidak valid atau telah kedaluwarsa.'],
                ]);
            }

            Auth::login($user, $remember);
            $request->session()->forget(['login.2fa.user_id', 'login.2fa.remember']);
            $request->session()->regenerate();

            event(new UserLoggedIn(userId: $user->id, method: 'totp'));

            return redirect()->intended(route('dashboard'))->with('success', 'Verifikasi 2FA berhasil. Selamat datang kembali!');
        }

        // Opsi 2: Verifikasi via Recovery Code
        if ($request->filled('recovery_code')) {
            $recoveryInput = strtoupper(trim($request->recovery_code));
            $codes = $user->two_factor_recovery_codes ?? [];

            $foundIndex = array_search($recoveryInput, $codes, true);

            if ($foundIndex === false) {
                event(new UserLoginFailed(reason: '2fa_recovery', userId: $user->id));

                throw ValidationException::withMessages([
                    'recovery_code' => ['Kode pemulihan darurat tidak valid.'],
                ]);
            }

            // Hapus kode yang telah dipakai agar tidak bisa digunakan lagi
            unset($codes[$foundIndex]);
            $user->two_factor_recovery_codes = array_values($codes);
            $user->save();

            Auth::login($user, $remember);
            $request->session()->forget(['login.2fa.user_id', 'login.2fa.remember']);
            $request->session()->regenerate();

            event(new UserLoggedIn(userId: $user->id, method: 'recovery_code'));

            return redirect()->intended(route('dashboard'))->with(
                'info',
                'Anda berhasil masuk menggunakan kode pemulihan darurat. Sisa kode pemulihan: ' . count($codes) . '.'
            );
        }

        throw ValidationException::withMessages([
            'code' => ['Harap masukkan kode autentikasi atau kode pemulihan darurat.'],
        ]);
    }
}

