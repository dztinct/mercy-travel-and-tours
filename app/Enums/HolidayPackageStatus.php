<?php

namespace App\Enums;

enum HolidayPackageStatus: string
{
    case Draft = 'draft';
    case Published = 'published';

    public function label(): string
    {
        return __('packages.statuses.'.$this->value);
    }
}
