<?php

namespace Tests\Fixtures;

use Livewire\Component;

// Test-only component: no production demo widget or route is introduced.
class LocaleProbe extends Component
{
    public int $updates = 0;

    public function increment(): void
    {
        $this->updates++;
    }

    public function render(): string
    {
        return <<<'BLADE'
            <div>
                <span>locale:{{ app()->getLocale() }}</span>
                <span>label:{{ __('common.contact_us') }}</span>
                <span>route:{{ request()->attributes->get('public_route')['name'] ?? '' }}</span>
                <span>updates:{{ $updates }}</span>
                <x-layout.language-switcher />
            </div>
        BLADE;
    }
}
