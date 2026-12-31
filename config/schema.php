<?php

/*
| The kinds of structured data offered in the schema maker (/admin/seo).
|
| type => [label, help, fields]
| field => [label, input, path in the JSON-LD, extra]
|   input: text, textarea, url, number, date, datetime, lines, select, pairs
|   path:  "offers.price" makes {"offers": {"price": …}}; the @type of each
|          nested object is in App\Support\Schema::NESTED
|   extra: required (bool), help (string), options (list)
|
| Breadcrumbs, the business itself, articles, services and products are written
| automatically, so they are not here for the pages that already have them.
*/

$currency = ['Currency', 'text', 'offers.priceCurrency', ['help' => 'INR, USD…']];

return [
    'Service' => ['Service', 'One thing you sell as a service, with a price if you publish one.', [
        'name' => ['Name', 'text', 'name', ['required' => true]],
        'serviceType' => ['Kind of service', 'text', 'serviceType'],
        'description' => ['Description', 'textarea', 'description', ['required' => true]],
        'areaServed' => ['Areas served', 'lines', 'areaServed', ['help' => 'One per line: Lucknow, Uttar Pradesh, India.']],
        'price' => ['Starting price', 'number', 'offers.price'],
        'currency' => $currency,
        'url' => ['Page address', 'url', 'url'],
    ]],
    'Product' => ['Product', 'Something with a price. Google can show the price and stock in results.', [
        'name' => ['Name', 'text', 'name', ['required' => true]],
        'description' => ['Description', 'textarea', 'description'],
        'image' => ['Picture address', 'url', 'image', ['required' => true]],
        'brand' => ['Brand', 'text', 'brand.name'],
        'sku' => ['SKU', 'text', 'sku'],
        'price' => ['Price', 'number', 'offers.price', ['required' => true]],
        'currency' => ['Currency', 'text', 'offers.priceCurrency', ['required' => true, 'help' => 'INR, USD…']],
        'availability' => ['Stock', 'select', 'offers.availability', ['options' => ['' => 'Not stated', 'https://schema.org/InStock' => 'In stock', 'https://schema.org/PreOrder' => 'Pre-order', 'https://schema.org/OutOfStock' => 'Out of stock']]],
        'url' => ['Page address', 'url', 'offers.url'],
    ]],
    'SoftwareApplication' => ['Software or app', 'An app or an online system.', [
        'name' => ['Name', 'text', 'name', ['required' => true]],
        'description' => ['Description', 'textarea', 'description'],
        'applicationCategory' => ['Category', 'select', 'applicationCategory', ['options' => ['BusinessApplication' => 'Business', 'FinanceApplication' => 'Finance', 'HealthApplication' => 'Health', 'EducationalApplication' => 'Education', 'ShoppingApplication' => 'Shopping', 'UtilitiesApplication' => 'Utilities']]],
        'operatingSystem' => ['Runs on', 'text', 'operatingSystem', ['help' => 'Web, Android, iOS…']],
        'price' => ['Price', 'number', 'offers.price', ['help' => '0 for free.']],
        'currency' => $currency,
        'url' => ['Address', 'url', 'url'],
    ]],
    'FAQPage' => ['Questions and answers', 'Use the same words as on the page. Google stopped showing these as drop-downs in May 2026, but other search and AI tools still read them.', [
        'items' => ['Questions', 'pairs', 'mainEntity', ['required' => true, 'help' => 'One per line: the question, then |, then the answer.']],
    ]],
    'LocalBusiness' => ['Another branch', 'A second office or shop. Your main business details are already on every page (SEO, Business details).', [
        'name' => ['Name', 'text', 'name', ['required' => true]],
        'telephone' => ['Phone', 'text', 'telephone'],
        'street' => ['Street', 'text', 'address.streetAddress'],
        'city' => ['City', 'text', 'address.addressLocality', ['required' => true]],
        'region' => ['State', 'text', 'address.addressRegion'],
        'postcode' => ['PIN code', 'text', 'address.postalCode'],
        'country' => ['Country code', 'text', 'address.addressCountry', ['help' => 'IN']],
        'latitude' => ['Latitude', 'text', 'geo.latitude'],
        'longitude' => ['Longitude', 'text', 'geo.longitude'],
        'openingHours' => ['Opening hours', 'lines', 'openingHours', ['help' => 'One per line, like Mo-Sa 10:00-19:00']],
        'priceRange' => ['Price range', 'text', 'priceRange', ['help' => '₹₹ or ₹10,000 to ₹5 lakh']],
        'image' => ['Picture address', 'url', 'image'],
        'url' => ['Page address', 'url', 'url'],
    ]],
    'Event' => ['Event', 'A workshop, webinar or launch with a date.', [
        'name' => ['Name', 'text', 'name', ['required' => true]],
        'description' => ['Description', 'textarea', 'description'],
        'startDate' => ['Starts', 'datetime', 'startDate', ['required' => true]],
        'endDate' => ['Ends', 'datetime', 'endDate'],
        'place' => ['Place', 'text', 'location.name', ['required' => true, 'help' => 'Name of the venue.']],
        'address' => ['Address', 'text', 'location.address', ['required' => true]],
        'image' => ['Picture address', 'url', 'image'],
        'price' => ['Ticket price', 'number', 'offers.price'],
        'currency' => $currency,
        'url' => ['Booking address', 'url', 'offers.url'],
    ]],
    'JobPosting' => ['Job', 'An open position, shown in Google Jobs. Remove it when the job is filled.', [
        'title' => ['Job title', 'text', 'title', ['required' => true]],
        'description' => ['Description', 'textarea', 'description', ['required' => true, 'help' => 'The full text of the job, as on the page.']],
        'datePosted' => ['Posted on', 'date', 'datePosted', ['required' => true]],
        'validThrough' => ['Open until', 'date', 'validThrough'],
        'employmentType' => ['Type', 'select', 'employmentType', ['options' => ['FULL_TIME' => 'Full time', 'PART_TIME' => 'Part time', 'CONTRACTOR' => 'Contract', 'INTERN' => 'Internship']]],
        'city' => ['City', 'text', 'jobLocation.address.addressLocality', ['required' => true]],
        'region' => ['State', 'text', 'jobLocation.address.addressRegion'],
        'country' => ['Country code', 'text', 'jobLocation.address.addressCountry', ['required' => true, 'help' => 'IN']],
        'salary_min' => ['Salary from', 'number', 'baseSalary.value.minValue'],
        'salary_max' => ['Salary to', 'number', 'baseSalary.value.maxValue'],
        'salary_unit' => ['Salary per', 'select', 'baseSalary.value.unitText', ['options' => ['' => 'Not stated', 'MONTH' => 'Month', 'YEAR' => 'Year', 'HOUR' => 'Hour']]],
        'salary_currency' => ['Salary currency', 'text', 'baseSalary.currency', ['help' => 'INR']],
    ]],
    'VideoObject' => ['Video', 'A video that can be watched on this page.', [
        'name' => ['Title', 'text', 'name', ['required' => true]],
        'description' => ['Description', 'textarea', 'description'],
        'thumbnailUrl' => ['Picture address', 'url', 'thumbnailUrl', ['required' => true]],
        'uploadDate' => ['Uploaded on', 'date', 'uploadDate', ['required' => true]],
        'duration' => ['Length', 'text', 'duration', ['help' => 'PT1M30S means 1 minute 30 seconds.']],
        'embedUrl' => ['Player address', 'url', 'embedUrl', ['help' => 'https://www.youtube.com/embed/…']],
        'contentUrl' => ['File address', 'url', 'contentUrl'],
    ]],
    'Person' => ['Person', 'A founder, author or team member named on this page.', [
        'name' => ['Name', 'text', 'name', ['required' => true]],
        'jobTitle' => ['Role', 'text', 'jobTitle'],
        'description' => ['About', 'textarea', 'description'],
        'image' => ['Picture address', 'url', 'image'],
        'url' => ['Page address', 'url', 'url'],
        'sameAs' => ['Profiles', 'lines', 'sameAs', ['help' => 'One address per line: LinkedIn, Instagram…']],
    ]],
    'Course' => ['Course', 'Training you offer.', [
        'name' => ['Name', 'text', 'name', ['required' => true]],
        'description' => ['Description', 'textarea', 'description', ['required' => true]],
        'provider' => ['Offered by', 'text', 'provider.name'],
        'url' => ['Page address', 'url', 'url'],
    ]],
];
