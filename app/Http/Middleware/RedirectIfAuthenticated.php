<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  ...$guards
     * @return mixed
     */
    public function handle($request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $role = Auth::user()->role ?? null;
                return match ($role) {
                    'admin' => redirect('/admin/dashboard'),
                    'client' => redirect('/client/dashboard'),
                    'livreur' => redirect('/livreur/dashboard'),
                    default => redirect('/home'),
                };
            }
        }

        return $next($request);
    }
}
