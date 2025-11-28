<?php

return [

    'id' => 'admin',

    'path' => 'backend', // URL panel admin

    'middleware' => ['web', 'auth'], // middleware default

    'resources' => [
        // Tambahkan resource yang sudah ada, contoh:
        // \App\Filament\Resources\ProductResource::class,
    ],

    'pages' => [
        // Tambahkan halaman custom kalau ada
    ],

];
