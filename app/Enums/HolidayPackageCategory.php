<?php

namespace App\Enums;

enum HolidayPackageCategory: string
{
    case EducationalTravel = 'educational_travel';
    case FamilyHoliday = 'family_holiday';
    case LeisureTravel = 'leisure_travel';
    case GroupTravel = 'group_travel';
    case CulturalTour = 'cultural_tour';
    case AdventureTravel = 'adventure_travel';
    case RomanticGetaway = 'romantic_getaway';
    case BusinessTravel = 'business_travel';
    case Other = 'other';

    public function label(): string
    {
        return __('packages.categories.'.$this->value);
    }
}
