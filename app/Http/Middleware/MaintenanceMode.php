<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        if (setting('maintenance_mode')) {
    
            if (
                $request->is('login') ||
                $request->is('register') ||
                $request->is('password/*') ||
                $request->is('forgot-password') ||
                $request->is('reset-password/*') ||
                $request->is('admin/*')
            ) {
                return $next($request);
            }
    
            if (auth()->check() && auth()->user()->role === 'admin') {
                return $next($request);
            }
    
            return response()->view('pages.maintenance');
        }
    
        return $next($request);
    }
}