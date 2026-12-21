<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Initial Administrator Account (DatabaseSeeder)
    |--------------------------------------------------------------------------
    |
    | Kredensial ini dibaca dari file .env saat menjalankan db:seed agar
    | tidak ada email/password akun yang tertanam secara hardcode di kode PHP.
    |
    */

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin HASKON'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];