<?php
// Satu tempat untuk semua parameter keamanan agar mudah diaudit.
return [
    'upload' => [
        'max_kb'     => 2048,                                         // maks 2 MB
        'extensions' => ['jpg', 'jpeg', 'png', 'webp'],               // whitelist ekstensi
        'mimes'      => ['image/jpeg', 'image/png', 'image/webp'],    // whitelist MIME asli
        'max_pixels' => 6000,                                         // cegah decompression bomb
    ],
    'login' => [
        'max_attempts'    => 5,        // percobaan per kombinasi email+IP
        'decay_seconds'   => 60,
        'lockout_after'   => 10,       // kunci akun setelah N gagal berturut-turut
        'lockout_minutes' => 15,
    ],
];