<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Initial Administrator Account (DatabaseSeeder)
    |--------------------------------------------------------------------------
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin HASKON'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Internal WhatsApp Gateway (NodeJS Baileys Service)
    |--------------------------------------------------------------------------
    */

    'whatsapp' => [
        'url' => rtrim((string) env('WA_SERVICE_URL', 'http://wa:3000'), '/'),
        'key' => (string) env('WA_SERVICE_KEY', 'haskon-wa-internal-secret'),
        'timeout' => (int) env('WA_SERVICE_TIMEOUT', 25),
    ],

];
