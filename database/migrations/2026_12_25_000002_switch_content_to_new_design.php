<?php

use Database\Seeders\HomepageContentSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The new design says these things differently, so the text the old seeder put
 * in is switched off (not deleted) and the new text added. Only rows that
 * still hold the seeded wording are touched: anything edited in the admin
 * stays on. A fresh install has nothing to switch and is left to the seeders.
 */
return new class extends Migration
{
    private const FAQS = [
        'What services does your agency offer?' => 'We build custom software, ERP & HRMS systems, web applications and AI-powered automation end-to-end — from UI/UX design and frontend development to backend architecture, APIs, and cloud deployment.',
        'How long does a typical project take?' => 'Timelines depend on scope, but most projects range from 3 to 12 weeks. We share a clear roadmap with milestones during the discovery phase so you always know what to expect.',
        'Can you work with our existing tech stack?' => "Yes. Our team is experienced across modern stacks and can integrate with your existing codebase, tools, and infrastructure, or recommend a new stack if you're starting fresh.",
        'Do you offer post-launch support and maintenance?' => 'Absolutely. We offer flexible support and maintenance plans after launch, including bug fixes, performance monitoring, and ongoing feature development.',
        'How do we get started with a project?' => "Just reach out through our contact form or book a call. We'll discuss your goals, scope the project together, and provide a proposal with timeline and pricing.",
    ];

    private const BADGES = [
        'React & TypeScript' => 'Modern Frontend',
        'Node.js & PostgreSQL' => 'Robust Backend',
        'AWS & Azure' => 'Cloud Hosting',
        'Razorpay & Stripe' => 'Payment Gateways',
        'ERP & HRMS' => 'System Integration',
        'REST & GraphQL' => 'API Integration',
        'AI & LLM APIs' => 'Smart Automation',
        'CI/CD Pipelines' => 'DevOps Delivery',
    ];

    private const STATS = [
        'Products shipped' => '50+',
        'Countries served' => '12',
        'Reply guarantee' => '1 day',
        'Code you own' => '100%',
    ];

    // Only cards never saved in the admin (created_at = updated_at) are switched.
    private const CARDS = [
        'Custom Software Development', 'ERP & HRMS Solutions', 'Web Application Development',
        'Business Process Automation', 'AI-Powered & SaaS Solutions',
        'Senior by default', 'Ship, then iterate', 'Own the outcome',
    ];

    public function up(): void
    {
        $switched = $this->switchOff('faqs', 'question', 'answer', self::FAQS)
            + $this->switchOff('tech_badges', 'title', 'subtitle', self::BADGES)
            + $this->switchOff('stats', 'label', 'value', self::STATS)
            + DB::table('feature_cards')->whereIn('title', self::CARDS)->whereColumn('created_at', 'updated_at')->update(['is_active' => false]);

        if ($switched > 0) {
            (new HomepageContentSeeder)->run();
        }
    }

    public function down(): void
    {
        // The old rows are still there: switch them back on in the admin.
    }

    /** @param  array<string, string>  $rows */
    private function switchOff(string $table, string $key, string $value, array $rows): int
    {
        $count = 0;
        foreach ($rows as $k => $v) {
            $count += DB::table($table)->where($key, $k)->where($value, $v)->update(['is_active' => false]);
        }

        return $count;
    }
};
