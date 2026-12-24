<?php

namespace Database\Seeders;

use App\Models\Work;
use App\Models\WorkMedia;
use Illuminate\Database\Seeder;

/**
 * Seeds the seven portfolio projects into Admin → Work. Their images and
 * videos ship with the site in public/site, so nothing is copied. Safe to
 * re-run: a project that already exists (by slug) is left untouched.
 *
 *   php artisan db:seed --class=WorkSeeder
 */
class WorkSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::ROWS as $order => $row) {
            if (Work::where('slug', $row['slug'])->orWhere('shop', $row['shop'])->exists()) {
                continue;
            }

            $work = Work::create([
                ...array_diff_key($row, ['images' => 0, 'reels' => 0]),
                'highlights' => implode("\n", $row['highlights']),
                'built_with' => implode("\n", $row['built_with']),
                'sort_order' => $order,
                'is_concept' => true,
                'is_published' => true,
            ]);

            for ($i = 0; $i < $row['images']; $i++) {
                $work->media()->create([
                    'type' => WorkMedia::IMAGE,
                    'path' => "/site/work/s_{$row['shop']}_{$i}.webp",
                    'sort_order' => $i,
                ]);
            }

            foreach ($row['reels'] as $reel) {
                $work->media()->create(['type' => WorkMedia::REEL, ...$reel]);
            }
        }
    }

    private const ROWS = [
        [
            'name' => 'Phera',
            'slug' => 'phera',
            'native_name' => null,
            'trade' => 'Bridal wear',
            'line' => 'One lehenga, made in seven turns as you scroll.',
            'idea' => 'A wedding has seven pheras, so the lehenga is made in seven turns. It begins as one flat circle of silk. Scrolling dyes it, embroiders it, drops it into folds, then adds the choli and the dupatta.',
            'highlights' => [
                'Dress it | Pick a function, then change the lehenga, the dupatta and the zari.',
                'Stitch it | Move across an embroidery hoop and the border fills in under your hand.',
                'Spin it | Hold to twirl. The skirt flares, and every full turn draws a ring of rangoli.',
                'Book it | The look you made travels into the visit form.',
            ],
            'built_with' => ['Live 3D', 'Folds worked out frame by frame', 'Embroidery drawn in code'],
            'color' => '#e0206f',
            'ink' => '#ffffff',
            'font' => 'Kalnia',
            'shop' => 'bridal',
            'poster' => '/site/work/bridal.jpg',
            'video' => '/site/video/bridal.mp4',
            'images' => 5,
            'reels' => [
                [
                    'path' => '/site/video/r_bridal.mp4',
                    'poster' => '/site/work/r_bridal.jpg',
                    'label' => 'Phera',
                    'sort_order' => 0,
                ],
            ],
        ],
        [
            'name' => 'Makhan',
            'slug' => 'makhan',
            'native_name' => null,
            'trade' => 'Cake studio',
            'line' => 'A cake that is baked, iced and boxed while you watch.',
            'idea' => 'Nobody sees the four in the morning part of a cake. This site shows it. Sponge, jam, malai, icing and ganache go on layer by layer, and then a slice comes out so you can see what you paid for.',
            'highlights' => [
                'Choose the cake | Four flavours and one to three tiers, changed on the live model.',
                'Write on it | Type a name and it is piped on the icing.',
                'Watch it leave | The box folds shut around your cake and ties its own bow.',
                'Add from the counter | Croissants, macarons and doughnuts join the same order.',
            ],
            'built_with' => ['Live 3D', 'Every model made in code', 'Order form'],
            'color' => '#ff9fbd',
            'ink' => '#4a1420',
            'font' => 'Caprasimo',
            'shop' => 'cake',
            'poster' => '/site/work/bakery.jpg',
            'video' => '/site/video/bakery.mp4',
            'images' => 5,
            'reels' => [
                [
                    'path' => '/site/video/r_cake.mp4',
                    'poster' => '/site/work/r_cake.jpg',
                    'label' => 'Makhan',
                    'sort_order' => 1,
                ],
            ],
        ],
        [
            'name' => 'Taravali',
            'slug' => 'taravali',
            'native_name' => null,
            'trade' => 'Jewellery showroom',
            'line' => 'Sunlight moves through a jaali and changes the stones.',
            'idea' => 'Jewellers know that stones are sold in daylight. The page opens on a bridal set lying on silk while Jaipur sun slides across it through a carved screen. Each time the light passes, the stones have changed.',
            'highlights' => [
                'Try the set | Haar, jhumka, tikka and kada go on together, with a running total.',
                'Lift it off the velvet | Tap any piece in the tray to see it up close.',
                'Turn it | Rings and bangles spin in a gold frame.',
                'Visit the store | A short form for a private viewing.',
            ],
            'built_with' => ['Studio-lit 3D renders', 'Real-time light', 'Product catalogue'],
            'color' => '#0c6b4f',
            'ink' => '#ffe6b0',
            'font' => 'Cormorant Garamond',
            'shop' => 'jewel',
            'poster' => '/site/work/jewel.jpg',
            'video' => '/site/video/jewel.mp4',
            'images' => 5,
            'reels' => [
                [
                    'path' => '/site/video/r_jewel3.mp4',
                    'poster' => '/site/work/r_jewel3.jpg',
                    'label' => 'Taravali, neon desk',
                    'sort_order' => 2,
                ],
                [
                    'path' => '/site/video/r_jewel2.mp4',
                    'poster' => '/site/work/r_jewel2.jpg',
                    'label' => 'Taravali, sunlight',
                    'sort_order' => 4,
                    'is_main' => true,
                ],
                [
                    'path' => '/site/video/r_jewel1.mp4',
                    'poster' => '/site/work/r_jewel1.jpg',
                    'label' => 'Taravali, showroom',
                    'sort_order' => 5,
                ],
            ],
        ],
        [
            'name' => 'Saat',
            'slug' => 'saat',
            'native_name' => null,
            'trade' => 'Restaurant',
            'line' => 'The whole website is one long, laid table.',
            'idea' => 'Instead of pages, there is a table seen from above. You scroll along it. The cloth changes as you go, your cursor carries a flame, and every diya you pass can be lit.',
            'highlights' => [
                'Lift the lid | The biryani handi opens where you touch it.',
                'Fill your thali | Drag katoris on to the plate and the bill adds itself up.',
                'Sort by spice | Open a tin and the menu shows what is cooked with it.',
                'Pick your chairs | Book actual seats at one shared table, for lunch or dinner.',
            ],
            'built_with' => ['Rendered table in daylight and lamplight', 'Drag and drop', 'Seat booking'],
            'color' => '#f2a413',
            'ink' => '#4a1020',
            'font' => 'Yatra One',
            'shop' => 'resto',
            'poster' => '/site/work/resto.jpg',
            'video' => '/site/video/resto.mp4',
            'images' => 5,
            'reels' => [],
        ],
        [
            'name' => 'Dantkatha',
            'slug' => 'dantkatha',
            'native_name' => 'दंतकथा',
            'trade' => 'Dental clinic',
            'line' => 'One tooth, followed from age six to seventy-one.',
            'idea' => 'Dantkatha means a legend, and it also happens to say tooth story. One molar grows up on the page. It gets aligners, a jalebi cavity, a root canal, a crown and a new neighbour, and each treatment is explained at the moment it is needed.',
            'highlights' => [
                'See inside | The tooth opens like a book to show what a root canal treats.',
                'Compare crowns | Three materials on the same tooth.',
                'Slide the shade | A whitening slider on a full smile.',
                'Point to the pain | Tap a tooth on the map and the booking knows which one.',
            ],
            'built_with' => ['Live 3D', 'Original tooth models', 'Booking by tooth'],
            'color' => '#35c2b0',
            'ink' => '#3d0a1f',
            'font' => 'Modak',
            'shop' => 'tooth',
            'poster' => '/site/work/dental.jpg',
            'video' => '/site/video/dental.mp4',
            'images' => 5,
            'reels' => [],
        ],
        [
            'name' => 'Zulf',
            'slug' => 'zulf',
            'native_name' => 'ज़ुल्फ़',
            'trade' => 'Salon',
            'line' => 'One day, one bride, from open hair to bridal bun.',
            'idea' => 'A salon sells a transformation, so the site is one. It starts in the morning with open hair and moves through champi, cut, henna and styling until the gajra goes on at night. The same model stays with you all day.',
            'highlights' => [
                'Follow the clock | Time runs from morning to evening as you scroll.',
                'See the service happen | Oil, scissors and henna fly in at the right hour.',
                'Look at the counter | Six tools did all of it, and you can slide along and see each one.',
                'Build your own day | Tick the services you want. The price and the hours add up as you go.',
            ],
            'built_with' => ['Eighty rendered hair frames', 'Flying 3D props', 'Booking form'],
            'color' => '#b79ce8',
            'ink' => '#2b0f3d',
            'font' => 'Rozha One',
            'shop' => 'salon',
            'poster' => '/site/work/salon.jpg',
            'video' => '/site/video/salon.mp4',
            'images' => 5,
            'reels' => [
                [
                    'path' => '/site/video/r_salon.mp4',
                    'poster' => '/site/work/r_salon.jpg',
                    'label' => 'Zulf',
                    'sort_order' => 3,
                ],
            ],
        ],
        [
            'name' => 'SÈVE',
            'slug' => 'seve',
            'native_name' => null,
            'trade' => 'Perfume house',
            'line' => 'Ten bottles on a turning seal. Pick one and it flies out.',
            'idea' => 'The ten extraits sit on a wax seal that turns as you drag. Choose one and the bottle flies off the seal to its own page, where the light, the props and the colour all change to match the scent.',
            'highlights' => [
                'Turn the seal | Drag or scroll through all ten bottles.',
                'Follow the bottle | One unbroken move from the shelf to its product page.',
                'Read the notes | Each scent is laid out by what is in it.',
                'Change the bottle | Five shapes and five caps, built in code.',
            ],
            'built_with' => ['Next.js and React Three Fiber', 'Real glass refraction', 'In build now'],
            'color' => '#e6cfa6',
            'ink' => '#5c1424',
            'font' => 'Cormorant Garamond',
            'shop' => 'perf',
            'poster' => '/site/work/perfume.jpg',
            'video' => '/site/video/perfume.mp4',
            'images' => 3,
            'reels' => [],
        ],
    ];
}
