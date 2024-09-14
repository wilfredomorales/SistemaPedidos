<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    
    /*
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role->name == $role) {
            return $next($request);
        }

        abort(403); // Acceso denegado
    }
    */
    public function handle($request, Closure $next, $role)
    {
        // Debugging: Log or dd($role) to verify it's being passed correctly
        //dd($role);

        if (auth()->check() && auth()->user()->role->name == $role) {
            return $next($request);
        }

        return abort(403, 'No tienes permiso para acceder a esta página.');
    }

}
