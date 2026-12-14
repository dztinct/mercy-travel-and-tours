<?php

namespace App\Http\Middleware;

use App\Support\LocalizedRoute;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        [$locale, $name] = explode('.', (string) $request->route()?->getName(), 2) + [null, null];

        abort_unless(array_key_exists($locale ?? '', LocalizedRoute::LOCALES), 404);

        app()->setLocale($locale);

        // Livewire replays this middleware against the original, verified route.
        // Keep that route context available while rendering the update response.
        request()->attributes->set('public_route', [
            'name' => $name,
            'parameters' => $request->route()->parameters(),
        ]);

        $response = $next($request);
        $response->headers->set('Content-Language', $locale);

        return $response;
    }
}
