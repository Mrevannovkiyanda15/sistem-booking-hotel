<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsResepsionis
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role !== 'resepsionis') {
            abort(403, 'Akses dilarang. Hanya resepsionis yang dapat mengelola fitur ini.');
        }

        return $next($request);
    }
}
