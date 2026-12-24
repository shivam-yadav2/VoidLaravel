<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daily totals only, nothing about who visited.
        // kind "page": name is a path. kind "source": name is where visits began.
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->string('kind', 10);
            $table->string('name', 190);
            $table->unsignedInteger('views')->default(0);
            $table->unique(['day', 'kind', 'name']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->string('source_page', 190)->nullable(); // last page before the contact page
            $table->string('came_from', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['source_page', 'came_from']);
        });
    }
};
