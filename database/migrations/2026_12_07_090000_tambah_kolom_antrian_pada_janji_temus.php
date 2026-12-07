<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('janji_temus', function (Blueprint $table) {
            // Nomor antrian dibuat saat permohonan DITERIMA (contoh: ANT-001)
            $table->string('nomor_antrian', 20)->nullable()->after('status');

            // Alasan jika permohonan DITOLAK (tampil di halaman pengunjung)
            $table->string('alasan_penolakan', 255)->nullable()->after('nomor_antrian');

            // Waktu admin memproses (terima/tolak)
            $table->timestamp('diproses_at')->nullable()->after('alasan_penolakan');

            // Hasil pengiriman WhatsApp: terkirim / gagal / belum_dikonfigurasi
            $table->string('wa_status', 30)->nullable()->after('diproses_at');
        });
    }

    public function down(): void
    {
        Schema::table('janji_temus', function (Blueprint $table) {
            $table->dropColumn(['nomor_antrian', 'alasan_penolakan', 'diproses_at', 'wa_status']);
        });
    }
};