<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class RoleAdministrator
{
    public function handle($request, Closure $next)
    {
        $authData = Session::get('authData');

        if (!$authData || ($authData['tipeUser'] ?? '') !== 'Administrator') {
            return redirect()->route('login')->with('message', 'Unauthorized access');
        }

        return $next($request);
    }
}
