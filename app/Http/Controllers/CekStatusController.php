<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JanjiTemu;
use App\Services\WhatsAppService;

class CekStatusController extends Controller
{
    // ==================================================
    // HALAMAN FORM CEK STATUS KUNJUNGAN
    // ==================================================

    public function index()
    {
        return view('buku-tamu.cek-status');
    }


    // ==================================================
    // PROSES PENCARIAN
    // Pengunjung mengisi KODE KUNJUNGAN (atau NOMOR ANTRIAN)
    // dan NOMOR TELEPON yang dipakai saat mengajukan janji temu.
    // Nomor telepon dipakai sebagai verifikasi agar data
    // orang lain tidak bisa dilihat hanya dengan menebak kode.
    // ==================================================

    public function cari(Request $request)
    {
        $validated = $request->validate([
            'kode'    => 'required|string|max:50',
            'telepon' => 'required|string|max:20',
        ], [
            'kode.required'    => 'Kode kunjungan atau nomor antrian harus diisi.',
            'telepon.required' => 'Nomor telepon harus diisi.',
        ]);

        $kode    = strtoupper(trim($validated['kode']));
        $telepon = WhatsAppService::normalisasiNomor($validated['telepon']);

        // Membandingkan nomor telepon tanpa memedulikan format (08xx / +628xx / 628xx)
        $cocokTelepon = fn ($janji) => WhatsAppService::normalisasiNomor($janji->telepon) === $telepon;

        // 1. Cari berdasarkan KODE KUNJUNGAN
        $janji = JanjiTemu::whereRaw('UPPER(kode_kunjungan) = ?', [$kode])->first();

        if ($janji && ! $cocokTelepon($janji)) {
            $janji = null;
        }

        // 2. Jika tidak ketemu, cari berdasarkan NOMOR ANTRIAN (contoh: ANT-001)
        //    Nomor antrian bisa sama di tanggal berbeda, jadi diverifikasi dengan telepon
        //    dan diambil yang paling baru.
        if (! $janji) {
            $janji = JanjiTemu::whereRaw('UPPER(nomor_antrian) = ?', [$kode])
                ->orderByDesc('tanggal_kunjungan')
                ->orderByDesc('id')
                ->get()
                ->first($cocokTelepon);
        }

        if (! $janji) {
            return back()
                ->withInput()
                ->withErrors([
                    'kode' => 'Data tidak ditemukan. Periksa kembali kode/nomor antrian dan nomor telepon yang Anda gunakan saat mengajukan janji temu.',
                ]);
        }

        // Tampilkan halaman status yang sama dengan halaman konfirmasi
        return redirect()->route('buku-tamu.konfirmasi', $janji->kode_kunjungan);
    }
}