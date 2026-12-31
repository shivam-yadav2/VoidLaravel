<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The new design shows a short title, a line under it and a cover picture on
 * every guide, and one-word topics. The five guides that are already live get
 * theirs here. Their search titles and descriptions stay exactly as they were.
 */
return new class extends Migration
{
    private const GUIDES = [
        'gym-management-system-complete-guide-2026' => ['Gym management systems', 'The complete guide to running a smarter fitness business in 2026', 'gym', 'Members, classes, billing and check-ins in one place, and how to choose a system that fits your gym.'],
        'restaurant-hospitality-management-system-guide-2026' => ['Restaurant and hospitality systems', 'How smart software is transforming operations in 2026', 'food', 'Orders, billing, room and table bookings and staff schedules, run from one system.'],
        'ecommerce-retail-management-system-guide-2026' => ['E-commerce and retail systems', 'The complete guide to running an online store in 2026', 'shop', 'Inventory, orders and payments that keep themselves in step.'],
        'ai-automation-business-guide-2026' => ['AI and automation', 'How smart technology is reshaping operations in 2026', 'ai', 'Chatbots, workflows and forecasts: where they save time, and where to begin.'],
        'cloud-solutions-business-guide-2026' => ['Cloud solutions', 'Why every company needs cloud infrastructure in 2026', 'cloud', 'Scale, security and cost, explained for people who run a business.'],
    ];

    private const TOPICS = [
        'gym-management-system' => 'Gym',
        'restaurant-hospitality-management-system' => 'Restaurant',
        'ecommerce-retail-management-system' => 'Retail',
        'ai-automation' => 'AI',
        'cloud-solutions' => 'Cloud',
    ];

    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('short_title', 120)->nullable();
            $table->string('standfirst')->nullable();
            $table->string('cover', 20)->nullable();
        });
        Schema::table('categories', fn (Blueprint $table) => $table->string('short_name', 40)->nullable());

        foreach (self::GUIDES as $slug => [$title, $standfirst, $cover, $card]) {
            $post = DB::table('posts')->where('slug', $slug)->first();
            if ($post) {
                DB::table('posts')->where('id', $post->id)->update([
                    'short_title' => $title,
                    'standfirst' => $standfirst,
                    'cover' => $cover,
                    'excerpt' => $card,
                    // The old excerpt was also the search description when none was set.
                    'meta_description' => $post->meta_description ?: $post->excerpt,
                ]);
            }
        }

        foreach (self::TOPICS as $slug => $name) {
            DB::table('categories')->where('slug', $slug)->update(['short_name' => $name]);
        }
    }

    public function down(): void
    {
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn(['short_title', 'standfirst', 'cover']));
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn('short_name'));
    }
};
