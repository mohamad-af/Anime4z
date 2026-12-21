<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Monetag Ads
    |--------------------------------------------------------------------------
    |
    | One zone per format is installed on public pages. Duplicate zones stay
    | unused so each tag runs only once per page.
    |
    */

    'enabled' => (bool) env('MONETAG_ENABLED', true),

    'direct_link' => env('MONETAG_DIRECT_LINK', 'https://uplcm.com/4/12542265'),

    'zones' => [
        'direct_link' => '12542265',
        'vignette' => '12542208',
        'in_page_push' => '12542203',
        'push' => '12542201',
        'onclick' => '12542199',
    ],

    'unused_zones' => [
        '12542202',
        '12542194',
        '12542198',
        '12542197',
        '12542193',
    ],

];
