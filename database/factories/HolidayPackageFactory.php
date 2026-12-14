<?php

namespace Database\Factories;

use App\Enums\HolidayPackageCategory;
use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use App\Models\HolidayPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<HolidayPackage> */
class HolidayPackageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category' => HolidayPackageCategory::Other,
            'title' => ['en' => fake()->unique()->sentence(4), 'de' => fake('de_DE')->sentence(4)],
            'short_description' => ['en' => fake()->paragraph(), 'de' => fake('de_DE')->paragraph()],
            'overview' => ['en' => fake()->paragraph(), 'de' => fake('de_DE')->paragraph()],
            'status' => HolidayPackageStatus::Draft,
            'is_featured' => false,
            'published_at' => null,
            'price_type' => HolidayPackagePriceType::OnRequest,
            'price_amount' => null,
            'currency' => null,
            'gallery_images' => [],
            'sort_order' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'status' => HolidayPackageStatus::Published,
            'published_at' => now()->subDay(),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
