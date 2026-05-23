<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsEmployee
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        // dd($user);
        // Adjust this logic based on your user role/column structure
        // dd($user);
        if ($user && $user->is_admin === '2') {
            return $next($request);
        }
        abort(403, 'Unauthorized');
    }
}
