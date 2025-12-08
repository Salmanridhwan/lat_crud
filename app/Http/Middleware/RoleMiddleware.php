<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{

    public function handle($request, Closure $next, $roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->role; 

        $allowed = explode('-', $roles);

        if (!in_array($userRole, $allowed)) {
            abort(403, 'Anda tidak memiliki hak akses.');
        }

        return $next($request); 
    }
}
