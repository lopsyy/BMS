<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            if (empty($user->sitio)) {
                return redirect()->route('profile.setup')->with('info', 'Please complete your profile to continue.');
            }
        }

        return $next($request);
    }
}