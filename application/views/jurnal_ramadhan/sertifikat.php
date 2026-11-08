<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Keikutsertaan - <?= $siswa['nama'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --blue-primary: #0d3c7d;
            --orange-primary: #f0891d;
            --blue-light: #e6f0ff;
            --text-dark: #1a1a1a;
            --text-muted: #555;
        }

        @page {
            size: A4 landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f0f2f5;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .cert-container {
            width: 297mm;
            height: 210mm;
            background: rgba(255, 255, 255, 0.5);
            position: relative;
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 20px 40px;
            box-sizing: border-box;
        }

        /* Background Decorations */
        .decor-circle {
            position: absolute;
            border-radius: 50%;
            z-index: 1;
            opacity: 0.5;
        }

        .decor-blue-top {
            top: -150px;
            left: -150px;
            width: 400px;
            height: 400px;
            background: var(--blue-primary);
        }

        .decor-orange-top {
            top: -100px;
            left: 200px;
            width: 150px;
            height: 150px;
            border: 25px solid var(--orange-primary);
            background: transparent;
        }

        .decor-blue-bottom {
            bottom: -150px;
            left: -100px;
            width: 450px;
            height: 450px;
            background: var(--blue-primary);
        }

        .decor-orange-bottom {
            bottom: -50px;
            left: 300px;
            width: 250px;
            height: 100px;
            background: var(--blue-primary);
            border-radius: 100px 100px 0 0;
        }

        .decor-blue-right {
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            border: 35px solid var(--blue-primary);
            background: transparent;
        }

        .decor-orange-right {
            top: 20px;
            right: -20px;
            width: 180px;
            height: 180px;
            border: 20px solid var(--orange-primary);
            background: transparent;
        }

        /* Dot Patterns */
        .dots {
            position: absolute;
            width: 120px;
            height: 180px;
            background-image: radial-gradient(var(--orange-primary) 2px, transparent 2px);
            background-size: 20px 20px;
            z-index: 1;
            opacity: 0.5;
        }

        .dots-left {
            top: 100px;
            left: 30px;
        }

        .dots-right {
            bottom: 50px;
            right: 30px;
            background-image: radial-gradient(var(--blue-primary) 2px, transparent 2px);
        }

        .cert-content {
            position: relative;
            z-index: 10;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .header-logos {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            width: 100%;
            padding: 0 40px;
            box-sizing: border-box;
        }

        .header-logos img {
            height: 70px;
            width: auto;
            object-fit: contain;
        }

        .main-title {
            text-align: center;
        }

        .main-title h1 {
            font-size: 48px;
            font-weight: 900;
            color: var(--orange-primary);
            margin: 0;
            letter-spacing: 12px;
            text-transform: uppercase;
        }

        .main-title .nomor {
            font-size: 14px;
            color: var(--text-dark);
            font-weight: 600;
            margin: 0 0 10px;
        }

        .main-title h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--blue-primary);
            margin: 0;
            letter-spacing: 10px;
            text-transform: uppercase;
        }

        .recipient-section {
            text-align: center;
            margin-top: 15px;
        }

        .recipient-section p {
            font-size: 18px;
            color: var(--blue-primary);
            font-weight: 600;
            margin-bottom: 5px;
        }

        .recipient-name {
            font-size: 36px;
            font-weight: 700;
            color: var(--blue-primary);
            display: inline-block;
            border-bottom: 3px solid var(--blue-primary);
            padding: 0 40px 5px;
            margin-bottom: 5px;
        }

        .sebagai {
            font-size: 18px;
            font-weight: 700;
            color: var(--blue-primary);
            letter-spacing: 8px;
            margin: 10px 0;
            text-transform: uppercase;
        }

        .sebagai-role {
            font-size: 28px;
            font-weight: 800;
            color: var(--blue-primary);
            letter-spacing: 6px;
            margin: 0;
            text-transform: uppercase;
        }

        .description {
            text-align: center;
            font-size: 15px;
            line-height: 1.4;
            color: var(--blue-primary);
            margin: 10px auto;
            max-width: 900px;
            font-weight: 500;
        }

        .info-footer {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .tanggal-cetak {
            font-size: 18px;
            font-weight: 700;
            color: var(--blue-primary);
            margin-bottom: 5px;
        }

        .signature-container {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 0 40px;
            box-sizing: border-box;
        }

        .signature-box {
            text-align: center;
            position: relative;
            width: 350px;
        }

        .signature-box .e-sign {
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 5px;
        }

        .signature-box .role {
            font-size: 13px;
            font-weight: 700;
            color: var(--blue-primary);
            margin-bottom: 2px;
        }

        .signature-box .sign-placeholder {
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .signature-box .name {
            font-size: 16px;
            font-weight: 800;
            color: var(--blue-primary);
            border-bottom: 2px solid var(--blue-primary);
            display: inline-block;
            margin-bottom: 2px;
        }

        .signature-box .nip {
            font-size: 13px;
            color: var(--text-dark);
            font-weight: 600;
        }

        .watermark-sign {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120px;
            opacity: 0.15;
            z-index: -1;
        }

        .btn-print {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--blue-primary);
            color: white;
            padding: 15px 30px;
            border-radius: 50px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 100;
            text-decoration: none;
        }

        @media print {
            body {
                background: none;
            }

            .cert-container {
                box-shadow: none;
                transform: scale(0.95);
                margin: 0 auto;
                -webkit-print-color-adjust: exact;
            }

            .btn-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="cert-container">
        <!-- Background Decorations -->
        <div class="decor-circle decor-blue-top"></div>
        <div class="decor-circle decor-orange-top"></div>
        <div class="decor-circle decor-blue-bottom"></div>
        <div class="decor-circle decor-orange-bottom"></div>
        <div class="decor-circle decor-blue-right"></div>
        <div class="decor-circle decor-orange-right"></div>

        <div class="dots dots-left"></div>
        <div class="dots dots-right"></div>

        <div class="cert-content">
            <div class="header-logos">
                <img src="<?= base_url('assets/header.png') ?>" alt="Prov Jabar" style="height: 80px;">

            </div>

            <div class="main-title">
                <h1>Sertifikat</h1>
                <div class="nomor">Nomor : 421.3/<?= rand(1000, 9999) ?>/SMAN.4-Cabdisdik Wil.XII</div>
                <h2>P E N G H A R G A A N</h2>
            </div>

            <div class="recipient-section">
                <p>di berikan kepada :</p>
                <div class="recipient-name"><?= $siswa['nama'] ?></div>
                <div class="recipient-info"
                    style="font-size: 18px; color: var(--blue-primary); font-weight: 700; margin-top: 5px; text-transform: uppercase; letter-spacing: 2px;">
                    NIS.
                    <?= $siswa['nim'] ?> &nbsp; | &nbsp; KELAS.
                    <?= $siswa['rombel_nama'] ?>
                </div>
                <br>
                <div class="sebagai">S E B A G A I</div>
                <div class="sebagai-role">P E S E R T A</div>
            </div>

            <div class="description">
                Pada Rangkaian Acara <strong>Pesantren Ekologi Ramadhan 1447 H / 2026 M</strong>
                Yang Dilaksanakan di Kampus SMA Negeri 4 Tasikmalaya Pada Tanggal 23 Februari - 14 Maret 2026<br>

                dengan Predikat : <strong><?= $grade ?></strong>
            </div>

            <div class="info-footer">
                <div class="tanggal-cetak">Tasikmalaya, <?= $tanggal_cetak ?></div>
                <div class="signature-container">
                    <div class="signature-box">
                        <div class="e-sign">Ditandatangani secara elektronik oleh :</div>
                        <div class="role">Kepala Sekolah</div>
                        <div class="sign-placeholder">
                            <svg class="watermark-sign" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="50" cy="50" r="40" fill="var(--blue-primary)" opacity="0.1" />
                            </svg>
                        </div>
                        <div class="name">Dra. Hj. Wiwin Widaniawatti, M.Pd</div>
                        <div class="nip">NIP. 196910301993032004</div>
                    </div>
                    <div class="signature-box">
                        <div class="e-sign">Ditandatangani secara elektronik oleh :</div>
                        <div class="role">Ketua Pelaksana</div>
                        <div class="sign-placeholder">
                            <svg class="watermark-sign" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                                <path fill="var(--orange-primary)" d="M50 0 L100 50 L50 100 L0 50 Z" opacity="0.1" />
                            </svg>
                        </div>
                        <div class="name">INDRA NUGRAHA, S.Pd.</div>
                        <div class="nip">NIP. 198704012010011002</div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <button onclick="window.print()" class="btn-print">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
            <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z" />
            <path
                d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a.5.5 0 0 0 0 1h6a.5.5 0 0 0 0-1H5zm6 4v1a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-1h6z" />
        </svg>
        Cetak Sertifikat Sekarang
    </button>
</body>

</html>