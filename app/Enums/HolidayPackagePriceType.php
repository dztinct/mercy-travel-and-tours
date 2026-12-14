<?php

namespace App\Enums;

enum HolidayPackagePriceType: string
{
    case OnRequest = 'on_request';
    case From = 'from';
    case Fixed = 'fixed';

    public function label(): string
    {
        return __('packages.price_types.'.$this->value);
    }
}
