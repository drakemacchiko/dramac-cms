<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->index(['subdomain']);
            $table->index(['domain']);
            $table->index(['plan_type']);
            $table->index(['active']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'slug']);
            $table->index(['parent_id']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'slug']);
            $table->index(['author_id']);
            $table->index(['published_at']);
        });

        Schema::table('media', function (Blueprint $table) {
            $table->index(['tenant_id', 'mime_type']);
            $table->index(['file_name']);
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->index(['tenant_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropIndex(['subdomain']);
            $table->dropIndex(['domain']);
            $table->dropIndex(['plan_type']);
            $table->dropIndex(['active']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'status']);
            $table->dropIndex(['tenant_id', 'slug']);
            $table->dropIndex(['parent_id']);
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'status']);
            $table->dropIndex(['tenant_id', 'slug']);
            $table->dropIndex(['author_id']);
            $table->dropIndex(['published_at']);
        });

        Schema::table('media', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'mime_type']);
            $table->dropIndex(['file_name']);
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'key']);
        });
    }
};