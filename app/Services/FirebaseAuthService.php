<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Auth;
use Kreait\Firebase\Firestore;

class FirebaseAuthService
{
    protected $auth;
    protected $firestore;

    public function __construct()
    {
        $firebase = (new Factory)
            ->withServiceAccount(config('firebase.credentials'))
            ->create();

        $this->auth = $firebase->getAuth();
        $this->firestore = $firebase->createFirestore();
    }

    // Register user with Firebase Authentication
    public function registerUser($email, $password)
    {
        try {
            $user = $this->auth->createUserWithEmailAndPassword($email, $password);
            return $user;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // Login user with Firebase Authentication
    public function loginUser($email, $password)
    {
        try {
            $user = $this->auth->signInWithEmailAndPassword($email, $password);
            return $user;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }

    // Store user data in Firestore
    public function storeUserData($uid, $data)
    {
        $this->firestore->collection('users')->document($uid)->set($data);
    }

    // Fetch user data from Firestore
    public function getUserData($uid)
    {
        $doc = $this->firestore->collection('users')->document($uid)->snapshot();
        return $doc->exists() ? $doc->data() : null;
    }

    // Store booking data in Firestore
    public function storeBookingData($userId, $bookingData)
    {
        // Store booking under the user's collection
        $this->firestore->collection('users')
            ->document($userId)
            ->collection('bookings')
            ->add($bookingData);
    }

    // Get booking history from Firestore
public function getBookingHistory($userId)
{
    $bookingsRef = $this->firestore->collection('users')
        ->document($userId)
        ->collection('bookings');
    
    $bookings = $bookingsRef->documents();
    
    // Convert Firestore documents to an array
    $history = [];
    foreach ($bookings as $booking) {
        $history[] = $booking->data();
    }

    return collect($history);  // Return as a collection to allow filtering
}

}
