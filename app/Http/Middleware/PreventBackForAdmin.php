<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class PreventBackForAdmin
{
    // /**
    //  * Handle an incoming request.
    //  *
    //  * @param  \Illuminate\Http\Request  $request
    //  * @param  \Closure  $next
    //  * @return mixed
    //  */
    public function handle($request, Closure $next)
    {
        // Check if the user is authenticated as an admin
        if (Auth::check() && Auth::user()->is_admin) {
            // Redirect to the admin dashboard if trying to access the login page
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}