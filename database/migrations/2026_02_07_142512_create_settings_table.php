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
      Schema::create('settings', function (Blueprint $table) {
          $table->id();
          $table->string('site_title')->nullable();
          $table->text('site_description')->nullable();
          $table->text('site_keywords')->nullable();
          $table->string('site_logo')->nullable();
          $table->string('site_favicon')->nullable();
          $table->boolean('maintenance_mode')->default(false);
      
          $table->string('contact_email')->nullable();
          $table->string('contact_phone')->nullable();
          $table->text('contact_address')->nullable();
      
          $table->string('facebook_url')->nullable();
          $table->string('instagram_url')->nullable();
          $table->string('tiktok_url')->nullable();
          $table->string('twitter_url')->nullable();
          $table->string('youtube_url')->nullable();
      
          $table->string('footer_text')->nullable();
          $table->timestamps();
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
