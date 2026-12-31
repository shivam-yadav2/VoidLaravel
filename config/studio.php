<?php

/*
| Lists drawn by the design. Their shape is fixed: each layer is a part of the
| 3D object, each service switches one part on or off. The words here are the
| originals; edits made at /admin/text win.
*/

return [
    // Home: the object opens from the glass down to the body.
    'layers' => [
        ['title' => 'What people see', 'name' => 'Websites', 'text' => 'The first thing a customer meets. Clear, fast, and drawn for one business only.'],
        ['title' => 'What people touch', 'name' => 'Apps and portals', 'text' => 'Where they order, pay, book and check on things, from their own phone.'],
        ['title' => 'How the work runs', 'name' => 'ERP, CRM and HRMS', 'text' => 'Registers and spreadsheets, turned into one system that fits how you already work.'],
        ['title' => 'What runs by itself', 'name' => 'Automation and AI', 'text' => 'The jobs somebody repeats every day, done by the system.'],
        ['title' => 'What you keep', 'name' => 'Your data', 'text' => 'Moved in from your sheets, backed up, and yours to take anywhere.'],
        ['title' => 'What holds it together', 'name' => 'Care after launch', 'text' => 'Hosting, security and support, from the people who built it.'],
    ],

    // Home: "What we make". `pic` is the picture the tile plays on (see resources/js/home/tiles.js).
    'tiles' => [
        ['pic' => 'site', 'style' => '--bg:#c3cdfb', 'wide' => true, 'title' => 'Websites', 'text' => 'Business sites, online stores and product stories, with an admin panel your team can use.'],
        ['pic' => 'app', 'style' => '--bg:#cfd3da', 'wide' => true, 'title' => 'Apps and portals', 'text' => 'Android, iOS and customer portals. Payments, notifications, and they keep working offline.'],
        ['pic' => 'biz', 'style' => '--bg:#070b24;--c:#fff', 'wide' => false, 'title' => 'Business software', 'text' => 'Roles and approvals, reports, attendance and payroll in one place.'],
        ['pic' => 'ai', 'style' => '--bg:#0f0907;--c:#fff', 'wide' => false, 'title' => 'Automation and AI', 'text' => 'Workflows, assistants, integrations, alerts and follow-ups.'],
        ['pic' => 'care', 'style' => '--bg:#dfe2e6', 'wide' => false, 'title' => 'Hosting and care', 'text' => 'Monitoring, backups, security reviews, fixes and training.'],
        ['pic' => 'seek', 'style' => '', 'wide' => true, 'title' => 'Getting found', 'text' => 'SEO, local search, Google and Meta ads, and the landing pages behind them.'],
        ['pic' => 'solar', 'style' => '', 'wide' => true, 'title' => 'We use what we build', 'text' => 'SolarOS is our own product: one system for solar installation companies, from the first enquiry to the warranty call. We run it every day.'],
    ],

    'stages' => [
        ['title' => 'Scope', 'text' => 'We learn how the business runs, then fix what will be built, by when and for how much.'],
        ['title' => 'Prototype', 'text' => 'You click through the design and approve it before any code is written.'],
        ['title' => 'Build', 'text' => 'Fixed sprints with a live demo every week, so you see working software early.'],
        ['title' => 'Launch', 'text' => 'We move your data, train your team and stay on to run it with you.'],
    ],

    'deals' => [
        ['title' => 'Fixed scope', 'text' => 'You know what you need. We agree the requirements, the date and the price, then build it.', 'for' => 'Good for a website, a first version, or one clear system.'],
        ['title' => 'Retainer', 'text' => 'A dedicated team on call for updates, new features and maintenance.', 'for' => 'Good for software your staff uses every day.'],
    ],

    // Services: `key` ties each one to a part of the object and to /contact?parts=…
    'services' => [
        ['key' => 'seo', 'title' => 'Getting found', 'text' => 'People look you up before they walk in. We look after what they find.', 'points' => ['SEO audits and on-page work', 'Local search', 'Google and Meta ads', 'Social content and landing pages']],
        ['key' => 'web', 'title' => 'Websites', 'text' => 'The part your customer sees. It can be a clean business site or a story that opens as people scroll.', 'points' => ['Business websites', '3D and scroll stories', 'E-commerce', 'CMS and admin panels']],
        ['key' => 'app', 'title' => 'Apps', 'text' => 'Where people order, pay, book and check on things, from their own phone.', 'points' => ['Android and iOS apps', 'Customer portals', 'Payments and notifications', 'Works offline']],
        ['key' => 'biz', 'title' => 'Business software', 'text' => 'The registers and spreadsheets, turned into one system that fits how you already work.', 'points' => ['Roles and approvals', 'Reports and dashboards', 'Attendance and payroll', 'Data moved in from your sheets']],
        ['key' => 'auto', 'title' => 'Automation', 'text' => 'The jobs somebody repeats every day, done by the system.', 'points' => ['Workflow automation', 'AI assistants', 'API and tool integrations', 'Alerts and follow-ups']],
        ['key' => 'host', 'title' => 'Hosting and data', 'text' => 'Kept running, watched and backed up. You hold the code, the accounts and the documents.', 'points' => ['Hosting and monitoring', 'Backups', 'Security reviews', 'Moving from your old system']],
        ['key' => 'care', 'title' => 'Support', 'text' => 'We run what we build, and stay on after launch.', 'points' => ['Fixes', 'New features', 'Training for your team', 'One team from start to finish']],
    ],

    'solaros' => [
        'stages' => [
            ['title' => 'Capture and qualify', 'points' => ['Website enquiry', 'CRM lead', 'Follow-ups', 'Proposal']],
            ['title' => 'Plan and procure', 'points' => ['System design', 'Project creation', 'Bill of quantities', 'Inventory']],
            ['title' => 'Execute and collect', 'points' => ['Daily progress reports', 'DISCOM stages', 'Milestone payments', 'Site expenses']],
            ['title' => 'Serve and grow', 'points' => ['Customer portal', 'Warranty', 'Tickets', 'Referrals']],
        ],
    ],

    // Card pictures of products that have a designed page: slug => file in public.
    'product_cards' => ['solaros' => 'block/sol_noon.webp'],

    // Pictures a guide can use when it has no photo of its own: file is a .webp in public/block.
    'covers' => [
        'gym' => ['label' => 'Gym', 'file' => 'cov_gym'],
        'food' => ['label' => 'Restaurant', 'file' => 'cov_food'],
        'shop' => ['label' => 'Shop', 'file' => 'cov_shop'],
        'ai' => ['label' => 'Automation and AI', 'file' => 't_ai'],
        'cloud' => ['label' => 'Hosting and data', 'file' => 't_care'],
        'board' => ['label' => 'Business software', 'file' => 't_biz'],
        'keys' => ['label' => 'Apps', 'file' => 't_app'],
        'glass' => ['label' => 'Websites', 'file' => 't_site'],
    ],
];
