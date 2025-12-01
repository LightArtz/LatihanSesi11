<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthorLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek: Apakah di session ada data 'author'?
        if (!session()->has('author')) {
            // Kalau tidak ada, kick/balikkan ke halaman login
            return redirect('/login')->with('error', 'Silahkan login terlebih dahulu ya :)');
        }

        return $next($request);
    }
}
