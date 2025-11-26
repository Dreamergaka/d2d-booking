<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * REGISTER: create account lang, HINDI auto-login.
     * Pagkatapos mag-register, ire-redirect sa login page.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|string|min:6|confirmed',
            'phone'        => 'required|string|max:20',
            'role'         => 'required|in:passenger,driver',
            'vehicle_type' => 'nullable|string|max:255',
            'plate_number' => 'nullable|string|max:255',
        ]);

        $data = $request->only('name', 'email', 'phone', 'role', 'vehicle_type', 'plate_number');
        $data['password'] = Hash::make($request->password);

        // kung passenger, tanggalin vehicle fields
        if ($data['role'] === 'passenger') {
            $data['vehicle_type'] = null;
            $data['plate_number'] = null;
        }

        User::create($data);

        // ✅ HINDI na tayo mag Auth::login()
        // ✅ punta muna sa login page na may success message
        return redirect()
            ->route('login')
            ->with('success', 'Account created successfully. Please log in.');
    }

    /**
     * LOGIN: dito pa lang siya auto-redirect to dashboard based on role.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            return $this->redirectByRole($user);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Redirect user based on role AFTER LOGIN.
     */
    protected function redirectByRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'driver') {
            return redirect()->route('driver.dashboard');
        }

        // default passenger
        return redirect()->route('passenger.dashboard');
    }
}
