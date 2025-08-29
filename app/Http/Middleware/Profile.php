<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Profile
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()  && Auth::user()->is_profile_verified == 1 && (Auth::user()->user_type == 'provider' || Auth::user()->user_type == 'panda')) {
            return $next($request);
        } else if (Auth::check() && (Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'user')) {
            return $next($request);
        } else {
            return redirect()->route('setting.index', ['slug' => 'profile_form']);
        }
    }

}