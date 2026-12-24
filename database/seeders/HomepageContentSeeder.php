<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FeatureCard;
use App\Models\TechBadge;
use Illuminate\Database\Seeder;

/**
 * Starting text for the parts of the site that are edited in the admin: the
 * questions on the home page, "What we build with" on Services and "How we
 * like to work" on About. Safe to re-run: a list with live rows is left alone.
 *
 * Testimonials and stats are deliberately NOT seeded: they must be real, and
 * their sections stay hidden until someone adds them.
 */
class HomepageContentSeeder extends Seeder
{
    public function run(): void
    {
        // A list that already has something showing belongs to the admin.
        if (Faq::active()->doesntExist()) {
            foreach (self::faqs() as $i => $row) {
                Faq::firstOrCreate(['question' => $row['question']], [...$row, 'is_active' => true, 'sort_order' => $i]);
            }
        }

        if (TechBadge::active()->doesntExist()) {
            foreach (self::tech() as $i => $row) {
                TechBadge::firstOrCreate(['title' => $row['title']], [...$row, 'is_active' => true, 'sort_order' => $i]);
            }
        }

        if (FeatureCard::group(FeatureCard::GROUP_ABOUT_VALUES)->active()->doesntExist()) {
            foreach (self::values() as $i => $row) {
                FeatureCard::firstOrCreate(
                    ['group' => FeatureCard::GROUP_ABOUT_VALUES, 'title' => $row['title']],
                    [...$row, 'is_active' => true, 'sort_order' => $i]
                );
            }
        }
    }

    /** @return list<array{question: string, answer: string}> */
    private static function faqs(): array
    {
        return [
            ['question' => 'How long does it take?', 'answer' => 'A simple website takes about one to two weeks. A full management system or web app takes about four to eight weeks, depending on scope.'],
            ['question' => 'What will it cost?', 'answer' => 'It depends on the scope. You get a clear quote before we start, with no hidden costs.'],
            ['question' => 'Do we own the code?', 'answer' => 'Yes. Source code, documents and accounts are handed over. There is no lock-in and no licence fee.'],
            ['question' => 'Can you move our old data?', 'answer' => 'Yes. We bring in your spreadsheets or your older system and set everything up with you.'],
            ['question' => 'What happens after launch?', 'answer' => 'We stay. Bug fixes, monitoring, updates and new features are covered under a support plan.'],
            ['question' => 'Have you worked in our industry?', 'answer' => 'We build for gyms, restaurants and hospitality, retail and e-commerce, and solar companies. If yours is new to us, the discovery stage is where we learn it.'],
        ];
    }

    /** @return list<array{title: string, subtitle: string}> title = the area, subtitle = the tools */
    private static function tech(): array
    {
        return [
            ['title' => 'Design', 'subtitle' => 'Figma, Illustrator, Photoshop, Adobe XD'],
            ['title' => 'Front end', 'subtitle' => 'React, Next.js, TypeScript, Tailwind, GSAP, three.js'],
            ['title' => 'Apps', 'subtitle' => 'Flutter, React Native'],
            ['title' => 'Back end', 'subtitle' => 'Node.js, Laravel, PostgreSQL, MongoDB'],
            ['title' => 'Platforms', 'subtitle' => 'AWS, WordPress, Shopify'],
        ];
    }

    /** @return list<array{title: string, description: string}> */
    private static function values(): array
    {
        return [
            ['title' => 'Design and engineering sit together', 'description' => 'The person who draws the screen and the person who builds it are on the same team, from the first day.'],
            ['title' => 'Senior and hands-on', 'description' => 'The people who plan your project are the people who build it.'],
            ['title' => 'We operate what we build', 'description' => 'SolarOS is ours. We know what it takes to keep software running on a Monday morning.'],
            ['title' => 'In Lucknow, working anywhere', 'description' => 'The studio is in Lucknow. Our clients can be wherever they like.'],
        ];
    }
}
