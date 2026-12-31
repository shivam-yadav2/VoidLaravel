<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per page that has settings of its own. Keys are "home",
        // "services", … for fixed pages and "post:5", "page:2", "product:1",
        // "category:3", "work:4" for everything written in the admin.
        Schema::table('seo_meta', function (Blueprint $table) {
            $table->string('canonical', 500)->nullable();
            $table->boolean('nofollow')->default(false);
            $table->boolean('in_sitemap')->default(true);
            $table->string('og_title')->nullable();
            $table->string('og_description', 500)->nullable();
            $table->string('focus_phrase')->nullable();
            $table->string('gtm_mode', 10)->default('site');
            $table->string('gtm_ids')->nullable();
            $table->text('head_code')->nullable();
            $table->text('body_start_code')->nullable();
            $table->text('body_end_code')->nullable();
            $table->boolean('schema_auto')->default(true);
            $table->longText('schema_blocks')->nullable();
            $table->longText('schema_custom')->nullable();
        });

        // Addresses people and search engines asked for that don't exist.
        Schema::create('missing_urls', function (Blueprint $table) {
            $table->id();
            $table->string('path', 190)->unique();
            $table->unsignedInteger('hits')->default(1);
            $table->string('referrer', 500)->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missing_urls');
        Schema::table('seo_meta', fn (Blueprint $table) => $table->dropColumn([
            'canonical', 'nofollow', 'in_sitemap', 'og_title', 'og_description', 'focus_phrase', 'gtm_mode', 'gtm_ids',
            'head_code', 'body_start_code', 'body_end_code', 'schema_auto', 'schema_blocks', 'schema_custom',
        ]));
    }
};
