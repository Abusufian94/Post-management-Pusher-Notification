<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthService
{
    /**
     * Get redirect response to provider (for redirect route).
     *
     * @param string $provider
     * @return RedirectResponse
     */
    public function getRedirectResponse(string $provider): RedirectResponse
    {
        $scopes = match ($provider) {
            'google' => ['openid', 'email', 'profile'],
            'facebook' => ['email'],
            default => ['email'],
        };

        

        return Socialite::driver($provider)
            ->scopes($scopes)
            ->redirect();  // No stateless() or user() here—generates URL only
    }

    /**
     * Get social user from callback (for callback route; requires 'code' in query).
     *
     * @param string $provider
     * @return \Laravel\Socialite\Contracts\User
     */
    public function getUserFromCallback(string $provider)
    {
        $scopes = match ($provider) {
            'google' => ['openid', 'email', 'profile'],
            'facebook' => ['email'],
            default => ['email'],
        };

      

        return Socialite::driver($provider)
            ->scopes($scopes)
            ->stateless()  // Safe here: Uses 'code' from query params
            ->user();  // Exchanges code for tokens/user data
    }

    /**
     * Handle user authentication via social provider (business logic).
     *
     * @param string $provider
     * @param \Laravel\Socialite\Contracts\User $socialUser
     * @return \Illuminate\Http\RedirectResponse
     */
    public function authenticateUser(string $provider, $socialUser)
    {
        // Find existing user by provider_id
        $user = User::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (!$user) {
            // Create new user
            $user = User::create([
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'password' => Hash::make(Str::random(16)),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'role_id' => 2,  // Default normal user
            ]);
        }

        // Log in
        Auth::login($user);
        session()->regenerate();

        return redirect()->route('post.index');  // Or route('post.index')
    }
}