<?php

// Pengaturan pengiriman WhatsApp lewat Fonnte (https://fonnte.com).
// Isi FONNTE_TOKEN di file .env (lokal) atau di Environment Variables EthioDeploy.
// Jika kosong, sistem tidak mengirim otomatis dan admin memakai tombol "Kirim via WhatsApp".

return [
    'token' => env('FONNTE_TOKEN'),
    'url'   => env('FONNTE_URL', 'https://api.fonnte.com/send'),
];