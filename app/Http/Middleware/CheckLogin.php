<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Simple check using session
        if (!$request->session()->has('user')) {
            return redirect('/login');
        }

        return $next($request);
    }
}