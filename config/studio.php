<?php

/*
| Fixed copy of the public site: the six service layers, how a project
| runs, and the SolarOS page. Everything else (portfolio, products, blog,
| FAQ, values, tech list, contact details) is edited in the admin.
*/

return [
    'layers' => [
        [
            'sign' => 'The sign',
            'short' => 'Getting found',
            'text' => 'People look you up before they walk in. We look after what they find.',
            'points' => [
                'SEO audits and on-page work',
                'Local search',
                'Google and Meta ads',
                'Social content and landing pages',
            ],
            'title' => 'Digital marketing and SEO',
            'image' => 'site/img/L0.webp',
            'color' => '#ff5a36',
            'ink' => '#1d0a33',
        ],
        [
            'sign' => 'The shopfront',
            'short' => 'Websites',
            'text' => 'The part your customer sees. It can be a clean business site or a 3D story like the ones in this lane.',
            'points' => ['Business websites', '3D and scroll stories', 'E-commerce', 'CMS and admin panels'],
            'title' => 'Web development',
            'image' => 'site/img/L1.webp',
            'color' => '#ffc21a',
            'ink' => '#161a4d',
        ],
        [
            'sign' => 'The counter',
            'short' => 'Apps and portals',
            'text' => 'Where people order, pay, book and check on things, from their own phone.',
            'points' => ['Android and iOS apps', 'Customer portals', 'Payments and notifications', 'Works offline'],
            'title' => 'App development',
            'image' => 'site/img/L2.webp',
            'color' => '#e0206f',
            'ink' => '#ffffff',
        ],
        [
            'sign' => 'The back office',
            'short' => 'ERP, CRM and HRMS',
            'text' => 'The registers and spreadsheets, turned into one system that fits how you already work.',
            'points' => [
                'Roles and approvals',
                'Reports and dashboards',
                'Attendance and payroll',
                'Data moved in from your sheets',
            ],
            'title' => 'Custom software',
            'image' => 'site/img/L3.webp',
            'color' => '#35c2b0',
            'ink' => '#161a4d',
        ],
        [
            'sign' => 'The wiring',
            'short' => 'Automation and AI',
            'text' => 'The jobs somebody repeats every day, done by the system.',
            'points' => ['Workflow automation', 'AI assistants', 'API and tool integrations', 'Alerts and follow-ups'],
            'title' => 'Business automation',
            'image' => 'site/img/L4.webp',
            'color' => '#b79ce8',
            'ink' => '#161a4d',
        ],
        [
            'sign' => 'The keys',
            'short' => 'Care after launch',
            'text' => 'We run what we build. You hold the code, the accounts and the documents.',
            'points' => [
                'Hosting and monitoring',
                'Backups and security reviews',
                'Fixes and new features',
                'Training for your team',
            ],
            'title' => 'Support and maintenance',
            'image' => 'site/img/L5.webp',
            'color' => '#2741d0',
            'ink' => '#ffffff',
        ],
    ],
    'stages' => [
        [
            'title' => 'Discovery and scope',
            'text' => 'We learn how the business runs, then fix what will be built, by when and for how much.',
        ],
        [
            'title' => 'Design and prototype',
            'text' => 'You click through the design and approve it before any code is written.',
        ],
        [
            'title' => 'Build and iterate',
            'text' => 'Fixed sprints with a live demo every week, so you see working software early.',
        ],
        [
            'title' => 'Launch and operate',
            'text' => 'We move your data, train your team and stay on to run it with you.',
        ],
    ],
    'deals' => [
        [
            'title' => 'Fixed scope',
            'text' => 'You know what you need. We agree the requirements, the date and the price, then build it.',
            'for' => 'Good for a website, a first version, or one clear system.',
        ],
        [
            'title' => 'Retainer and support',
            'text' => 'A dedicated team on call for updates, new features and maintenance.',
            'for' => 'Good for software your staff uses every day.',
        ],
    ],
    'solaros' => [
        'stages' => [
            [
                'title' => 'Capture and qualify',
                'points' => ['Website enquiry', 'CRM lead', 'Follow-ups', 'Proposal'],
                'color' => '#fff0c2',
            ],
            [
                'title' => 'Plan and procure',
                'points' => ['System design', 'Project creation', 'Bill of quantities', 'Inventory'],
                'color' => '#ffdf80',
            ],
            [
                'title' => 'Execute and collect',
                'points' => ['Daily progress reports', 'DISCOM stages', 'Milestone payments', 'Site expenses'],
                'color' => '#ffc21a',
            ],
            [
                'title' => 'Serve and grow',
                'points' => ['Customer portal', 'Warranty', 'Tickets', 'Referrals'],
                'color' => '#ffa51a',
            ],
        ],
        'modules' => [
            'Lead-to-project CRM',
            'Solar project execution',
            'Payments and expenses',
            'Profit by customer',
            'Customer portal, web and Android',
            'Roles, permissions and audit trail',
            'Team, attendance and payroll',
            'After-sales service',
        ],
    ],
];
