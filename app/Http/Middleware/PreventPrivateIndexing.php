<?php

namespace App\Http\Middleware;

use App\Support\Seo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventPrivateIndexing
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $robots = $response->getStatusCode() >= 400 ? 'noindex, nofollow' : Seo::robots($request);
        if (str_contains($robots, 'noindex')) {
            $response->headers->set('X-Robots-Tag', $robots);
        }

        return $response;
    }
}
