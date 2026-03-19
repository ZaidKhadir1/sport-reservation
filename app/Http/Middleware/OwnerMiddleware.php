<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && (Auth::user()->role === 'owner' || Auth::user()->role === 'admin')) {
            return $next($request);
        }

        return redirect()->route('home')->with('error', 'Accès non autorisé. Zone réservée aux propriétaires.');
    }
}
