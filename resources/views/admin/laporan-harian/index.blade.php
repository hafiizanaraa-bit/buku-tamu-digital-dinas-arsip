@extends('layouts.admin')

@section('title', 'Laporan Kunjungan Harian | Buku Tamu Digital')

@section('page-heading', 'Laporan Harian')

@push('styles')
<style>
    .harian-page { color: #35103F; }
    .page-title { font-size: 25px; font-weight: 700; margin: 0 0 8px; }
    .page-description { color: #81758A; font-size: 14px; line-height: 1.6; margin: 0 0 25px; }

    .filter-box { background: #fff; border: 1px solid #EEE7F5; border-radius: 16px; padding: 22px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(53,16,63,.05); }
    .filter-box h3 { font-size: 15px; margin: 0 0 16px; }
    .filter-form { display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end; }
    .filter-group { display: flex; flex-direction: column; gap: 6px; min-width: 170px; }
    .filter-group label { font-size: 12px; color: #81758A; font-weight: 600; }
    .filter-group input, .filter-group select { padding: 10px 12px; border: 1px solid #DDD2E8; border-radius: 9px; font-size: 13px; font-family: inherit; color: #35103F; background: #fff; }
    .btn { border: none; border-radius: 9px; padding: 11px 18px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; font-family: inherit; }
    .btn-primary { background: #8955ED; color: #fff; }
    .btn-primary:hover { background: #7040CF; }
    .btn-light { background: #F3EDF9; color: #60336F; }
    .btn-light:hover { background: #E9DDF5; }

    .nav-hari { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }

    .summary-cards { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 15px; margin-bottom: 20px; }
    .summary-card { position: relative; background: #fff; padding: 18px 20px; border-radius: 14px; border: 1px solid #EEE7F5; overflow: hidden; }
    .summary-card::after { content: ''; position: absolute; width: 5px; height: 100%; top: 0; left: 0; background: #8955ED; }
    .summary-card.hijau::after { background: #35A477; }
    .summary-card.merah::after { background: #E05275; }
    .summary-card.kuning::after { background: #E5A52D; }
    .summary-card h4 { font-size: 12px; font-weight: 500; color: #897E91; margin: 0 0 8px; }
    .summary-card p { font-size: 26px; font-weight: 700; margin: 0; }

    .export-container { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
    .btn-pdf { background: #E05275; color: #fff; }
    .btn-excel { background: #35A477; color: #fff; }
    .btn-word { background: #3B73D9; color: #fff; }
    .btn-pdf:hover, .btn-excel:hover, .btn-word:hover { filter: brightness(.93); }

    .kop { display: none; }
    .judul-cetak { display: none; }

    .blok { background: #fff; border: 1px solid #EEE7F5; border-radius: 16px; padding: 22px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(53,16,63,.05); }
    .blok-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
    .blok-head h3 { font-size: 16px; margin: 0 0 4px; }
    .blok-head p { margin: 0; font-size: 12px; color: #81758A; }
    .badge-jumlah { background: #F0E8FF; color: #7040CF; font-weight: 700; font-size: 12px; padding: 7px 13px; border-radius: 20px; white-space: nowrap; }

    .table-responsive { width: 100%; overflow-x: auto; }
    table.tabel { width: 100%; border-collapse: collapse; min-width: 820px; }
    table.tabel th { background: #F3EDF9; color: #594565; padding: 12px 11px; text-align: left; font-size: 12px; border: 1px solid #E9DFF1; white-space: nowrap; }
    table.tabel td { padding: 11px; font-size: 12px; border: 1px solid #EFE8F5; color: #594F60; vertical-align: top; }
    .antrian { font-weight: 800; color: #24723B; white-space: nowrap; }
    .st { font-weight: 700; font-size: 11px; white-space: nowrap; }
    .st.Diterima { color: #24723B; }
    .st.Ditolak { color: #A12645; }
    .st.Menunggu { color: #946200; }

    .ttd { display: none; }

    .kosong { background: #fff; border: 1px dashed #D9CCE6; border-radius: 16px; padding: 40px 20px; text-align: center; color: #94899B; font-size: 13px; }

    @media (max-width: 800px) { .summary-cards { grid-template-columns: repeat(2, minmax(0,1fr)); } }

    /* ===== CETAK / PDF ===== */
    @media print {
        @page { size: A4 landscape; margin: 12mm; }
        .filter-box, .summary-cards, .export-container, .page-title, .page-description { display: none !important; }
        .kop { display: flex !important; align-items: center; justify-content: center; gap: 14px; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 10px; }
        .kop img { width: 56px; height: auto; }
        .kop .teks { text-align: center; color: #000; }
        .kop .teks h2 { margin: 0; font-size: 15px; }
        .kop .teks p { margin: 2px 0 0; font-size: 12px; }
        .judul-cetak { display: block !important; text-align: center; color: #000; margin-bottom: 10px; }
        .judul-cetak h2 { margin: 0 0 4px; font-size: 15px; }
        .judul-cetak p { margin: 0; font-size: 12px; }
        .blok { border: none; box-shadow: none; padding: 0; margin: 0; page-break-after: always; break-after: page; }
        .blok:last-of-type { page-break-after: auto; break-after: auto; }
        .badge-jumlah { background: none; color: #000; padding: 0; }
        table.tabel { min-width: 0; }
        table.tabel th { background: #E8E8E8 !important; color: #000; border: 1px solid #000; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        table.tabel td { border: 1px solid #000; color: #000; }
        .ttd { display: flex !important; justify-content: space-between; margin-top: 28px; color: #000; font-size: 12px; }
        .ttd div { width: 220px; text-align: center; }
        .ttd .garis { margin-top: 56px; border-top: 1px solid #000; padding-top: 4px; }
    }
</style>
@endpush

@section('content')

<div class="harian-page">

    <h1 class="page-title">Laporan Kunjungan Harian</h1>

    <p class="page-description">
        Rekap tamu per hari yang dikelompokkan per pegawai tujuan,
        siap dicetak atau diunduh untuk diserahkan kepada pegawai yang bersangkutan.
    </p>

    {{-- FILTER --}}
    <div class="filter-box">
        <h3>Pilih Laporan</h3>

        <form method="GET" action="{{ route('admin.laporan-harian.index') }}" class="filter-form">

            <div class="filter-group">
                <label for="tanggal">Tanggal Kunjungan</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $tanggal->toDateString() }}">
            </div>

            <div class="filter-group">
                <label for="pegawai_id">Pegawai</label>
                <select id="pegawai_id" name="pegawai_id">
                    <option value="">Semua Pegawai</option>
                    @foreach ($daftarPegawai as $p)
                        <option value="{{ $p->id }}" {{ (string) $pegawaiId === (string) $p->id ? 'selected' : '' }}>
                            {{ $p->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label for="status">Status yang Ditampilkan</label>
                <select id="status" name="status">
                    <option value="Diterima" {{ $status === 'Diterima' ? 'selected' : '' }}>Hanya yang Diterima</option>
                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Tampilkan</button>
        </form>

        <div class="nav-hari">
            <a class="btn btn-light" href="{{ route('admin.laporan-harian.index', ['tanggal' => $sebelumnya, 'pegawai_id' => $pegawaiId, 'status' => $status]) }}">← Hari Sebelumnya</a>
            <a class="btn btn-light" href="{{ route('admin.laporan-harian.index', ['pegawai_id' => $pegawaiId, 'status' => $status]) }}">Hari Ini</a>
            <a class="btn btn-light" href="{{ route('admin.laporan-harian.index', ['tanggal' => $berikutnya, 'pegawai_id' => $pegawaiId, 'status' => $status]) }}">Hari Berikutnya →</a>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="summary-cards">
        <div class="summary-card"><h4>Total Permohonan</h4><p>{{ $ringkasan['total'] }}</p></div>
        <div class="summary-card hijau"><h4>Diterima</h4><p>{{ $ringkasan['diterima'] }}</p></div>
        <div class="summary-card merah"><h4>Ditolak</h4><p>{{ $ringkasan['ditolak'] }}</p></div>
        <div class="summary-card kuning"><h4>Menunggu</h4><p>{{ $ringkasan['menunggu'] }}</p></div>
    </div>

    {{-- TOMBOL EKSPOR --}}
    @if ($kelompok->count())
        <div class="export-container">
            <button type="button" class="btn btn-pdf" onclick="window.print()">Cetak / PDF</button>
            <button type="button" class="btn btn-excel" onclick="unduhExcel()">Unduh Excel</button>
            <button type="button" class="btn btn-word" onclick="unduhWord()">Unduh Word</button>
        </div>
    @endif

    {{-- KOP (hanya saat dicetak) --}}
    <div class="kop">
        <img src="{{ asset('images/logo cirebon.png') }}" alt="Logo Kabupaten Cirebon">
        <div class="teks">
            <h2>PEMERINTAH KABUPATEN CIREBON</h2>
            <h2>DINAS KEARSIPAN DAN PERPUSTAKAAN</h2>
            <p>KABUPATEN CIREBON</p>
        </div>
    </div>

    <div class="judul-cetak">
        <h2>REKAP KUNJUNGAN TAMU HARIAN</h2>
        <p>{{ $labelTanggal }}</p>
    </div>

    {{-- DAFTAR PER PEGAWAI --}}
    @forelse ($kelompok as $grup)

        <section class="blok">

            <div class="blok-head">
                <div>
                    <h3>{{ $grup['nama'] }}</h3>
                    <p>{{ $grup['jabatan'] }} &middot; {{ $labelTanggal }}</p>
                </div>
                <span class="badge-jumlah">{{ count($grup['tamus']) }} tamu</span>
            </div>

            <div class="table-responsive">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Antrian</th>
                            <th>Waktu</th>
                            <th>Nama Tamu</th>
                            <th>Telepon</th>
                            <th>Instansi</th>
                            <th>Tujuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($grup['tamus'] as $t)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="antrian">{{ $t['antrian'] }}</td>
                                <td>{{ $t['waktu'] }}</td>
                                <td>{{ $t['nama'] }}</td>
                                <td>{{ $t['telepon'] }}</td>
                                <td>{{ $t['instansi'] }}</td>
                                <td>{{ $t['tujuan'] }}</td>
                                <td><span class="st {{ \Illuminate\Support\Str::before($t['status'], ' ') }}">{{ $t['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ttd">
                <div>
                    Pegawai Tujuan,
                    <div class="garis">{{ $grup['nama'] }}</div>
                </div>
                <div>
                    Cirebon, {{ $tanggal->translatedFormat('d F Y') }}<br>
                    Petugas Buku Tamu,
                    <div class="garis">(................................)</div>
                </div>
            </div>

        </section>

    @empty

        <div class="kosong">
            Tidak ada data kunjungan pada {{ $labelTanggal }}
            @if ($status === 'Diterima') (status Diterima). Coba pilih "Semua Status" atau tanggal lain. @endif
        </div>

    @endforelse

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>
<script>
    const DATA = @json($kelompok);
    const TANGGAL = @json($labelTanggal);
    const NAMA_FILE = 'Rekap-Kunjungan-Harian-' + @json($tanggal->toDateString());
    const KOLOM = ['No.', 'No. Antrian', 'Waktu', 'Nama Tamu', 'Telepon', 'Instansi', 'Tujuan', 'Status'];

    function esc(v) {
        return String(v ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
    }

    function simpanBlob(blob, nama) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = nama;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    // ================= EXCEL =================
    async function unduhExcel() {
        try {
            const wb = new ExcelJS.Workbook();
            const ws = wb.addWorksheet('Rekap Harian');

            ws.columns = [
                { width: 6 }, { width: 14 }, { width: 16 }, { width: 28 },
                { width: 18 }, { width: 26 }, { width: 44 }, { width: 14 },
            ];

            const tengah = { vertical: 'middle', horizontal: 'center', wrapText: true };
            const kiri = { vertical: 'top', horizontal: 'left', wrapText: true };
            const garis = { style: 'thin', color: { argb: 'FF999999' } };
            const border = { top: garis, left: garis, bottom: garis, right: garis };

            ['PEMERINTAH KABUPATEN CIREBON', 'DINAS KEARSIPAN DAN PERPUSTAKAAN', 'REKAP KUNJUNGAN TAMU HARIAN', TANGGAL]
                .forEach((teks, i) => {
                    const r = ws.addRow([teks]);
                    ws.mergeCells(r.number, 1, r.number, 8);
                    r.getCell(1).alignment = tengah;
                    r.getCell(1).font = { bold: i < 3, size: i < 2 ? 13 : 12 };
                });

            DATA.forEach(grup => {
                ws.addRow([]);

                const judul = ws.addRow(['Pegawai: ' + grup.nama + ' (' + grup.jabatan + ') - ' + grup.tamus.length + ' tamu']);
                ws.mergeCells(judul.number, 1, judul.number, 8);
                judul.getCell(1).font = { bold: true, size: 12 };
                judul.getCell(1).fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFEDE4FA' } };

                const head = ws.addRow(KOLOM);
                head.eachCell(c => {
                    c.font = { bold: true };
                    c.alignment = tengah;
                    c.border = border;
                    c.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFE8E8E8' } };
                });

                grup.tamus.forEach((t, i) => {
                    const r = ws.addRow([i + 1, t.antrian, t.waktu, t.nama, t.telepon, t.instansi, t.tujuan, t.status]);
                    r.eachCell((c, n) => {
                        c.border = border;
                        c.alignment = (n <= 3 || n === 8) ? tengah : kiri;
                    });
                    r.getCell(5).numFmt = '@';
                });
            });

            const buffer = await wb.xlsx.writeBuffer();
            simpanBlob(new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' }), NAMA_FILE + '.xlsx');
        } catch (e) {
            alert('Gagal membuat Excel: ' + e.message);
            console.error(e);
        }
    }

    // ================= WORD =================
    function unduhWord() {
        try {
            const blok = DATA.map((grup, idx) => `
                <div style="${idx > 0 ? 'page-break-before:always;' : ''}">
                    <h3 style="margin:0 0 2px;font-size:13pt;">${esc(grup.nama)}</h3>
                    <p style="margin:0 0 8px;font-size:10pt;">${esc(grup.jabatan)} - ${esc(TANGGAL)} - ${grup.tamus.length} tamu</p>
                    <table border="1" cellspacing="0" cellpadding="5" style="border-collapse:collapse;width:100%;font-size:10pt;">
                        <thead>
                            <tr style="background:#E8E8E8;">${KOLOM.map(k => `<th>${esc(k)}</th>`).join('')}</tr>
                        </thead>
                        <tbody>
                            ${grup.tamus.map((t, i) => `
                                <tr>
                                    <td align="center">${i + 1}</td>
                                    <td align="center"><b>${esc(t.antrian)}</b></td>
                                    <td align="center">${esc(t.waktu)}</td>
                                    <td>${esc(t.nama)}</td>
                                    <td>${esc(t.telepon)}</td>
                                    <td>${esc(t.instansi)}</td>
                                    <td>${esc(t.tujuan)}</td>
                                    <td align="center">${esc(t.status)}</td>
                                </tr>`).join('')}
                        </tbody>
                    </table>
                    <table style="width:100%;margin-top:30px;font-size:10pt;">
                        <tr>
                            <td align="center" width="50%">Pegawai Tujuan,<br><br><br><br>${esc(grup.nama)}</td>
                            <td align="center" width="50%">Cirebon, ${esc(TANGGAL.split(', ').slice(1).join(', '))}<br>Petugas Buku Tamu,<br><br><br><br>(................................)</td>
                        </tr>
                    </table>
                </div>`).join('');

            const dokumen = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
                <head>
                    <meta charset="utf-8">
                    <style>
                        @page { size: 29.7cm 21cm; mso-page-orientation: landscape; margin: 1.5cm; }
                        body { font-family: 'Times New Roman', serif; }
                    </style>
                </head>
                <body>
                    <div style="text-align:center;border-bottom:3px double #000;padding-bottom:6px;margin-bottom:10px;">
                        <b style="font-size:13pt;">PEMERINTAH KABUPATEN CIREBON</b><br>
                        <b style="font-size:13pt;">DINAS KEARSIPAN DAN PERPUSTAKAAN</b><br>
                        <span style="font-size:10pt;">KABUPATEN CIREBON</span>
                    </div>
                    <div style="text-align:center;margin-bottom:12px;">
                        <b style="font-size:13pt;">REKAP KUNJUNGAN TAMU HARIAN</b><br>
                        <span style="font-size:10pt;">${esc(TANGGAL)}</span>
                    </div>
                    ${blok}
                </body>
                </html>`;

            simpanBlob(new Blob(['﻿', dokumen], { type: 'application/msword' }), NAMA_FILE + '.doc');
        } catch (e) {
            alert('Gagal membuat Word: ' + e.message);
            console.error(e);
        }
    }
</script>
@endpush