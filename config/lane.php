<?php

/*
| The 3D market lane on the home page.
|
| void / empty   the first and last shop, always there
| shops          the 3D shopfronts that exist in public/site/shops. A project
|                at /admin/work can take one; its sign is part of the model.
|                paint and sh are the words and colours on the shutter.
| hours          the clock, from the first stop to the last
| trades         what the visitor can pick for the empty shop, with our idea
*/

return [
    'void' => [
        'shop' => 'void',
        'name' => 'Voidlayer',
        'paint' => ['WEBSITES', 'APPS', 'ERP · CRM · HRMS', 'AUTOMATION'],
        'sh' => ['#2f4bd8', '#ffc21a'],
        'video' => '/site/video/reel.mp4',
        'poster' => '/site/work/reel.jpg',
    ],
    'empty' => [
        'shop' => 'empty',
        'name' => 'Your shop',
        'paint' => ['TO LET', 'ASK INSIDE'],
        'sh' => ['#e9e4e6', '#2f4bd8'],
    ],
    'shops' => [
        'bridal' => ['sign' => 'Phera', 'paint' => ['BRIDAL', 'WEAR'], 'sh' => ['#ffb01f', '#a30f4c']],
        'cake' => ['sign' => 'Makhan', 'paint' => ['CAKES', 'FRESH DAILY'], 'sh' => ['#fff1e2', '#ff3f6e']],
        'jewel' => ['sign' => 'Taravali', 'paint' => ['GOLD', 'SILVER · STONES'], 'sh' => ['#7b0f2b', '#ffcf6b']],
        'resto' => ['sign' => 'Saat', 'paint' => ['THALI', 'LUNCH · DINNER'], 'sh' => ['#c81f2d', '#ffd257']],
        'tooth' => ['sign' => 'Dantkatha', 'paint' => ['DENTIST', 'NO PAIN, REALLY'], 'sh' => ['#ffffff', '#ff4f78']],
        'salon' => ['sign' => 'Zulf', 'paint' => ['SALON', 'HAIR · BRIDAL'], 'sh' => ['#3a1750', '#ffb795']],
        'perf' => ['sign' => 'SÈVE', 'paint' => ['PERFUME', 'MAISON'], 'sh' => ['#5c1424', '#e6cfa6']],
    ],
    'hours' => ['6:10 am', '8 am', '10 am', '12 noon', '2 pm', '4 pm', '6 pm', '8 pm', '9:40 pm'],
    'trades' => [
        'Mithai shop' => 'A box that fills with sweets, one piece at a time',
        'Gym' => 'A body that lights up the muscle each class trains',
        'Builder' => 'A flat that builds itself, floor by floor',
        'Interior studio' => 'An empty room that furnishes itself',
        'Cafe' => 'A cup that fills, layer by layer',
        'Car studio' => 'A dusty car that leaves the page shining',
        'Saree store' => 'A saree that drapes itself as you scroll',
        'Something else' => 'Tell us what you sell. We will find the object',
    ],
];
