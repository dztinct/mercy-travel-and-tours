<?php

use App\Enums\HolidayPackagePriceType;
use App\Enums\HolidayPackageStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holiday_packages', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category');
            $table->json('title')->nullable();
            $table->json('short_description')->nullable();
            $table->json('overview')->nullable();
            $table->json('destination')->nullable();
            $table->json('travel_period')->nullable();
            $table->json('duration')->nullable();
            $table->json('target_audience')->nullable();
            $table->json('highlights')->nullable();
            $table->json('activities')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('itinerary')->nullable();
            $table->json('participation_details')->nullable();
            $table->json('important_information')->nullable();
            $table->json('pricing_information')->nullable();
            $table->string('price_type')->default(HolidayPackagePriceType::OnRequest->value);
            $table->decimal('price_amount', 12, 2)->nullable();
            $table->char('currency', 3)->nullable();
            $table->string('cover_image')->nullable();
            $table->json('cover_image_alt')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('status')->default(HolidayPackageStatus::Draft->value);
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->json('seo_title')->nullable();
            $table->json('seo_description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'deleted_at', 'published_at']);
            $table->index(['category', 'status', 'sort_order', 'id']);
            $table->index(['is_featured', 'status', 'sort_order', 'id']);
            $table->index(['sort_order', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holiday_packages');
    }
};
