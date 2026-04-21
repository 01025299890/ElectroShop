<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Redis;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if( $request->acceptsJson() && $request->isMethod('get')){
            $key='visits:' . Carbon::today()->format('Y-m-d');
            Redis::sadd($key, $request->ip());
            
        }
        return $next($request);
    }
}
