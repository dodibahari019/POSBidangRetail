<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class UserMiddleware
{
    public function handle($request, Closure $next)
    {
        $authData = Session::get('authData');

        // Log data sesi untuk debugging
        Log::debug('Auth Data: ', $authData ? $authData : ['null' => 'Session data is null']);

        // Check if session data exists and role is 'user'
        // if (!$authData || $authData['tipeUser'] !== 'Owner' || $authData['tipeUser'] !== 'Administrator' || $authData['tipeUser'] !== 'Kasir') {
        if (
                !$authData ||
                !in_array($authData['tipeUser'], ['Owner', 'Administrator', 'Kasir'])
            ){
            Log::debug('User role is not correct or session data missing, redirecting to login.');
            return redirect()->route('login');
        }

        return $next($request);
    }
}
