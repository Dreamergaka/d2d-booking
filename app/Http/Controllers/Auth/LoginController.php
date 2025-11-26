<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirebaseAuthService;

class LoginController extends Controller
{
    protected $firebaseAuthService;

    public function __construct(FirebaseAuthService $firebaseAuthService)
    {
        $this->firebaseAuthService = $firebaseAuthService;
    }

    // Handle user login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = $this->firebaseAuthService->loginUser($request->email, $request->password);

        if (isset($user['error'])) {
            return back()->withErrors(['email' => $user['error']]);
        }

        // Store the user data in the session
        session(['user' => $user->uid]);

        return redirect()->route('dashboard');
    }
}
