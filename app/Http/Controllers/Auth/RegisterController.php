<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirebaseAuthService;

class RegisterController extends Controller
{
    protected $firebaseAuthService;

    public function __construct(FirebaseAuthService $firebaseAuthService)
    {
        $this->firebaseAuthService = $firebaseAuthService;
    }

    // Handle user registration
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = $this->firebaseAuthService->registerUser($request->email, $request->password);

        if (isset($user['error'])) {
            return back()->withErrors(['email' => $user['error']]);
        }

        // Store additional user data in Firestore
        $this->firebaseAuthService->storeUserData($user->uid, [
            'email' => $request->email,
            'name' => $request->name,
            'created_at' => now(),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful!');
    }
}
