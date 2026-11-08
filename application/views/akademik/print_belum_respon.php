<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Belum Respon - <?= htmlspecialchars($materi->judul) ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        @page {
            size: A4;
            margin: 15mm 15mm 20mm 15mm;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            font-size: 11pt;
            color: #1e293b;
            background: #fff;
            padding: 20px;
        }

        /* ---- Header ---- */
        .doc-header {
            display: flex;
            align-items: center;
            gap: 16px;
            border-bottom: 3px solid #f59e0b;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .doc-header .logo-box {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
        }
        .doc-header .doc-titles h2 {
            font-size: 15pt;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-header .doc-titles p {
            font-size: 9pt;
            color: #64748b;
            margin: 0;
        }

        /* ---- Info Table ---- */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 24px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 18px;
        }
        .info-row {
            display: flex;
            gap: 6px;
            font-size: 9.5pt;
            align-items: flex-start;
        }
        .info-label {
            color: #92400e;
            font-weight: 600;
            min-width: 110px;
            flex-shrink: 0;
        }
        .info-value {
            color: #1e293b;
        }

        /* ---- Summary Badge ---- */
        .summary-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 18px;
        }
        .summary-chip {
            flex: 1;
            text-align: center;
            padding: 10px 8px;
            border-radius: 10px;
            font-size: 9pt;
        }
        .chip-total  { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
        .chip-respon { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .chip-belum  { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        .summary-chip .chip-num {
            font-size: 18pt;
            font-weight: 700;
            display: block;
            line-height: 1;
            margin-bottom: 2px;
        }

        /* ---- Table ---- */
        .student-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
        }
        .student-table thead tr {
            background: linear-gradient(90deg, #f59e0b, #d97706);
            color: #fff;
        }
        .student-table thead th {
            padding: 9px 10px;
            font-weight: 600;
            font-size: 9pt;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border: none;
        }
        .student-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }
        .student-table tbody tr:nth-child(even) {
            background: #fffbeb;
        }
        .student-table tbody tr:last-child {
            border-bottom: 2px solid #f59e0b;
        }
        .student-table td {
            padding: 8px 10px;
            vertical-align: middle;
        }
        .avatar-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 10pt;
            color: #fff;
            flex-shrink: 0;
            margin-right: 8px;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 8pt;
            font-weight: 600;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        /* ---- Empty State ---- */
        .empty-box {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
        }
        .empty-box .emoji { font-size: 36pt; display: block; margin-bottom: 10px; }
        .empty-box h4 { color: #15803d; font-size: 13pt; margin-bottom: 6px; }

        /* ---- Footer / TTD ---- */
        .ttd-section {
            margin-top: 36px;
            display: flex;
            justify-content: flex-end;
        }
        .ttd-box {
            text-align: center;
            width: 200px;
        }
        .ttd-box p { font-size: 9.5pt; margin-bottom: 4px; }
        .ttd-box .nama-guru {
            font-weight: 700;
            text-decoration: underline;
            font-size: 10pt;
            margin-top: 48px;
        }

        /* ---- Watermark ---- */
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 80pt;
            font-weight: 900;
            color: rgba(245, 158, 11, 0.05);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
        }

        /* ---- Print Button ---- */
        .btn-print {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            font-size: 11pt;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            z-index: 999;
        }
        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(245, 158, 11, 0.5);
        }
    </style>
</head>
<body>

<div class="watermark">BELUM RESPON</div>

<?php
    $total_belum  = count($siswa_belum);
    $total_respon = max(0, $total_siswa - $total_belum);
    $persen_belum = $total_siswa > 0 ? round(($total_belum / $total_siswa) * 100) : 0;
    $avatar_colors = ['#4f46e5','#10b981','#f59e0b','#ef4444','#0ea5e9','#8b5cf6','#ec4899','#14b8a6'];
?>

<!-- Header -->
<div class="doc-header">
    <div class="logo-box">⏳</div>
    <div class="doc-titles">
        <h2>Daftar Siswa Belum Merespon Materi</h2>
        <p>Dicetak pada <?= $tanggal ?> &nbsp;|&nbsp; Dokumen Akademik</p>
    </div>
</div>

<!-- Info Grid -->
<div class="info-grid">
    <div class="info-row">
        <span class="info-label">Materi</span>
        <span>: <span class="info-value"><?= htmlspecialchars($materi->judul) ?></span></span>
    </div>
    <div class="info-row">
        <span class="info-label">Mata Pelajaran</span>
        <span>: <span class="info-value"><?= htmlspecialchars($mapel) ?></span></span>
    </div>
    <div class="info-row">
        <span class="info-label">Kelas / Rombel</span>
        <span>: <span class="info-value"><?= htmlspecialchars($rombel) ?></span></span>
    </div>
    <div class="info-row">
        <span class="info-label">Guru Pengampu</span>
        <span>: <span class="info-value"><?= htmlspecialchars($guru) ?></span></span>
    </div>
    <?php if ($materi->kd): ?>
    <div class="info-row">
        <span class="info-label">Capaian (CP)</span>
        <span>: <span class="info-value"><?= htmlspecialchars($materi->kd) ?></span></span>
    </div>
    <?php endif; ?>
    <?php if ($materi->tp): ?>
    <div class="info-row">
        <span class="info-label">Tujuan (TP)</span>
        <span>: <span class="info-value"><?= htmlspecialchars($materi->tp) ?></span></span>
    </div>
    <?php endif; ?>
</div>

<!-- Summary Bar -->
<div class="summary-bar">
    <div class="summary-chip chip-total">
        <span class="chip-num"><?= $total_siswa ?></span>
        Total Siswa
    </div>
    <div class="summary-chip chip-respon">
        <span class="chip-num"><?= $total_respon ?></span>
        Sudah Merespon
    </div>
    <div class="summary-chip chip-belum">
        <span class="chip-num"><?= $total_belum ?></span>
        Belum Merespon (<?= $persen_belum ?>%)
    </div>
</div>

<!-- Table -->
<?php if (empty($siswa_belum)): ?>
<div class="empty-box">
    <span class="emoji">🎉</span>
    <h4>Semua Siswa Sudah Merespon!</h4>
    <p style="font-size:9.5pt;">Tidak ada siswa yang tertinggal untuk materi ini.</p>
</div>
<?php else: ?>
<table class="student-table">
    <thead>
        <tr>
            <th style="width:40px; text-align:center;">No</th>
            <th>Nama Siswa</th>
            <th style="width:130px; text-align:center;">NIM / NIS</th>
            <th style="width:100px; text-align:center;">Status</th>
            <th style="width:130px; text-align:center;">Paraf Siswa</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($siswa_belum as $i => $s): 
            $color = $avatar_colors[$i % count($avatar_colors)];
            $inisial = mb_strtoupper(mb_substr($s->nama, 0, 1));
        ?>
        <tr>
            <td style="text-align:center; font-weight:600; color:#64748b;"><?= $i + 1 ?></td>
            <td>
                <div style="display:flex; align-items:center;">
                    <div class="avatar-circle" style="background:<?= $color ?>;"><?= $inisial ?></div>
                    <span style="font-weight:600;"><?= htmlspecialchars($s->nama) ?></span>
                </div>
            </td>
            <td style="text-align:center; color:#64748b; font-size:9pt;"><?= htmlspecialchars($s->nim) ?></td>
            <td style="text-align:center;">
                <span class="status-badge">⏳ Belum</span>
            </td>
            <td style="border-left:1px dashed #fde68a;">&nbsp;</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<!-- TTD -->
<div class="ttd-section">
    <div class="ttd-box">
        <p><?= $tanggal ?><br>Guru Mata Pelajaran,</p>
        <p class="nama-guru"><?= htmlspecialchars($guru) ?></p>
    </div>
</div>

<!-- Print Button (screen only) -->
<button class="btn-print no-print" onclick="window.print()">
    🖨️ Cetak / Simpan PDF
</button>

<script>
    // Auto print saat buka tab baru (opsional, bisa di-comment jika tidak diinginkan)
    // window.addEventListener('load', () => setTimeout(() => window.print(), 500));
</script>

</body>
</html>
