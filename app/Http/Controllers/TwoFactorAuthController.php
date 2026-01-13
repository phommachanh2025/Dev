<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Hash;

class TwoFactorAuthController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Show 2FA setup page
     */
    public function show()
    {
        $user = auth()->user();

        if ($user->two_factor_enabled) {
            return redirect()->route('profile.edit')->with('info', t('Two-factor authentication is already enabled'));
        }

        // Generate new secret
        $secret = $this->google2fa->generateSecretKey();

        // Generate QR code URL
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        // Store secret temporarily in session
        session(['2fa_secret' => $secret]);

        return view('auth.two-factor.setup', compact('qrCodeUrl', 'secret'));
    }

    /**
     * Enable 2FA after verification
     */
    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
            'password' => 'required|string',
        ]);

        $user = auth()->user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => t('The provided password is incorrect')]);
        }

        $secret = session('2fa_secret');

        if (!$secret) {
            return back()->withErrors(['code' => t('Session expired. Please try again')]);
        }

        // Verify the code
        $valid = $this->google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => t('The verification code is invalid')]);
        }

        // Generate recovery codes
        $recoveryCodes = $this->generateRecoveryCodes();

        // Enable 2FA
        $user->update([
            'two_factor_enabled' => true,
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => now(),
        ]);

        // Clear session
        session()->forget('2fa_secret');

        return redirect()->route('two-factor.recovery-codes')
            ->with('success', t('Two-factor authentication has been enabled'));
    }

    /**
     * Show recovery codes
     */
    public function showRecoveryCodes()
    {
        $user = auth()->user();

        if (!$user->two_factor_enabled) {
            return redirect()->route('profile.edit');
        }

        $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);

        return view('auth.two-factor.recovery-codes', compact('recoveryCodes'));
    }

    /**
     * Regenerate recovery codes
     */
    public function regenerateRecoveryCodes(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = auth()->user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => t('The provided password is incorrect')]);
        }

        // Generate new recovery codes
        $recoveryCodes = $this->generateRecoveryCodes();

        $user->update([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);

        return redirect()->route('two-factor.recovery-codes')
            ->with('success', t('Recovery codes have been regenerated'));
    }

    /**
     * Disable 2FA
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = auth()->user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => t('The provided password is incorrect')]);
        }

        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        return redirect()->route('profile.edit')
            ->with('success', t('Two-factor authentication has been disabled'));
    }

    /**
     * Show 2FA challenge page
     */
    public function challenge()
    {
        if (!session('2fa_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor.challenge');
    }

    /**
     * Verify 2FA code
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $userId = session('2fa_user_id');

        if (!$userId) {
            return redirect()->route('login')->withErrors(['code' => t('Session expired')]);
        }

        $user = \App\Models\User::find($userId);

        if (!$user || !$user->two_factor_enabled) {
            return redirect()->route('login')->withErrors(['code' => t('Invalid request')]);
        }

        $code = $request->code;

        // Check if it's a recovery code
        if (strlen($code) === 10 && ctype_alnum($code)) {
            return $this->verifyRecoveryCode($user, $code);
        }

        // Verify 2FA code
        $secret = decrypt($user->two_factor_secret);
        $valid = $this->google2fa->verifyKey($secret, $code, 2); // 2 window for time drift

        if (!$valid) {
            // Increment failed attempts
            $user->increment('failed_login_attempts');

            if ($user->failed_login_attempts >= 5) {
                $user->update(['locked_until' => now()->addMinutes(15)]);
                return back()->withErrors(['code' => t('Too many failed attempts. Account locked for 15 minutes')]);
            }

            return back()->withErrors(['code' => t('The verification code is invalid')]);
        }

        // Reset failed attempts
        $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);

        // Complete login
        auth()->login($user, session('2fa_remember'));
        session()->forget(['2fa_user_id', '2fa_remember']);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Verify recovery code
     */
    protected function verifyRecoveryCode($user, $code)
    {
        $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);

        if (!in_array($code, $recoveryCodes)) {
            return back()->withErrors(['code' => t('The recovery code is invalid')]);
        }

        // Remove used recovery code
        $recoveryCodes = array_diff($recoveryCodes, [$code]);
        $user->update([
            'two_factor_recovery_codes' => encrypt(json_encode(array_values($recoveryCodes))),
        ]);

        // Reset failed attempts
        $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);

        // Complete login
        auth()->login($user, session('2fa_remember'));
        session()->forget(['2fa_user_id', '2fa_remember']);

        return redirect()->intended(route('dashboard'))
            ->with('warning', t('You have :count recovery codes remaining', ['count' => count($recoveryCodes)]));
    }

    /**
     * Generate recovery codes
     */
    protected function generateRecoveryCodes($count = 8)
    {
        $codes = [];

        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(substr(str_replace(['/', '+', '='], '', base64_encode(random_bytes(8))), 0, 10));
        }

        return $codes;
    }
}
