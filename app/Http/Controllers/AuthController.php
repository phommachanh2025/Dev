<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        // Get company settings for logo and branding
        $settings = [];
        if (class_exists('\App\Models\Setting')) {
            $companySettings = \App\Models\Setting::whereIn('key', [
                'company_logo', 
                'company_name', 
                'company_tagline'
            ])->get()->keyBy('key');
            
            $settings['company_logo'] = $companySettings->get('company_logo')?->value;
            $settings['company_name'] = $companySettings->get('company_name')?->value ?? 'HRM Laos Management';
            $settings['company_tagline'] = $companySettings->get('company_tagline')?->value ?? 'ລະບົບຈັດການຊັບພະຍາກອນມະນຸດ';
        } else {
            $settings['company_name'] = 'HRM Laos Management';
            $settings['company_tagline'] = 'ລະບົບຈັດການຊັບພະຍາກອນມະນຸດ';
        }
        
        return view('auth.login', compact('settings'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Debug: ກວດສອບວ່າມີຜູ້ໃຊ້ບໍ່
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'User not found with this email.']);
        }

        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Account is deactivated.']);
        }

        // Check if account is locked
        if ($user->locked_until && $user->locked_until > now()) {
            $minutes = now()->diffInMinutes($user->locked_until);
            return back()->withErrors(['email' => t('Account is locked. Try again in :minutes minutes', ['minutes' => $minutes])]);
        }

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            // Increment failed login attempts
            $user->increment('failed_login_attempts');

            if ($user->failed_login_attempts >= 5) {
                $user->update(['locked_until' => now()->addMinutes(15)]);
                return back()->withErrors(['email' => t('Too many failed attempts. Account locked for 15 minutes')]);
            }

            return back()->withErrors(['email' => 'The provided credentials are incorrect.']);
        }

        // Reset failed attempts on successful password verification
        $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);

        // Check if 2FA is enabled
        if ($user->two_factor_enabled) {
            // Store user ID in session for 2FA challenge
            session([
                '2fa_user_id' => $user->id,
                '2fa_remember' => $request->boolean('remember')
            ]);

            return redirect()->route('two-factor.challenge');
        }

        // Login without 2FA
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Debug logging
        \Log::info('User logged in successfully', [
            'user_id' => $user->id,
            'email' => $user->email,
            'session_id' => session()->getId(),
            'ip' => $request->ip()
        ]);

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}