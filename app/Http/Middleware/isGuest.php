<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isGuest
{
    public function handle(Request $request, Closure $next)
    {
        //jika sudah login, arahkan ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        //jika belum login, lanjutkan ke halaman login
        return $next($request);
    }
}
