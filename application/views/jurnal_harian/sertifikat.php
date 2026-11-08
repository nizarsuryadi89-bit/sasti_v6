<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Penghargaan 7 Kebiasaan Anak Hebat - <?= htmlspecialchars($siswa['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        body {
            background: #f8fafc;
            font-family: 'Georgia', serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .cert-card {
            width: 1050px;
            height: 740px;
            background: #ffffff;
            border: 12px solid #312e81;
            padding: 40px;
            position: relative;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            box-sizing: border-box;
        }
        .cert-inner-border {
            border: 2px solid #eab308;
            height: 100%;
            padding: 30px;
            text-align: center;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .cert-title {
            font-family: 'Times New Roman', serif;
            font-size: 2.8rem;
            font-weight: bold;
            color: #1e1b4b;
            letter-spacing: 2px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .cert-sub {
            font-size: 1.2rem;
            color: #4f46e5;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .student-name {
            font-size: 2.5rem;
            font-weight: bold;
            color: #0f172a;
            border-bottom: 2px solid #312e81;
            display: inline-block;
            padding: 0 30px 5px 30px;
            margin: 15px 0;
        }
        .grade-badge {
            font-size: 2rem;
            font-weight: bold;
            color: #eab308;
            background: #1e1b4b;
            border-radius: 50px;
            padding: 5px 35px;
            display: inline-block;
        }
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .cert-card {
                box-shadow: none;
                width: 100vw;
                height: 100vh;
                border-width: 10px;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="no-print position-fixed top-0 end-0 p-3 z-3">
    <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-lg fw-bold">
        <i class="bi bi-printer-fill me-1"></i> Cetak Sertifikat
    </button>
</div>

<div class="cert-card">
    <div class="cert-inner-border">
        <div>
            <div class="cert-title">SERTIFIKAT PENGHARGAAN</div>
            <div class="cert-sub">GERAKAN 7 KEBIASAAN ANAK HEBAT</div>
        </div>

        <div>
            <p class="text-muted mb-1 fs-5">Diberikan kepada siswa hebat:</p>
            <div class="student-name"><?= htmlspecialchars($siswa['nama']) ?></div>
            <p class="text-dark fs-6 mb-2">NISN/NIM: <strong><?= htmlspecialchars($siswa['nim']) ?></strong> | Kelas: <strong><?= htmlspecialchars($siswa['rombel_nama']) ?></strong></p>
            <p class="text-secondary px-5">Telah secara konsisten dan aktif melaksanakan serta mencatatkan <strong>7 Kebiasaan Anak Hebat</strong> (Bangun Pagi, Beribadah, Berolahraga, Makan Sehat, Gemar Membaca, Membantu Orang Tua, & Tidur Tepat Waktu) pada Jurnal Harian Siswa.</p>
        </div>

        <div>
            <div class="mb-3">
                <span class="grade-badge">PREDIKAT: <?= $grade ?></span>
            </div>
            <div class="d-flex justify-content-between align-items-end px-5 mt-4">
                <div class="text-center">
                    <small class="text-muted d-block">Mengetahui,</small>
                    <strong class="d-block text-dark mt-4">Wali Kelas</strong>
                </div>
                <div class="text-center">
                    <small class="text-muted d-block">Diterbitkan Tanggal: <?= $tanggal_cetak ?></small>
                    <strong class="d-block text-dark mt-4">Kepala Sekolah / Tim Karakter</strong>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
