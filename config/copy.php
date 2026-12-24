<?php

/*
| The website's own words, editable at /admin/text.
|
| tab => [label, route for "View page", sections => [heading => fields]]
| field => [label, type, original text]
|   text      one line
|   textarea  a paragraph
|   lines     one item per line
|   pairs     "Question | Answer", one per line
|
| Leaving a field empty in the admin brings the original text back. The six
| layers, the stages and the two ways to work are lists in config/studio.php;
| App\Support\Copy adds a field for each of their texts to these tabs.
*/

return [
    'home' => ['label' => 'Home', 'route' => 'home', 'sections' => [
        'First screen' => [
            'home_title' => ['Headline', 'text', 'Websites people walk into. Software that runs the shop.'],
            'home_text' => ['Text', 'textarea', 'Voidlayer is a small, senior team in Lucknow. We design and build both, and we stay on after launch.'],
            'home_walk' => ['First button', 'text', 'Walk down the lane'],
        ],
        'The empty shop' => [
            'home_own_title' => ['Heading', 'text', 'This one is empty. Put your name up.'],
            'home_own_button' => ['Button', 'text', 'Take this shop'],
        ],
        'Six layers' => [
            'home_layers_title' => ['Heading', 'text', 'Behind every shutter there are six layers'],
        ],
        'How a shop gets built' => [
            'home_how_title' => ['Heading', 'text', 'How a shop gets built'],
        ],
        'Other headings' => [
            'home_solar_title' => ['SolarOS band, heading', 'text', 'SolarOS is the shop we run ourselves'],
            'home_solar_text' => ['SolarOS band, text', 'textarea', 'One system for solar installation companies, from the first enquiry to the warranty call. We built it, and we operate it every day.'],
            'home_reels_title' => ['Reels, heading', 'text', 'Every site leaves with its own reel'],
            'home_reels_text' => ['Reels, text', 'textarea', 'Cut for Instagram, so there is something to post the day you open.'],
            'home_words_title' => ['Testimonials, heading', 'text', 'What shopkeepers say'],
            'home_faq_title' => ['FAQ, heading', 'text', 'Things people ask at the door'],
        ],
    ]],
    'services' => ['label' => 'Services', 'route' => 'services', 'sections' => [
        'Top of the page' => [
            'services_title' => ['Heading', 'text', 'What we do, layer by layer'],
            'services_text' => ['Text', 'textarea', 'Take one layer or all six. They are designed to fit on top of each other.'],
        ],
        'Other headings' => [
            'services_more_title' => ['Extra services, heading', 'text', 'We also do'],
            'services_how_title' => ['Stages, heading', 'text', 'How it runs'],
            'services_tech_title' => ['Tools, heading', 'text', 'What we build with'],
        ],
    ]],
    'about' => ['label' => 'About', 'route' => 'about', 'sections' => [
        'About' => [
            'about_title' => ['Heading', 'text', 'One small, senior team, start to finish'],
            'about_lead' => ['Large text', 'textarea', 'Voidlayer started because good businesses were running on spreadsheets, notebooks and somebody\'s memory.'],
            'about_story' => ['Story', 'lines', "So we began building software that fits how people already work. One team takes a project from the first conversation to the day it goes live, and the same team supports it afterwards.\nThe same businesses often have a beautiful shop and a website that looks like everyone else's. That is why there is a lane on our home page. The shopfront and the back office belong together, and we build both."],
            'about_values_title' => ['Values, heading', 'text', 'How we like to work'],
        ],
    ]],
    'solaros' => ['label' => 'SolarOS', 'route' => null, 'sections' => [
        'Top of the page' => [
            'solaros_text' => ['Text', 'textarea', 'ERP, CRM and customer portal for solar EPC companies. One workspace holds the lead, the project, the money and the service call.'],
            'solaros_live_title' => ['Screens, heading', 'text', 'Live, and in daily use'],
            'solaros_live_text' => ['Screens, text', 'textarea', 'These are real screens from the SolarOS site. Open it to see the plans and book a walkthrough.'],
        ],
        'One rooftop, start to finish' => [
            'solaros_flow_title' => ['Heading', 'text', 'One rooftop, start to finish'],
        ],
        'What is inside' => [
            'solaros_modules_title' => ['Heading', 'text', 'What is inside'],
            'solaros_modules' => ['Modules', 'lines', "Lead-to-project CRM\nSolar project execution\nPayments and expenses\nProfit by customer\nCustomer portal, web and Android\nRoles, permissions and audit trail\nTeam, attendance and payroll\nAfter-sales service"],
        ],
        'Questions' => [
            'solaros_faq_title' => ['Heading', 'text', 'Before you switch'],
            'solaros_faq' => ['Questions and answers', 'pairs', "Can we start with our existing data? | Yes. Onboarding maps your current spreadsheets and processes into SolarOS.\nCan several companies share one platform? | Yes. Each company has its own records, branding, users and permissions.\nWhat do our customers see? | Project status, payments, invoices, warranties, documents and requests, on the web and on Android.\nAre plans flexible? | Yes. Packages control projects, users and modules, and custom enterprise packages are available on request."],
        ],
    ]],
    'other' => ['label' => 'Work, Journal, Contact', 'route' => 'contact', 'sections' => [
        'Work' => [
            'work_title' => ['Heading', 'text', 'The work'],
            'work_text' => ['Text', 'textarea', '', 'Left empty, the site counts the projects itself: “Seven sites, seven trades…”'],
        ],
        'Journal' => [
            'journal_title' => ['Heading', 'text', 'Journal'],
            'journal_text' => ['Text', 'textarea', 'Plain guides to running a business on better software.'],
        ],
        'Contact' => [
            'contact_title' => ['Heading', 'text', 'Tell us about your shop'],
            'contact_text' => ['Text', 'textarea', 'A senior team member reads every message. You hear back within one business day.'],
            'contact_aside_title' => ['Yellow card, heading', 'text', 'Or just call'],
        ],
        'Bottom of every page' => [
            'footer_title' => ['Heading', 'text', 'The lane has room for one more'],
            'footer_note' => ['Small print', 'text', 'Portfolio brands are samples.'],
        ],
    ]],
];
