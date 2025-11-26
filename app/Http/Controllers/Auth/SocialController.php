<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SocialAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SocialController extends Controller
{
    public function __construct(private SocialAuthService $socialService)
    {
    }

    /**
     * Redirect to provider (uses service for scopes/redirect).
     */
    public function redirectToProvider(Request $request, string $provider)
    {
        // Dynamic redirect URI (optional, for prod flexibility)
        // $domain = $request->getSchemeAndHttpHost();
        // dd( $domain . "/auth/{$provider}/callback");
        // config(["services.{$provider}.redirect" => $domain . "/auth/{$provider}/callback"]);
         $callback = $request->getSchemeAndHttpHost() . route('social.callback', ['provider' => $provider], false);
      
        config(["services.{$provider}.redirect" => $callback]);
        // Call service for redirect response (no user() call)
        return $this->socialService->getRedirectResponse($provider);
    }

    /**
     * Handle callback (delegates to service).
     */
    public function handleProviderCallback(Request $request, string $provider)
    {
        try {
            $domain = $request->getSchemeAndHttpHost();
            $redirectUrl = $domain . "/auth/{$provider}/callback";

            $socialUser = $this->socialService->getUserFromCallback($provider, $redirectUrl);
           
            return $this->socialService->authenticateUser($provider, $socialUser);

        } catch (\Exception $e) {
            Log::error("Social Callback Error ({$provider}): " . $e->getMessage());
            return redirect('/login')->with('error', "Login failed with {$provider}: " . $e->getMessage());
        }
    }
}