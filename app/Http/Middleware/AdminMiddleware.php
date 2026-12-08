<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vous devez être connecté.');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect('/events')->with('error', 'Accès non autorisé.');
        }

        return $next($request);
    }
}
