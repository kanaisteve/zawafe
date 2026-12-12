<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('logo')->nullable();
            $table->string('fav_icon')->nullable();
            $table->string('tagline')->nullable();
            $table->string('url')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('province')->nullable();
            $table->string('country')->nullable();
            $table->text('location_map')->nullable();
            $table->string('business_hours')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('instagram')->nullable();
            $table->string('skype')->nullable();
            $table->string('github')->nullable();
            $table->string('youtube')->nullable();
            $table->string('banner_title')->nullable();
            $table->string('banner_message')->nullable();
            $table->text('banner_image')->nullable();
            $table->string('default_color')->nullable();
            $table->string('hover_color')->nullable();
            $table->string('primary_color')->nullable(); // The primary color is used to derive roles for key components across the UI, such as the FAB, prominent buttons, active states, as well as the tint of elevated surfaces.
            $table->string('secondary_color')->nullable(); // The secondary color is used for less prominent components in the UI such as filter chips, while expanding the opportunity for color expression.
            $table->string('tertiary_color')->nullable(); // The tertiary color is used to derive the roles of contrasting accents that can be used to balance primary and secondary colors or bring heightened attention to an element.
            $table->string('neutral_color')->nullable(); // The neutral key color is used to derive surface color roles for backgrounds, as well as colors used for high emphasis text and icons.
            $table->string('neutral_variant_color')->nullable(); // The neutral variant key color is used to derive color roles for medium emphasis elements like text, icons, and component outlines. 
            $table->string('origin')->nullable();
            $table->text('about')->nullable();
            $table->string('about_image')->nullable();
            $table->text('why_us')->nullable();
            $table->string('vision')->nullable();
            $table->string('vision_image')->nullable();
            $table->string('mission')->nullable();
            $table->string('mission_image')->nullable();
            $table->string('objective')->nullable();
            $table->string('week_starts_on')->nullable();
            $table->string('date_format')->nullable();
            $table->string('time_format')->nullable();
            $table->integer('language_id')->nullable();
            $table->integer('timezone_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->integer('province_id')->nullable();
            $table->integer('country_id')->nullable();
            $table->string('author')->nullable();
            $table->string('author_logo')->nullable();
            $table->string('author_url')->nullable();
            $table->string('author_number')->nullable();
            $table->string('author_email')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
