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
        'site_tagline' => 'Custom software, ERP & HRMS, and AI-powered automation',
        'site_description' => 'Void Layer helps businesses streamline operations through custom software, ERP & HRMS systems, web applications and AI-powered automation.',
        'site_og_image' => 'site/img/share.jpg',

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

        // Footer
        'footer_support_text' => 'Our support team is here to help you every step of the way. Whether you have questions, need assistance, or face any issues, we provide timely and reliable solutions to ensure a smooth experience.',
        'footer_tagline' => 'Built with intent and a little glow.',

        // Integrations — all optional, features stay off until an admin fills these in.
        'google_analytics_id' => '',
        'meta_pixel_id' => '',
        'recaptcha_site_key' => '',
        'recaptcha_secret_key' => '',
        'custom_head_code' => '',
        'custom_body_code' => '',
        'csp_extra_domains' => '',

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
    | Fixed pages whose meta tags are editable at /admin/seo. Content pages and
    | blog posts are excluded — they carry their own meta fields on their own
    | edit screens.
    */
    'seo_pages' => [
        'home' => ['label' => 'Home', 'route' => 'home'],
        'work.index' => ['label' => 'Work', 'route' => 'work.index'],
        'services' => ['label' => 'Services', 'route' => 'services'],
        'about' => ['label' => 'About', 'route' => 'about'],
        'contact' => ['label' => 'Contact', 'route' => 'contact'],
        'products.index' => ['label' => 'Products', 'route' => 'products.index'],
        'blog.index' => ['label' => 'Blog index', 'route' => 'blog.index'],
    ],

    /*
    | Groups rendered as sections on the admin settings screen.
    | label => [key => [label, type, help]]
    */
    'groups' => [
        'identity' => [
            'label' => 'Site identity',
            'fields' => [
                'site_name' => ['label' => 'Site name', 'type' => 'text'],
                'site_tagline' => ['label' => 'Tagline', 'type' => 'text'],
                'site_description' => ['label' => 'Default meta description', 'type' => 'textarea', 'help' => 'Used for SEO on pages without their own description.'],
            ],
        ],
        'contact' => [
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
            'label' => 'Lead emails',
            'fields' => [
                'lead_notification_email' => ['label' => 'Send new leads to', 'type' => 'email', 'help' => 'Every contact-form message is emailed here. Leave blank to use the contact email above.'],
                'lead_auto_reply' => ['label' => 'Automatic reply', 'type' => 'toggle', 'help' => 'Sends the text below to everyone who fills in the form, at most once a day per address.'],
                'lead_auto_reply_subject' => ['label' => 'Reply subject', 'type' => 'text'],
                'lead_auto_reply_text' => ['label' => 'Reply text', 'type' => 'textarea'],
            ],
        ],
        'quotes' => [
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
            'label' => 'Social links',
            'fields' => [
                'social_instagram' => ['label' => 'Instagram URL', 'type' => 'url'],
                'social_linkedin' => ['label' => 'LinkedIn URL', 'type' => 'url'],
                'social_whatsapp' => ['label' => 'WhatsApp URL', 'type' => 'url'],
                'social_facebook' => ['label' => 'Facebook URL', 'type' => 'url'],
                'social_twitter' => ['label' => 'X / Twitter URL', 'type' => 'url'],
            ],
        ],
        'footer' => [
            'label' => 'Footer',
            'fields' => [
                'footer_support_text' => ['label' => 'Support paragraph', 'type' => 'textarea'],
                'footer_tagline' => ['label' => 'Footer tagline', 'type' => 'text'],
            ],
        ],
        'not_found' => [
            'label' => '“Page not found” page',
            'fields' => [
                'not_found_title' => ['label' => 'Heading', 'type' => 'text', 'help' => 'Shown when someone opens a link that doesn’t exist (404).'],
                'not_found_message' => ['label' => 'Message', 'type' => 'textarea'],
            ],
        ],
        'integrations' => [
            'label' => 'Integrations',
            'fields' => [
                'google_analytics_id' => ['label' => 'Google Analytics ID', 'type' => 'text', 'help' => 'GA4 measurement ID, e.g. G-XXXXXXXXXX. Leave blank to disable.'],
                'meta_pixel_id' => ['label' => 'Meta (Facebook) Pixel ID', 'type' => 'text', 'help' => 'Numeric pixel ID. Leave blank to disable.'],
                'recaptcha_site_key' => ['label' => 'reCAPTCHA v2 site key', 'type' => 'text', 'help' => 'From google.com/recaptcha/admin. Adds a checkbox to the contact form. Leave blank to disable.'],
                'recaptcha_secret_key' => ['label' => 'reCAPTCHA v2 secret key', 'type' => 'text'],
                'custom_head_code' => ['label' => 'Custom code (before </head>)', 'type' => 'textarea', 'help' => 'Raw HTML/JS, e.g. an extra tracking snippet. Runs on every page — only paste code you trust.'],
                'custom_body_code' => ['label' => 'Custom code (before </body>)', 'type' => 'textarea', 'help' => 'Same as above, placed at the end of the page instead.'],
                'csp_extra_domains' => ['label' => 'Extra allowed domains', 'type' => 'textarea', 'help' => 'The browser blocks scripts/styles/frames from unknown domains. If custom code above loads from another site, list its origins here, one per line, e.g. https://embed.tawk.to or https://*.clarity.ms'],
            ],
        ],
    ],
];
