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
        Schema::create('theme_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('theme_name')->default('default');
            $table->string('primary_color')->nullable();
            $table->string('secondary_color')->nullable();
            $table->string('accent_color')->nullable();
            $table->string('font_family')->nullable();
            $table->string('header_style')->default('default');
            $table->string('sidebar_position')->default('right');
            $table->string('logo_url')->nullable();
            $table->string('favicon_url')->nullable();
            $table->text('custom_css')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();
            
            $table->unique(['tenant_id']);
            $table->index(['tenant_id', 'theme_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};
