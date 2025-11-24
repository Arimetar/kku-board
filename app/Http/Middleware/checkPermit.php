<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class checkPermit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow access to admin
        if (Auth::user() && Auth::user()->usertype == 'admin') {
            return $next($request);
        }
    
        // Allow access to normal users
        /* if (Auth::user()) {
            return $next($request);
        } */
    
        // Redirect for unauthorized access
        return redirect('/')->withErrors(['bruh' => 'คุณไม่มีสิทธิ์การเข้าถึง']);
    }
    
}
