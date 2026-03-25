<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Update last login time
            $user = Auth::user();
            $user->last_login_at = now();
            $user->save();
            
            // Check if user has Traffic Hub access
            if (!$user->traffic_hub_access) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Vous n\'avez pas accès au système Traffic Hub.',
                ])->withInput();
            }
            
            return redirect()->intended('/traffic-hub/dashboard');
        }

        return back()->withErrors([
            'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
        ])->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        // Create user
        // All registrations via this form are now Traffic Hub users with 'user' role
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'phone' => $request->phone,
            'role' => 'user',
            'is_active' => true,
            'is_approved' => false, // Requires admin approval
            'avatar_initials' => strtoupper(substr($request->name, 0, 2)),
            'traffic_hub_access' => true,
            'fleet_access' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/traffic-hub/dashboard')->with('success', 'Compte Traffic Hub créé avec succès! En attente de validation par un administrateur.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
