<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun untuk Seeder
    |--------------------------------------------------------------------------
    |
    | Nilai dibaca dari environment agar seeder tidak memanggil env() di
    | luar folder config. Jangan menulis kredensial asli di berkas ini;
    | isi lewat .env / environment deployment (mis. Vercel).
    |
    */

    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'editor' => [
        'email' => env('EDITOR_EMAIL'),
        'password' => env('EDITOR_PASSWORD'),
    ],

];
