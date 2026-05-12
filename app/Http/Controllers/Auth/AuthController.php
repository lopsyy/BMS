<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    // ==========================================
    // 1. REGISTRATION (Verified via ZeroBounce)
    // ==========================================
    public function store(Request $request)
    {
        // 1. Basic Form Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // ==========================================
        // 🚨 ZEROBOUNCE EMAIL VERIFICATION
        // ==========================================
        try {
            // Get your key from .env (ZEROBOUNCE_API_KEY)
            $apiKey = env('ZEROBOUNCE_API_KEY'); 
            
            $response = Http::withoutVerifying()
                            ->timeout(5)
                            ->get("https://api.zerobounce.net/v2/validate", [
                                'api_key' => $apiKey,
                                'email'   => $request->email,
                                'ip_address' => $request->ip() // Optional but recommended
                            ]);

            if ($response->successful()) {
                $data = $response->json();

                // ZeroBounce returns 'valid' if the email is 100% real.
                // We block anything else (invalid, disposable, spamtrap, etc.)
                if (isset($data['status']) && $data['status'] !== 'valid') {
                    return back()->withErrors([
                        'email' => 'Mali ang email mo boi! Please use a real and active email address.'
                    ])->withInput(); 
                }
            }
        } catch (\Exception $e) {
           
            \Log::error("ZeroBounce API Error: " . $e->getMessage());
        }
       
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
        ]);

        return redirect('/login')->with('success', 'MAY ACCOUNT KA NA BOI. Please log in.');
    }

    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email'); 
    }

   
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }

    public function resetPasswordCustom(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'bday' => 'required|date',
            'sitio' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || $user->bday !== $request->bday || strtolower($user->sitio) !== strtolower($request->sitio)) {
            return back()->withErrors([
                'error' => 'Verification failed! The Email, Birthday, or Sitio does not match our records.'
            ])->withInput($request->only('email', 'bday', 'sitio')); 
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')->with('success', 'Password reset successfully! You may now log in.');
    }
}