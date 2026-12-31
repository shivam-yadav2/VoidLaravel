<?php

/*
| The website's own words, editable at /admin/text.
|
| tab => [label, route for "View page", sections => [heading => fields]]
| field => [label, type, original text, help]
|   text      one line
|   textarea  a paragraph
|   lines     one item per line
|   pairs     "Left | Right", one per line
|
| Leaving a field empty in the admin brings the original text back. Anything
| that comes as a list with a fixed shape (the six layers, the services, the
| stages) lives in config/studio.php; App\Support\Copy adds a field for each
| of their texts to these tabs.
*/

return [
    'home' => ['label' => 'Home', 'route' => 'home', 'sections' => [
        'First screen' => [
            'home_title' => ['Headline', 'text', 'Good all the way down.'],
            'home_text' => ['Text', 'textarea', 'Voidlayer designs and builds websites, apps and business software. Six layers, one small senior team.'],
        ],
        'The sentence that lights up' => [
            'home_say' => ['Text', 'textarea', 'Anyone can polish the surface. We build the layers underneath with the same care, because your business runs on those.'],
        ],
        'Headings' => [
            'home_make_title' => ['The seven tiles', 'text', 'What we make'],
            'home_yours_title' => ['Colours, heading', 'text', 'Never made twice.'],
            'home_yours_text' => ['Colours, text', 'textarea', 'No templates and no shared themes. Your colours, your words and your way of working decide the design.'],
            'home_light_title' => ['Page weight, heading', 'text', 'Light enough for any phone.'],
            'home_light_text' => ['Page weight, text', 'textarea', 'A premium site shouldn’t need a premium phone. This number is live: it is what your device has downloaded for this page so far.'],
            'home_how_title' => ['Stages, heading', 'text', 'You see it working every week.'],
            'home_words_title' => ['Testimonials, heading', 'text', 'What clients say'],
        ],
        'The details' => [
            'home_specs_title' => ['Heading', 'text', 'The details'],
            'home_specs' => ['Rows', 'pairs', "Time | A simple website takes 1 to 2 weeks. A full management system or web app takes 4 to 8.\nPrice | Quoted for your project after we understand it, with no hidden costs.\nOwnership | You hold the code, the accounts and the documents.\nIndustries | Gyms, restaurants, stores, solar, and any business that has outgrown its spreadsheets.\nSupport | Fixes, updates and new features after launch, for as long as you want us.\nTeam | Small and senior, in Lucknow, Uttar Pradesh.", 'One per line: the name, then |, then the text.'],
            'home_show_title' => ['See our work, heading', 'text', 'Want to see our work?'],
            'home_show_text' => ['See our work, text', 'textarea', 'We walk you through it on a call. Client designs stay off this page, so yours never becomes someone else’s template.'],
            'home_show_button' => ['See our work, button', 'text', 'Book a walkthrough'],
        ],
    ]],
    'services' => ['label' => 'Services', 'route' => 'services', 'sections' => [
        'Top of the page' => [
            'services_title' => ['Heading', 'text', 'Take one layer, or all of them.'],
            'services_text' => ['Text', 'textarea', 'Every layer is made to fit the next. Switch off what you don’t need and watch the product change.'],
        ],
        'What we build with' => [
            'services_tools_title' => ['Heading', 'text', 'What we build with'],
            'services_tools' => ['Rows', 'pairs', "Design | Figma, Adobe XD, Illustrator, Photoshop\nWebsites | Next.js, React, Tailwind CSS, GSAP, WordPress, Shopify\nSoftware | Laravel, Node.js, TypeScript, JavaScript\nData and hosting | PostgreSQL, MongoDB, AWS, Git", 'One per line: the name, then |, then the text.'],
        ],
    ]],
    'about' => ['label' => 'About', 'route' => 'about', 'sections' => [
        'About' => [
            'about_title' => ['Heading', 'text', 'One small, senior team, start to finish.'],
            'about_say' => ['The sentence that lights up', 'textarea', 'Voidlayer started because good businesses were running on spreadsheets, notebooks and somebody’s memory.'],
            'about_story' => ['Story', 'lines', "So we began building software that fits how people already work. One team takes a project from the first conversation to the day it goes live, and the same team supports it afterwards.\nThe same businesses often have a beautiful shop and a website that looks like everyone else’s. The shopfront and the back office belong together, and we build both.", 'Two paragraphs, one per line.'],
            'about_facts' => ['Facts', 'pairs', "Who you deal with | The people who design and build it, from the first call to support.\nFirst reply | Within one business day. A senior team member reads every message.\nWhile we build | A live demo every week.\nWhat you keep | The code, the accounts and the documents.\nLanguages | English and Hindi.\nStudio | Lucknow, Uttar Pradesh. Open Monday to Saturday, 10 AM to 7 PM.", 'One per line: the name, then |, then the text.'],
        ],
    ]],
    'solaros' => ['label' => 'SolarOS', 'route' => null, 'sections' => [
        'Top of the page' => [
            'solaros_text' => ['Text', 'textarea', 'ERP, CRM and customer portal for solar EPC companies. One workspace holds the lead, the project, the money and the service call.'],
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
    'other' => ['label' => 'Journal, Contact, Work', 'route' => 'contact', 'sections' => [
        'Journal' => [
            'journal_title' => ['Heading', 'text', 'Journal'],
            'journal_text' => ['Text', 'textarea', 'Plain guides to running a business on better software.'],
        ],
        'Contact' => [
            'contact_title' => ['Heading', 'text', 'Tell us about your business.'],
            'contact_text' => ['Text', 'textarea', 'A senior team member reads every message. You hear back within one business day.'],
            'contact_thanks_title' => ['After sending, heading', 'text', 'Thank you.'],
            'contact_thanks_text' => ['After sending, text', 'textarea', 'We will read this and reply within one business day.'],
            'contact_faq_title' => ['Questions, heading', 'text', 'Before you write'],
        ],
        'Bottom of every page' => [
            'closing_title' => ['Heading', 'text', 'Let’s build yours.'],
        ],
        'Work (only when the Work pages are switched on)' => [
            'work_title' => ['Heading', 'text', 'Work'],
            'work_text' => ['Text', 'textarea', 'Some of what we have designed and built.'],
        ],
    ]],
];
