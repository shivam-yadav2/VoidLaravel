<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Portfolio projects shown on the home page lane and at /work.
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('native_name')->nullable(); // the name in its own script, e.g. दंतकथा
            $table->string('trade');
            $table->string('line');
            $table->text('idea')->nullable();
            $table->text('highlights')->nullable(); // "Title | What it does", one per line
            $table->text('built_with')->nullable(); // one per line
            $table->string('color', 7)->default('#2741d0');
            $table->string('ink', 7)->default('#ffffff');
            $table->string('font', 40)->default('Bungee');
            $table->string('shop', 20)->nullable()->unique(); // 3D shop on the lane, config/lane.php
            $table->string('poster')->nullable();
            $table->string('video')->nullable();
            $table->string('site_url')->nullable();
            $table->boolean('is_concept')->default(false); // our own design for a sample brand
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('work_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10); // image | reel
            $table->string('path');
            $table->string('poster')->nullable();
            $table->string('label')->nullable();
            $table->boolean('is_main')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // What the visitor picked under "What are you building?".
        Schema::table('leads', function (Blueprint $table) {
            $table->string('kind', 60)->nullable()->after('company');
        });
    }

    public function down(): void
    {
        Schema::table('leads', fn (Blueprint $table) => $table->dropColumn('kind'));
        Schema::dropIfExists('work_media');
        Schema::dropIfExists('works');
    }
};
