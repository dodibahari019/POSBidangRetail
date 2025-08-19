<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class RoleKasir
{
    // public function handle($request, Closure $next)
    // {
    //     $authData = Session::get('authData');

    //     if (!$authData || ($authData['tipeUser'] ?? '') !== 'Kasir') {
    //         return redirect()->route('login')->with('message', 'Unauthorized access');
    //     }

    //     return $next($request);
    // }

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'Kasir') {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Anda bukan kasir.');
    }
}
