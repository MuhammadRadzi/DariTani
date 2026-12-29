<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas pengelola dan kontak privasi
    |--------------------------------------------------------------------------
    |
    | Nilai ini ditampilkan pada Kebijakan Privasi dan Syarat & Ketentuan.
    | Sebelum launch publik, pastikan nama pengelola dan email kontak benar-
    | benar aktif serta dapat menerima permintaan terkait data pribadi.
    |
    */

    'operator_name' => env(
        'LEGAL_OPERATOR_NAME',
        'Program Produk Kreatif dan Kewirausahaan SMKIT Ibnul Qayyim Makassar'
    ),

    'contact_email' => env('LEGAL_CONTACT_EMAIL', 'support@daritani.co.id'),

    'privacy_version' => env('LEGAL_PRIVACY_VERSION', '2026-12-30'),
    'terms_version' => env('LEGAL_TERMS_VERSION', '2026-12-30'),
    'effective_date' => env('LEGAL_EFFECTIVE_DATE', '30 Desember 2026'),
];
