<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if(!Auth::check()){
            return redirect()->route('login');
        }

        $user = Auth::user();
        $authUserRole = $user->role;

        switch ($role) {
            case 'admin':
                if ($authUserRole === \App\Models\User::ROLE_ADMIN) {
                    return $next($request);
                }
                break;
            case 'customer':
                if ($authUserRole === \App\Models\User::ROLE_CUSTOMER) {
                    return $next($request);
                }
                break;
        }

        if ($authUserRole === \App\Models\User::ROLE_ADMIN) {
            return redirect()->route('admin');
        }

        if ($authUserRole === \App\Models\User::ROLE_CUSTOMER) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('login');


    }
}
