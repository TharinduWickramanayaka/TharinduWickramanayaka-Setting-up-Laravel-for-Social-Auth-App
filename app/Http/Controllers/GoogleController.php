<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\User as SocialiteUser;

class GoogleController extends Controller
{
    /**
     * Redirect to Google for authentication.
     */
   public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes([
                'openid',
                'profile',
                'email',
                'https://www.googleapis.com/auth/calendar.readonly',   // calendar
                'https://www.googleapis.com/auth/gmail.readonly',      // email
                'https://www.googleapis.com/auth/tasks.readonly'       // todo/tasks
            ])
            ->redirect();
    }

    /**
     * Handle callback from Google.
     */
    public function handleGoogleCallback()
    {
        try {
            /** @var SocialiteUser $googleUser */
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Store user info in session
            Session::put('user', [
                'id' => $googleUser->getId(),
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'token' => $googleUser->token,
            ]);

            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors('Unable to login with Google.');
        }
    }

    /**
     * Show dashboard after login.
     */
    public function dashboard()
    {
        $user = Session::get('user');
        if (!$user) {
            return redirect()->route('login');
        }

        return view('dashboard', compact('user'));
    }

    public function logout()
    {
        // Clear session
        session()->flush();

        // Redirect to login page
        return redirect()->route('login');
    }
    
}