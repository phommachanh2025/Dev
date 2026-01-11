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

        // ລອງ authenticate
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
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

        return back()->withErrors([
            'email' => 'The provided credentials are incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}