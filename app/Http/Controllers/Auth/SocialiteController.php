<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Google authentication failed. Please try again.']);
        }

        $user = User::updateOrCreate(
            ['google_id' => $googleUser->id],
            [
                'name'              => $googleUser->name,
                'email'             => $googleUser->email,
                'avatar'            => $googleUser->avatar,
                'email_verified_at' => now(),
                'password'          => null,
            ]
        );

        // If email exists without google_id, link it
        if (! $user->wasRecentlyCreated && ! $user->google_id) {
            $user->update(['google_id' => $googleUser->id, 'avatar' => $googleUser->avatar]);
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard'));
    }
}
