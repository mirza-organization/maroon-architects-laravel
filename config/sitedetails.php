<?php

$whatsApp = '+92 344 8840011';

return [

    /*
    |--------------------------------------------------------------------------
    | Brand
    |--------------------------------------------------------------------------
    */

    'name' => 'MARC Maroon Architects',

    /*
    |--------------------------------------------------------------------------
    | Contact Details
    |--------------------------------------------------------------------------
    */

    'whatsapp' => $whatsApp,
    'email' => 'maroonarchitects@gmail.com',
    'whatsapp_url' => 'https://wa.me/'.str_replace(' ', '', $whatsApp),
    'address' => 'Office 01, First Floor, Plaza B-42, DHA 1, Sector F, Rawalpindi / Islamabad',
    'map_url' => 'https://www.google.com/maps/place/Maroon+Architects+Pvt+Ltd/data=!4m2!3m1!1s0x0:0x594abde705b23d78?sa=X&ved=1t:2428&ictx=111',
    'working_days' => 'Mon-Sat: 9AM-5:30PM',
    'closed_days' => 'Sunday: Closed',

    /*
    |--------------------------------------------------------------------------
    | Studio Figures
    |--------------------------------------------------------------------------
    |
    | Shown on the landing and About pages. Change a figure here and it updates
    | everywhere. Write each one as it should appear, such as '80+' or '95%'.
    |
    */

    'stats' => [
        'years_in_practice' => '7+',
        'projects_delivered' => '80+',
        'repeat_clients' => '95%',
        'cities' => '6',
    ],

    /*
    |--------------------------------------------------------------------------
    | Social Links
    |--------------------------------------------------------------------------
    */

    'social' => [
        'facebook' => 'https://web.facebook.com/MaroonArchitects',
        'youtube' => 'https://youtube.com/@maroon_architects',
        'instagram' => 'https://www.instagram.com/maroon.architects',
        'linkedin' => 'https://www.linkedin.com/company/maroonarchitects-pvt-ltd',
    ],
];
