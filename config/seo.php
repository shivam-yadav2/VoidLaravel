<?php

/*
| The fixed pages: what they are called in the admin, and the title and
| description search engines get until somebody writes better ones at
| /admin/seo. `image` is the picture shown when the page is shared.
*/

return [
    'pages' => [
        'home' => [
            'label' => 'Home', 'route' => 'home', 'image' => 'block/share/home.jpg',
            'title' => 'Website, App and Custom Software Company in Lucknow',
            'description' => 'Voidlayer designs and builds websites, mobile apps, ERP, CRM and automation for growing businesses. One small senior team in Lucknow, working across India.',
        ],
        'services' => [
            'label' => 'Services', 'route' => 'services', 'image' => 'block/share/services.jpg',
            'title' => 'Web Design, App Development, ERP and SEO Services',
            'description' => 'Websites, Android and iOS apps, custom ERP, CRM and HRMS software, automation, hosting and SEO. Take one service or all of them, made by one team.',
        ],
        'about' => [
            'label' => 'About', 'route' => 'about', 'image' => 'block/share/about.jpg',
            'title' => 'About Us, a Senior Software Team in Lucknow',
            'description' => 'Voidlayer is a small, senior software team in Lucknow. The people who plan your project design it, build it and support it after launch.',
        ],
        'contact' => [
            'label' => 'Contact', 'route' => 'contact', 'image' => 'block/share/contact.jpg',
            'title' => 'Contact Us, Start a Project',
            'description' => 'Tell us what you are building. A senior team member reads every message and replies within one business day. Call, WhatsApp or write.',
        ],
        'blog.index' => [
            'label' => 'Journal', 'route' => 'blog.index', 'image' => 'block/share/journal.jpg',
            'title' => 'Journal, Guides to Business Software',
            'description' => 'Plain guides to gym, restaurant, retail and cloud software, automation and AI: what the systems do, what to look for and where to begin.',
        ],
        'products.index' => [
            'label' => 'Products', 'route' => 'products.index', 'image' => 'block/share/solaros.jpg',
            'title' => 'Our Products',
            'description' => 'Software products designed, built and run by Voidlayer.',
        ],
        'work.index' => [
            'label' => 'Work', 'route' => 'work.index', 'image' => 'block/share/home.jpg',
            'title' => 'Our Work',
            'description' => 'Websites and software designed and built by Voidlayer.',
        ],
    ],

    // Share pictures for pages that come from the admin.
    'covers' => ['solaros' => 'block/share/solaros.jpg'],

    'robots' => "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /quote/",
];
