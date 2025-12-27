<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckUserStopped
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->stop_flg === 1) {
            return redirect('/user_stop');
        }

        return $next($request);
    }
}
