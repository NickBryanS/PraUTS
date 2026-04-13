<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login dan role-nya admin
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        return $next($request);
    }
}
