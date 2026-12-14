<?php
return [
    'name'        => 'Saboo Plywood',
    'url'         => 'https://sabooplywood.com',
    'environment' => getenv('APP_ENV') ?: 'development',
    'whatsapp'    => getenv('WHATSAPP_NUMBER') ?: '919373118530',
    'phone'       => '+91 93731 18530',
    'email'       => 'contact@sabooplywood.com',
    'address'     => 'Paliwal Bhawan, Gandhibagh, near Kali Mata Mandir, Nagpur, Maharashtra 440002',
    'hours'       => 'Mon–Sat, 10:30 AM – 8:30 PM (Sunday closed)',
    'map_embed'   => '',
    // Used in page text and in the search-engine business data (functions/seo.php).
    'owner'       => 'Parag Saboo',
    'established' => '1997',
    'city'        => 'Nagpur',
    'region'      => 'Maharashtra',
    'postal_code' => '440002',
    'latitude'    => 21.1526138,
    'longitude'   => 79.1052131,
    'opens'       => '10:30',
    'closes'      => '20:30',
    'open_days'   => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
];
