<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\JanjiTemu;
use App\Services\WhatsAppService;

class PermohonanKunjunganController extends Controller
{
    // ==================================================
    // MENAMPILKAN DAFTAR PERMOHONAN KUNJUNGAN
    // ==================================================

    public function index()
    {
        $permohonans = JanjiTemu::with('pegawai')
            ->latest()
            ->get();

        $totalPermohonan = JanjiTemu::count();
        $menunggu = JanjiTemu::where('status', 'Menunggu Konfirmasi')->count();
        $diterima = JanjiTemu::where('status', 'Diterima')->count();
        $ditolak = JanjiTemu::where('status', 'Ditolak')->count();

        return view('admin.permohonan.index', compact(
            'permohonans',
            'totalPermohonan',
            'menunggu',
            'diterima',
            'ditolak'
        ));
    }


    // ==================================================
    // MENAMPILKAN DETAIL PERMOHONAN KUNJUNGAN
    // ==================================================

    public function show($id)
    {
        $permohonan = JanjiTemu::with('pegawai')->findOrFail($id);

        return view('admin.permohonan.show', compact('permohonan'));
    }


    // ==================================================
    // MENGUBAH STATUS PERMOHONAN KUNJUNGAN
    // ==================================================

    public function updateStatus(Request $request, $id, WhatsAppService $whatsapp)
    {
        $validated = $request->validate([
            'status' => 'required|in:Diterima,Ditolak',
            'alasan_penolakan' => 'nullable|string|max:255',
        ], [
            'status.required' => 'Status permohonan harus dipilih.',
            'status.in' => 'Status yang dipilih tidak valid.',
        ]);

        $permohonan = JanjiTemu::with('pegawai')->findOrFail($id);

        // ---------- DITOLAK ----------
        if ($validated['status'] === 'Ditolak') {

            $alasan = trim($validated['alasan_penolakan'] ?? '');

            if ($alasan === '') {
                $alasan = 'Pegawai yang dituju memiliki agenda lain pada jadwal tersebut.';
            }

            $permohonan->update([
                'status' => 'Ditolak',
                'nomor_antrian' => null,
                'alasan_penolakan' => $alasan,
                'diproses_at' => now(),
                'wa_status' => null,
            ]);

            // Kirim WhatsApp penolakan (jika FONNTE_TOKEN sudah diisi)
            $hasil = $whatsapp->kirim($permohonan->telepon, $permohonan->pesanDitolak());

            $permohonan->update(['wa_status' => $hasil]);

            $pesan = 'Permohonan kunjungan ditolak. Pengunjung juga dapat melihat alasannya di halaman status. ';

            $pesan .= match ($hasil) {
                'terkirim' => 'Pesan WhatsApp penolakan berhasil dikirim ke pengunjung.',
                'gagal' => 'Pesan WhatsApp otomatis gagal dikirim, silakan kirim manual dengan tombol WhatsApp.',
                default => 'Pengiriman otomatis belum diaktifkan, silakan kirim dengan tombol WhatsApp.',
            };

            $redirect = redirect()
                ->route('admin.permohonan.index')
                ->with('success', $pesan);

            if ($hasil !== 'terkirim') {
                $redirect->with('wa_link', $permohonan->linkWhatsApp())
                         ->with('wa_nama', $permohonan->nama_tamu);
            }

            return $redirect;
        }

        // ---------- DITERIMA ----------
        DB::transaction(function () use ($permohonan) {

            // Nomor antrian dihitung per tanggal kunjungan: ANT-001, ANT-002, ...
            if (empty($permohonan->nomor_antrian)) {

                $nomorTerakhir = JanjiTemu::whereDate('tanggal_kunjungan', $permohonan->tanggal_kunjungan)
                    ->whereNotNull('nomor_antrian')
                    ->lockForUpdate()
                    ->pluck('nomor_antrian')
                    ->map(fn ($n) => (int) preg_replace('/\D+/', '', $n))
                    ->max() ?? 0;

                $permohonan->nomor_antrian = 'ANT-' . str_pad($nomorTerakhir + 1, 3, '0', STR_PAD_LEFT);
            }

            $permohonan->status = 'Diterima';
            $permohonan->alasan_penolakan = null;
            $permohonan->diproses_at = now();
            $permohonan->save();
        });

        // Kirim WhatsApp otomatis (jika FONNTE_TOKEN sudah diisi)
        $hasil = $whatsapp->kirim($permohonan->telepon, $permohonan->pesanDiterima());

        $permohonan->update(['wa_status' => $hasil]);

        $pesan = 'Permohonan diterima dengan nomor antrian ' . $permohonan->nomor_antrian . '. ';

        $pesan .= match ($hasil) {
            'terkirim' => 'Pesan WhatsApp berhasil dikirim ke pengunjung.',
            'gagal' => 'Pesan WhatsApp otomatis gagal dikirim, silakan kirim manual dengan tombol WhatsApp.',
            default => 'Pengiriman otomatis belum diaktifkan, silakan kirim dengan tombol WhatsApp.',
        };

        $redirect = redirect()
            ->route('admin.permohonan.index')
            ->with('success', $pesan);

        if ($hasil !== 'terkirim') {
            $redirect->with('wa_link', $permohonan->linkWhatsApp())
                     ->with('wa_nama', $permohonan->nama_tamu);
        }

        return $redirect;
    }


    // ==================================================
    // KIRIM ULANG PESAN WHATSAPP (permohonan yang sudah diterima / ditolak)
    // ==================================================

    public function kirimWhatsApp($id, WhatsAppService $whatsapp)
    {
        $permohonan = JanjiTemu::with('pegawai')->findOrFail($id);

        if (!in_array($permohonan->status, ['Diterima', 'Ditolak'])) {
            return back()->withErrors(['status' => 'Pesan hanya dapat dikirim untuk permohonan yang sudah diterima atau ditolak.']);
        }

        $hasil = $whatsapp->kirim($permohonan->telepon, $permohonan->pesanWhatsApp());

        $permohonan->update(['wa_status' => $hasil]);

        if ($hasil === 'terkirim') {
            return back()->with('success', 'Pesan WhatsApp berhasil dikirim ulang.');
        }

        return back()
            ->with('success', 'Pengiriman otomatis tidak aktif/gagal. Gunakan tombol di bawah untuk mengirim manual.')
            ->with('wa_link', $permohonan->linkWhatsApp())
            ->with('wa_nama', $permohonan->nama_tamu);
    }


    // ==================================================
    // MENAMPILKAN RIWAYAT KUNJUNGAN
    // ==================================================

    public function riwayat()
    {
        $riwayat = JanjiTemu::with('pegawai')
            ->whereIn('status', ['Diterima', 'Ditolak'])
            ->latest()
            ->get();

        return view('admin.riwayat.index', compact('riwayat'));
    }
}