<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    //for every request passing through this middleware
    public function handle(Request $request, Closure $next): Response
    {
        //checks if user is logged in
        if (!auth()->check()) {
            abort(403, 'Unauthorized access. Please login.');
        }

        //checks if user is admin
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized access. Admins only.');
        }

        //if both conditions are met, proceed to the next step - controller
        return $next($request);
    }
}
