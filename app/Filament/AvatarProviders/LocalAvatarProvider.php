<?php

namespace App\Filament\AvatarProviders;

use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Database\Eloquent\Model;

class LocalAvatarProvider implements AvatarProvider
{
    public function get(Model $record): string
    {
        // A local account icon avoids sending administrator names to avatar services.
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40"><rect width="40" height="40" rx="20" fill="#08264A"/><circle cx="20" cy="14" r="6" fill="#D4A329"/><path d="M8 34a12 12 0 0 1 24 0" fill="#D4A329"/></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
