<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthorizeAdminUpload
{
    public function handle(Request $request, Closure $next): Response
    {
        $panel = Filament::getPanel('admin');
        $user = $request->user($panel->getAuthGuard());
        // An unexpired signed URL must not outlive the uploader's administrator permission.
        abort_unless($user instanceof FilamentUser && $user->canAccessPanel($panel), 403);

        return $next($request);
    }
}
