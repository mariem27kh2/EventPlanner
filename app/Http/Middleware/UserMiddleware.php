<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vous devez être connecté.');
        }

        if (Auth::user()->role !== 'user') {
            return redirect('/admin/dashboard')->with('error', 'Accès réservé aux utilisateurs.');
        }

        return $next($request);
    }
}
