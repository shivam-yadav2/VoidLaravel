<?php

/*
|--------------------------------------------------------------------------
| Site defaults
|--------------------------------------------------------------------------
|
| Fallbacks used whenever the matching row in the `settings` table is missing
| or blank. Admin edits at /admin/settings write to the database and take
| precedence; these keep the site rendering correctly on a fresh install.
|
*/

return [

    'defaults' => [
        // Identity
        'site_name' => 'Void Layer',
        'site_tagline' => 'websites, apps and business software',
        'site_description' => 'Voidlayer designs and builds websites, mobile apps, ERP, CRM and automation for growing businesses, from Lucknow, India.',
        'site_og_image' => 'block/share/home.jpg',

        // Contact
        'contact_email' => 'hello@voidlayer.in',
        'contact_phone' => '+91 94157 29564',
        'contact_phone_link' => '+919415729564',
        'contact_address' => 'Lucknow, Uttar Pradesh',
        'contact_address_note' => 'Remote-friendly, working with clients everywhere',
        'contact_hours' => 'Mon–Sat, 10 AM – 7 PM IST',

        // Social
        'social_instagram' => 'https://www.instagram.com/voidlayer.in',
        'social_linkedin' => 'https://www.linkedin.com/company/voidlayer-software-solutions',
        'social_whatsapp' => 'https://wa.me/919415729564',
        'social_facebook' => '',
        'social_twitter' => '',

        // Pages
        'show_work' => '0',

        // Search engines
        'title_ending' => '| Void Layer',
        'verify_google' => '',
        'verify_bing' => '',
        'verify_meta' => '',
        'verify_pinterest' => '',
        'robots_txt' => '',

        // Business details for Google (structured data)
        'org_type' => 'ProfessionalService',
        'org_legal_name' => '',
        'org_street' => '',
        'org_postcode' => '',
        'org_latitude' => '',
        'org_longitude' => '',
        'org_hours' => 'Mo-Sa 10:00-19:00',
        'org_price_range' => '',
        'org_areas' => 'Lucknow
Uttar Pradesh
India',
        'org_founded' => '',

        // Tracking and form protection. All optional, each stays off until it is filled in.
        'gtm_id' => '',
        'tracking_wait' => '1',
        'google_analytics_id' => '',
        'meta_pixel_id' => '',
        'recaptcha_site_key' => '',
        'recaptcha_secret_key' => '',
        'custom_head_code' => '',
        'custom_body_start_code' => '',
        'custom_body_code' => '',

        // Notifications
        'lead_notification_email' => '',
        'lead_auto_reply' => '0',
        'lead_auto_reply_subject' => 'We have your message',
        'lead_auto_reply_text' => "Hello,\n\nThank you for writing to Voidlayer. Your message has reached us, and a senior team member will reply within one business day.\n\nIf it is urgent, call or WhatsApp us on +91 94157 29564.\n\nVoidlayer, Lucknow\nhttps://voidlayer.in",

        // Quotations
        'quote_prefix' => 'VL',
        'quote_business_name' => '',
        'quote_address' => '',
        'quote_gstin' => '',
        'quote_gst_rate' => '0',
        'quote_payment' => '',
        'quote_terms' => "50% to start, the rest before launch.\nTwo rounds of changes are included.\nDomain, hosting and paid services are billed at cost.",

        // "Page not found" (404) page
        'not_found_title' => 'Page not found',
        'not_found_message' => 'The page you were looking for doesn’t exist or has moved. Try one of these instead.',
    ],

    /*
    | Fields of the admin settings screens: one section per group.
    | `screen` is where a group is shown: /admin/settings, or a tab of
    | /admin/seo/settings (see SettingController::SCREENS).
    */
    'groups' => [
        'identity' => [
            'screen' => 'settings',
            'label' => 'Site identity',
            'fields' => [
                'site_name' => ['label' => 'Site name', 'type' => 'text'],
                'site_tagline' => ['label' => 'Tagline', 'type' => 'text'],
                'site_description' => ['label' => 'Default meta description', 'type' => 'textarea', 'help' => 'Used for SEO on pages without their own description.'],
            ],
        ],
        'contact' => [
            'screen' => 'settings',
            'label' => 'Contact details',
            'fields' => [
                'contact_email' => ['label' => 'Email', 'type' => 'email'],
                'contact_phone' => ['label' => 'Phone (display)', 'type' => 'text'],
                'contact_phone_link' => ['label' => 'Phone (dial format)', 'type' => 'text', 'help' => 'Used in tel: links, e.g. +919415729564'],
                'contact_address' => ['label' => 'Address', 'type' => 'text'],
                'contact_address_note' => ['label' => 'Address note', 'type' => 'text'],
                'contact_hours' => ['label' => 'Support hours', 'type' => 'text', 'help' => 'Shown on the contact page and FAQ, e.g. Mon–Sat, 10 AM – 7 PM IST'],
            ],
        ],
        'emails' => [
            'screen' => 'settings',
            'label' => 'Lead emails',
            'fields' => [
                'lead_notification_email' => ['label' => 'Send new leads to', 'type' => 'email', 'help' => 'Every contact-form message is emailed here. Leave blank to use the contact email above.'],
                'lead_auto_reply' => ['label' => 'Automatic reply', 'type' => 'toggle', 'help' => 'Sends the text below to everyone who fills in the form, at most once a day per address.'],
                'lead_auto_reply_subject' => ['label' => 'Reply subject', 'type' => 'text'],
                'lead_auto_reply_text' => ['label' => 'Reply text', 'type' => 'textarea'],
            ],
        ],
        'quotes' => [
            'screen' => 'settings',
            'label' => 'Quotations',
            'fields' => [
                'quote_business_name' => ['label' => 'Business name on the PDF', 'type' => 'text', 'help' => 'Your registered name. Blank uses the site name.'],
                'quote_gstin' => ['label' => 'Your GSTIN', 'type' => 'text', 'help' => 'Printed only when filled in.'],
                'quote_address' => ['label' => 'Billing address', 'type' => 'textarea', 'help' => 'Blank uses the address above.'],
                'quote_payment' => ['label' => 'How to pay', 'type' => 'textarea', 'help' => 'Bank account or UPI ID, printed under the total.'],
                'quote_terms' => ['label' => 'Usual terms', 'type' => 'textarea', 'help' => 'One per line. Every new quotation starts with these, and you can change them on each one.'],
                'quote_prefix' => ['label' => 'Number starts with', 'type' => 'text', 'help' => 'VL gives VL-2026-001, VL-2026-002 and so on.'],
                'quote_gst_rate' => ['label' => 'Usual GST %', 'type' => 'text', 'help' => '0 or 18.'],
            ],
        ],
        'social' => [
            'screen' => 'settings',
            'label' => 'Social links',
            'fields' => [
                'social_instagram' => ['label' => 'Instagram URL', 'type' => 'url'],
                'social_linkedin' => ['label' => 'LinkedIn URL', 'type' => 'url'],
                'social_whatsapp' => ['label' => 'WhatsApp URL', 'type' => 'url'],
                'social_facebook' => ['label' => 'Facebook URL', 'type' => 'url'],
                'social_twitter' => ['label' => 'X / Twitter URL', 'type' => 'url'],
            ],
        ],
        'pages' => [
            'screen' => 'settings',
            'label' => 'Pages',
            'fields' => [
                'show_work' => ['label' => 'Show the Work pages', 'type' => 'toggle', 'help' => 'Off: /work sends visitors to the contact page to book a walkthrough, and Google does not list it. On: Work is in the menu.'],
            ],
        ],
        'not_found' => [
            'screen' => 'settings',
            'label' => '“Page not found” page',
            'fields' => [
                'not_found_title' => ['label' => 'Heading', 'type' => 'text', 'help' => 'Shown when someone opens a link that doesn’t exist (404).'],
                'not_found_message' => ['label' => 'Message', 'type' => 'textarea'],
            ],
        ],
        'spam' => [
            'screen' => 'settings',
            'label' => 'Contact form protection',
            'fields' => [
                'recaptcha_site_key' => ['label' => 'reCAPTCHA v2 site key', 'type' => 'text', 'help' => 'From google.com/recaptcha/admin. Adds a checkbox to the contact form. Leave blank to switch it off.'],
                'recaptcha_secret_key' => ['label' => 'reCAPTCHA v2 secret key', 'type' => 'text'],
            ],
        ],

        'tags' => [
            'screen' => 'tracking',
            'label' => 'Tag Manager and trackers',
            'fields' => [
                'gtm_id' => ['label' => 'Google Tag Manager', 'type' => 'text', 'help' => 'GTM-XXXXXXX for the whole site. A page can add its own, use only its own, or switch it off: SEO, Pages, Tracking.'],
                'google_analytics_id' => ['label' => 'Google Analytics', 'type' => 'text', 'help' => 'G-XXXXXXXXXX. Leave blank if Analytics already runs inside Tag Manager, or visits are counted twice.'],
                'meta_pixel_id' => ['label' => 'Meta Pixel', 'type' => 'text', 'help' => 'The number of your pixel. Leave blank if it runs inside Tag Manager.'],
                'tracking_wait' => ['label' => 'Ask visitors first', 'type' => 'toggle', 'help' => 'On: a small box asks for permission and nothing above loads before Accept. Off: everything loads at once and nobody is asked.'],
            ],
        ],
        'code' => [
            'screen' => 'tracking',
            'label' => 'Code on every page',
            'fields' => [
                'custom_head_code' => ['label' => 'Inside <head>', 'type' => 'code', 'help' => 'Runs on every page at once, without asking the visitor. Only paste code you trust.'],
                'custom_body_start_code' => ['label' => 'Right after <body>', 'type' => 'code'],
                'custom_body_code' => ['label' => 'Before </body>', 'type' => 'code', 'help' => 'Chat boxes usually go here.'],
            ],
        ],
        'verify' => [
            'screen' => 'google',
            'label' => 'Prove this site is yours',
            'fields' => [
                'verify_google' => ['label' => 'Google Search Console', 'type' => 'text', 'help' => 'Choose “HTML tag” there and paste the tag or its code.'],
                'verify_bing' => ['label' => 'Bing Webmaster Tools', 'type' => 'text'],
                'verify_meta' => ['label' => 'Meta (Facebook) domain', 'type' => 'text'],
                'verify_pinterest' => ['label' => 'Pinterest', 'type' => 'text'],
            ],
        ],
        'search' => [
            'screen' => 'google',
            'label' => 'Search results and crawlers',
            'fields' => [
                'title_ending' => ['label' => 'Title ending', 'type' => 'text', 'help' => 'Added after every page title that doesn’t name the company, like “| Void Layer”.'],
                'robots_txt' => ['label' => 'robots.txt', 'type' => 'code', 'help' => 'Tells crawlers where they may go. Leave blank for the usual one. The sitemap line is added for you.'],
            ],
        ],
        'business' => [
            'screen' => 'business',
            'label' => 'Business details',
            'fields' => [
                'org_type' => ['label' => 'Kind of business', 'type' => 'select', 'options' => ['ProfessionalService' => 'Professional service, with an office', 'LocalBusiness' => 'Local business', 'Organization' => 'Company without a public office']],
                'org_legal_name' => ['label' => 'Registered name', 'type' => 'text'],
                'org_street' => ['label' => 'Street address', 'type' => 'text', 'help' => 'City and state come from Settings, Contact details.'],
                'org_postcode' => ['label' => 'PIN code', 'type' => 'text'],
                'org_latitude' => ['label' => 'Latitude', 'type' => 'text', 'help' => 'Right-click your office in Google Maps to copy both numbers.'],
                'org_longitude' => ['label' => 'Longitude', 'type' => 'text'],
                'org_hours' => ['label' => 'Opening hours', 'type' => 'textarea', 'help' => 'One per line, like Mo-Sa 10:00-19:00'],
                'org_areas' => ['label' => 'Areas you serve', 'type' => 'textarea', 'help' => 'One per line.'],
                'org_price_range' => ['label' => 'Price range', 'type' => 'text', 'help' => 'Optional, like ₹₹ or ₹25,000 to ₹15 lakh'],
                'org_founded' => ['label' => 'Founded', 'type' => 'text', 'help' => 'Year or date, like 2024 or 2024-05-01'],
            ],
        ],
    ],
];
