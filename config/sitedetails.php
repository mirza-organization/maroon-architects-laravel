<?php

/* Both phone numbers are from MARC website brief v03, section 7 (Contact).
   The WhatsApp number is +92 344 8840011: whatsapp_url below is built from it. */
$mobile = '+92 306 5158732';
$whatsapp = '+92 344 8840011';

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

    'mobile' => $mobile,
    'phone2' => $whatsapp,
    'email' => 'maroonarchitects@gmail.com',
    'whatsapp_url' => 'https://wa.me/'.preg_replace('/\D/', '', $whatsapp),
    'address' => 'Office 01, First Floor, Plaza B-42, DHA 1, Sector F, Rawalpindi / Islamabad',
    'map_url' => 'https://www.google.com/maps/place/Maroon+Architects+Pvt+Ltd/data=!4m2!3m1!1s0x0:0x594abde705b23d78?sa=X&ved=1t:2428&ictx=111',
    'working_days' => 'Mon-Sat: 9AM-5:30PM',
    'closed_days' => 'Sunday: Closed',

    'social' => [
        'facebook' => '#', // TODO: not in brief
        'instagram' => 'https://www.instagram.com/maroon.architects',
        'tiktok' => '#',
    ],

];
