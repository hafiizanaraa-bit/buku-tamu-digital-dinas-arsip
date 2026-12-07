<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JanjiTemu;
use App\Models\Pegawai;
use Carbon\Carbon;

class LaporanHarianController extends Controller
{
    /**
     * Rekap kunjungan per hari, dikelompokkan per pegawai tujuan.
     * Dipakai admin untuk menyerahkan daftar tamu harian kepada pegawai.
     */
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $validated = $request->validate([
            'tanggal'    => 'nullable|date_format:Y-m-d',
            'pegawai_id' => 'nullable|integer|exists:pegawais,id',
            'status'     => 'nullable|in:Diterima,semua',
        ]);

        $tanggal   = isset($validated['tanggal'])
            ? Carbon::createFromFormat('Y-m-d', $validated['tanggal'])->startOfDay()
            : Carbon::today();

        $pegawaiId = $validated['pegawai_id'] ?? null;
        $status    = $validated['status'] ?? 'Diterima';

        // Seluruh permohonan pada tanggal tersebut (untuk ringkasan)
        $semuaHariIni = JanjiTemu::with('pegawai')
            ->whereDate('tanggal_kunjungan', $tanggal->toDateString())
            ->when($pegawaiId, fn ($q) => $q->where('pegawai_id', $pegawaiId))
            ->get();

        $ringkasan = [
            'total'    => $semuaHariIni->count(),
            'diterima' => $semuaHariIni->where('status', 'Diterima')->count(),
            'ditolak'  => $semuaHariIni->where('status', 'Ditolak')->count(),
            'menunggu' => $semuaHariIni->where('status', 'Menunggu Konfirmasi')->count(),
        ];

        // Data yang ditampilkan sesuai filter status
        $data = $status === 'semua'
            ? $semuaHariIni
            : $semuaHariIni->where('status', 'Diterima');

        // Kelompokkan per pegawai, urut nama pegawai lalu jam kunjungan
        $kelompok = $data
            ->sortBy([
                fn ($a, $b) => strcmp($a->pegawai->nama_lengkap ?? '', $b->pegawai->nama_lengkap ?? ''),
                fn ($a, $b) => strcmp((string) $a->waktu_kunjungan, (string) $b->waktu_kunjungan),
                fn ($a, $b) => strcmp((string) $a->nomor_antrian, (string) $b->nomor_antrian),
            ])
            ->groupBy('pegawai_id')
            ->map(function ($items) {
                $pegawai = $items->first()->pegawai;

                return [
                    'nama'    => $pegawai->nama_lengkap ?? 'Pegawai tidak diketahui',
                    'jabatan' => $pegawai->jabatan ?? '-',
                    'tamus'   => $items->values()->map(fn ($j) => [
                        'antrian'  => $j->nomor_antrian ?: '-',
                        'kode'     => $j->kode_kunjungan,
                        'nama'     => $j->nama_tamu,
                        'telepon'  => $j->telepon,
                        'instansi' => $j->instansi ?: '-',
                        'tujuan'   => $j->tujuan,
                        'waktu'    => $j->waktu_kunjungan,
                        'status'   => $j->status,
                    ])->all(),
                ];
            })
            ->values();

        $daftarPegawai = Pegawai::orderBy('nama_lengkap')->get();

        return view('admin.laporan-harian.index', [
            'tanggal'       => $tanggal,
            'labelTanggal'  => $tanggal->translatedFormat('l, d F Y'),
            'sebelumnya'    => $tanggal->copy()->subDay()->toDateString(),
            'berikutnya'    => $tanggal->copy()->addDay()->toDateString(),
            'pegawaiId'     => $pegawaiId,
            'status'        => $status,
            'ringkasan'     => $ringkasan,
            'kelompok'      => $kelompok,
            'daftarPegawai' => $daftarPegawai,
        ]);
    }
}