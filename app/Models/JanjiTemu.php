<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JanjiTemu extends Model
{
    protected $fillable = [
        'kode_kunjungan',
        'nama_tamu',
        'telepon',
        'alamat',
        'instansi',
        'pegawai_id',
        'tujuan',
        'tanggal_kunjungan',
        'waktu_kunjungan',
        'catatan',
        'status',
        'nomor_antrian',
        'alasan_penolakan',
        'diproses_at',
        'wa_status',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'diproses_at' => 'datetime',
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    // ==================================================
    // PESAN WHATSAPP UNTUK PERMOHONAN YANG DITERIMA
    // ==================================================
    public function pesanDiterima(): string
    {
        $hari = $this->tanggal_kunjungan
            ->locale('id')
            ->translatedFormat('l, d F Y');

        $pegawai = $this->pegawai->nama_lengkap ?? '-';

        return "Yth. Bapak/Ibu {$this->nama_tamu},\n\n"
            . "Permohonan kunjungan Anda ke Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon "
            . "telah *DITERIMA*.\n\n"
            . "Kode Antrian : {$this->nomor_antrian}\n"
            . "Kode Kunjungan : {$this->kode_kunjungan}\n"
            . "Pegawai Tujuan : {$pegawai}\n"
            . "Hari/Tanggal : {$hari}\n"
            . "Waktu : {$this->waktu_kunjungan} WIB\n\n"
            . "Silakan datang sesuai hari dan jam yang telah ditentukan, "
            . "lalu tunjukkan kode antrian ini kepada petugas. Terima kasih.\n\n"
            . "Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon";
    }

    // ==================================================
    // PESAN WHATSAPP UNTUK PERMOHONAN YANG DITOLAK
    // ==================================================
    public function pesanDitolak(): string
    {
        $hari = $this->tanggal_kunjungan
            ->locale('id')
            ->translatedFormat('l, d F Y');

        $pegawai = $this->pegawai->nama_lengkap ?? '-';

        $alasan = $this->alasan_penolakan
            ?: 'Pegawai yang dituju memiliki agenda lain pada jadwal tersebut.';

        return "Yth. Bapak/Ibu {$this->nama_tamu},\n\n"
            . "Mohon maaf, permohonan kunjungan Anda ke Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon "
            . "belum dapat kami terima (*DITOLAK*).\n\n"
            . "Kode Kunjungan : {$this->kode_kunjungan}\n"
            . "Pegawai Tujuan : {$pegawai}\n"
            . "Hari/Tanggal : {$hari}\n"
            . "Waktu : {$this->waktu_kunjungan} WIB\n"
            . "Alasan : {$alasan}\n\n"
            . "Silakan mengajukan kembali dengan jadwal lain melalui Buku Tamu Digital. "
            . "Terima kasih atas pengertiannya.\n\n"
            . "Dinas Kearsipan dan Perpustakaan Kabupaten Cirebon";
    }

    // Pesan WhatsApp sesuai status permohonan (Diterima / Ditolak)
    public function pesanWhatsApp(): string
    {
        return $this->status === 'Ditolak'
            ? $this->pesanDitolak()
            : $this->pesanDiterima();
    }

    // Tautan WhatsApp (wa.me) dengan pesan sudah terisi,
    // dipakai sebagai cadangan jika pengiriman otomatis belum aktif.
    public function linkWhatsApp(): string
    {
        $nomor = \App\Services\WhatsAppService::normalisasiNomor($this->telepon);

        return 'https://wa.me/' . $nomor . '?text=' . rawurlencode($this->pesanWhatsApp());
    }
}