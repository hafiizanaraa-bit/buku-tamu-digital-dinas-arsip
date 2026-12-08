<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Kunjungan | Buku Tamu Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #12294a;
            --navy-dark: #0b1b33;
            --navy-light: #1f4172;
            --gold: #c9a24d;
            --gold-light: #e8d5a3;
            --gold-dark: #a9822f;
            --ivory: #fbf8f1;
            --text: #1e293b;
            --muted: #64748b;
            --line: rgba(18, 41, 74, 0.10);
            --no: #b4283f;
            --no-bg: rgba(180, 40, 63, .09);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            padding: 24px;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 8% 12%, rgba(31, 65, 114, .16) 0, transparent 30%),
                radial-gradient(circle at 92% 88%, rgba(201, 162, 77, .22) 0, transparent 32%),
                radial-gradient(rgba(18, 41, 74, .07) 1px, transparent 1px),
                #f1ede4;
            background-size: auto, auto, 22px 22px, auto;
            background-attachment: fixed;
        }

        .decoration {
            position: fixed;
            border: 1px solid rgba(201, 162, 77, .45);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }

        .decoration.one {
            width: 340px;
            height: 340px;
            top: -140px;
            left: -110px;
        }

        .decoration.two {
            width: 440px;
            height: 440px;
            bottom: -170px;
            right: -110px;
        }

        .container {
            width: 100%;
            max-width: 520px;
            margin: 16px auto;
            position: relative;
            z-index: 1;
            overflow: hidden;
            border-radius: 28px;
            background: var(--ivory);
            border: 1px solid var(--line);
            box-shadow: 0 30px 80px rgba(11, 27, 51, .20);
            animation: muncul .8s ease both;
        }

        .top-bar {
            height: 8px;
            background: linear-gradient(90deg, var(--navy-dark), var(--gold), var(--navy-light));
        }

        .content {
            padding: 36px 36px 34px;
        }

        .icon-box {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 36px;
            line-height: 1;
            background: linear-gradient(135deg, var(--navy), var(--navy-dark));
            border: 4px solid var(--gold);
            box-shadow: 0 0 0 8px rgba(201, 162, 77, .15);
        }

        .heading {
            margin-bottom: 22px;
            text-align: center;
        }

        .heading h1 {
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .heading p {
            margin-top: 14px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .alert-error {
            margin-bottom: 18px;
            padding: 13px 16px;
            color: var(--no);
            font-size: 12px;
            line-height: 1.7;
            background: var(--no-bg);
            border-left: 4px solid var(--no);
            border-radius: 12px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .3px;
        }

        .form-group input {
            width: 100%;
            min-height: 52px;
            padding: 0 18px;
            color: var(--navy);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            background: white;
            border: 1.5px solid rgba(18, 41, 74, .18);
            border-radius: 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-group input::placeholder {
            color: #9aa5b5;
            font-weight: 400;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 4px rgba(201, 162, 77, .18);
        }

        .form-group small {
            display: block;
            margin-top: 7px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .submit-btn {
            width: 100%;
            min-height: 58px;
            margin-top: 6px;
            padding: 0 8px 0 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: none;
            border-radius: 999px;
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .3px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--navy), var(--navy-dark));
            box-shadow:
                0 14px 30px rgba(18, 41, 74, .30),
                inset 0 0 0 1px rgba(255, 255, 255, .06);
            transition: transform .25s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .submit-btn .btn-icon {
            width: 42px;
            height: 42px;
            margin-left: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: var(--navy-dark);
            background: linear-gradient(135deg, var(--gold-light), var(--gold));
            box-shadow: 0 5px 12px rgba(0, 0, 0, .28);
        }

        .submit-btn .icon,
        .back-link .icon {
            width: 20px;
            height: 20px;
            display: block;
            fill: none;
            stroke: currentColor;
            stroke-width: 2.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .submit-btn:focus-visible,
        .back-link:focus-visible,
        .form-group input:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px #fff, 0 0 0 6px var(--gold);
        }

        .back-link {
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--navy-light);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--navy);
        }

        .info {
            margin-top: 22px;
            padding: 15px 18px;
            color: var(--navy-light);
            font-size: 12px;
            line-height: 1.8;
            background: rgba(18, 41, 74, .06);
            border-left: 4px solid var(--gold);
            border-radius: 12px;
        }

        .footer {
            padding: 20px;
            text-align: center;
            color: #7b8799;
            font-size: 12px;
            line-height: 1.8;
            background: #f3efe6;
            border-top: 1px solid var(--line);
        }

        @keyframes muncul {
            from {
                opacity: 0;
                transform: scale(.98);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .container {
                margin: 8px auto;
                border-radius: 22px;
            }

            .top-bar {
                height: 6px;
            }

            .content {
                padding: 26px 18px 26px;
            }

            .icon-box {
                width: 70px;
                height: 70px;
                font-size: 32px;
            }

            .heading h1 {
                font-size: 23px;
            }

            .heading p {
                font-size: 12px;
            }

            .submit-btn {
                min-height: 54px;
                padding-left: 22px;
                font-size: 14px;
            }

            .submit-btn .btn-icon {
                width: 40px;
                height: 40px;
            }

            .footer {
                padding: 16px 12px;
                font-size: 10px;
            }
        }
    </style>
</head>

<body>

<div class="decoration one"></div>
<div class="decoration two"></div>

<div class="container">

    <div class="top-bar"></div>

    <main class="content">

        <div class="icon-box">🔎</div>

        <div class="heading">
            <h1>Cek Status Kunjungan</h1>

            <p>
                Sudah mengajukan janji temu? Masukkan kode kunjungan dan nomor
                telepon Anda untuk melihat apakah permohonan
                <strong>diterima</strong> atau <strong>ditolak</strong>,
                serta mengunduh nomor antrian.
            </p>
        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('buku-tamu.cek-status.cari') }}" method="POST" autocomplete="off">
            @csrf

            <div class="form-group">
                <label for="kode">Kode Kunjungan atau Nomor Antrian</label>

                <input
                    type="text"
                    id="kode"
                    name="kode"
                    value="{{ old('kode') }}"
                    placeholder="Contoh: KJN-20261208-AB12CD atau ANT-001"
                    required
                    autofocus
                >

                <small>
                    Kode kunjungan tertera di halaman konfirmasi saat Anda mengajukan janji temu.
                </small>
            </div>

            <div class="form-group">
                <label for="telepon">Nomor Telepon</label>

                <input
                    type="tel"
                    id="telepon"
                    name="telepon"
                    value="{{ old('telepon') }}"
                    placeholder="Nomor yang dipakai saat mengajukan janji"
                    inputmode="tel"
                    required
                >

                <small>
                    Dipakai untuk memastikan data ini milik Anda.
                </small>
            </div>

            <button type="submit" class="submit-btn">
                Cek Status
                <span class="btn-icon">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </span>
            </button>
        </form>

        <a href="{{ route('home') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

        <div class="info">
            <strong>Informasi:</strong><br>
            Jika permohonan diterima, nomor antrian akan tampil dan dapat diunduh
            dalam bentuk PDF atau JPG. Jika ditolak, alasan penolakan akan ditampilkan
            dan Anda dapat mengajukan jadwal lain.
        </div>

    </main>

    <footer class="footer">
        Dinas Arsip dan Perpustakaan Kabupaten Cirebon
        <br>
        © 2026 Buku Tamu Digital
    </footer>

</div>

</body>
</html>