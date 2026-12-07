<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    // Mengubah 08xxx / +628xxx / 628xxx menjadi 628xxx
    public static function normalisasiNomor(?string $nomor): string
    {
        $angka = preg_replace('/\D+/', '', (string) $nomor);

        if (str_starts_with($angka, '62')) {
            return $angka;
        }

        if (str_starts_with($angka, '0')) {
            return '62' . substr($angka, 1);
        }

        return '62' . $angka;
    }

    // Mengirim pesan. Hasil: terkirim | gagal | belum_dikonfigurasi
    public function kirim(string $nomor, string $pesan): string
    {
        $token = config('fonnte.token');

        if (empty($token)) {
            return 'belum_dikonfigurasi';
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => $token])
                ->asForm()
                ->post(config('fonnte.url'), [
                    'target'      => self::normalisasiNomor($nomor),
                    'message'     => $pesan,
                    'countryCode' => '62',
                ]);

            if ($response->successful() && ($response->json('status') === true)) {
                return 'terkirim';
            }

            Log::warning('Fonnte gagal mengirim WhatsApp', ['body' => $response->body()]);

            return 'gagal';
        } catch (\Throwable $e) {
            Log::warning('Fonnte error: ' . $e->getMessage());

            return 'gagal';
        }
    }
}