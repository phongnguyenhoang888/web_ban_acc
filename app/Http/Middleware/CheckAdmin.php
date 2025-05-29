<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Kiểm tra user đã đăng nhập và có role admin
        if (Auth::check() && Auth::user()->role === 0) {
            return $next($request);
        }
        return redirect('/Fe/home')->with('error', 'Bạn không có quyền truy cập trang này.');
    }
}
