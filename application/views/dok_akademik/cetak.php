<?php defined('BASEPATH') or exit('No direct script access allowed');
$nama_sekolah = strtoupper(trim((string) ($sekolah->sekolah ?? 'SMA NEGERI 4 TASIKMALAYA')));
$kota = trim((string) ($sekolah->kota ?? 'Tasikmalaya'));
$kepsek = trim((string) ($sekolah->kepsek ?? 'Dra. Hj. Wiwin Widaniawati, M.Pd.'));
$nip_kepsek = trim((string) ($sekolah->nip ?? '19691030 199303 2 004'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bagan Administrasi Guru (CP - ATP - TP)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; background: #e2e8f0; margin: 0; padding: 16px 0; font-size: 10.5pt; }
        .toolbar { max-width: 210mm; margin: 0 auto 12px auto; background: #fff; padding: 10px 16px; border-radius: 10px; }
        .sheet { width: 210mm; min-height: 297mm; margin: 0 auto; background: #fff; padding: 14mm 16mm; box-shadow: 0 6px 24px rgba(15,23,42,.12); }
        .kop { border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; text-align: center; }
        .tbl-bagan { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 9.5pt; }
        .tbl-bagan th, .tbl-bagan td { border: 1px solid #000; padding: 5px 6px; vertical-align: top; }
        .tbl-bagan th { background: #f1f5f9; text-align: center; }
        @media print {
            body { background: #fff; padding: 0; }
            .toolbar { display: none !important; }
            .sheet { width: 100%; margin: 0; padding: 0; box-shadow: none; }
            @page { size: A4 portrait; margin: 12mm; }
        }
    </style>
</head>
<body>
<div class="toolbar d-flex justify-content-between align-items-center">
    <a href="<?= base_url('dok_akademik') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Kembali</a>
    <button onclick="window.print()" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold">Cetak / Simpan PDF</button>
</div>

<div class="sheet">
    <div class="kop">
        <div class="fw-bold" style="font-size: 11pt;">PEMERINTAH DAERAH PROVINSI JAWA BARAT • DINAS PENDIDIKAN</div>
        <div class="fw-bold" style="font-size: 14pt;"><?= htmlspecialchars($nama_sekolah) ?></div>
        <div class="fw-bold mt-1" style="font-size: 11pt;">BAGAN ADMINISTRASI GURU: CAPAIAN PEMBELAJARAN (CP), ATP &amp; TP</div>
        <div style="font-size: 9.5pt;">Kurikulum Merdeka (Referensi BSKAP Kemendikdasmen)<?= !empty($filter_fase) ? ' • ' . htmlspecialchars($filter_fase) : '' ?></div>
    </div>

    <?php if (empty($bagan)): ?>
        <p class="text-center py-4">Tidak ada data CP, ATP &amp; TP untuk dicetak.</p>
    <?php else: ?>
        <?php foreach ($bagan as $cp): ?>
            <div class="mb-3" style="page-break-inside: avoid;">
                <div style="background: #f8fafc; border: 1px solid #000; border-bottom: none; padding: 6px 8px;">
                    <div><strong>Mata Pelajaran:</strong> <?= htmlspecialchars($cp->nama_mapel) ?> (<?= htmlspecialchars($cp->fase) ?>) &bull; <strong>Elemen:</strong> <?= htmlspecialchars($cp->elemen) ?></div>
                    <div style="font-size: 9.5pt; margin-top: 3px;"><strong>CP:</strong> <?= htmlspecialchars($cp->deskripsi_cp) ?></div>
                </div>
                <table class="tbl-bagan">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Kode ATP</th>
                            <th style="width: 150px;">Materi Pokok &amp; Alur</th>
                            <th style="width: 55px;">Kls/JP</th>
                            <th style="width: 75px;">Kode TP</th>
                            <th>Tujuan Pembelajaran (TP) &amp; Indikator (KKTP)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($cp->atps)): ?>
                            <tr><td colspan="5" class="text-center">Belum ada ATP/TP.</td></tr>
                        <?php else: ?>
                            <?php foreach ($cp->atps as $atp): ?>
                                <?php if (empty($atp->tps)): ?>
                                    <tr>
                                        <td class="text-center"><?= htmlspecialchars($atp->kode_atp) ?></td>
                                        <td><strong><?= htmlspecialchars($atp->materi_pokok) ?></strong><br><?= htmlspecialchars($atp->alur_pembelajaran) ?></td>
                                        <td class="text-center"><?= htmlspecialchars($atp->kelas) ?>/S<?= htmlspecialchars($atp->semester) ?><br><?= htmlspecialchars($atp->alokasi_waktu) ?></td>
                                        <td colspan="2" class="text-muted">Belum ada TP</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($atp->tps as $idx => $tp): ?>
                                        <tr>
                                            <?php if ($idx === 0): ?>
                                                <td rowspan="<?= count($atp->tps) ?>" class="text-center fw-bold"><?= htmlspecialchars($atp->kode_atp) ?></td>
                                                <td rowspan="<?= count($atp->tps) ?>"><strong><?= htmlspecialchars($atp->materi_pokok) ?></strong><br><?= htmlspecialchars($atp->alur_pembelajaran) ?></td>
                                                <td rowspan="<?= count($atp->tps) ?>" class="text-center"><?= htmlspecialchars($atp->kelas) ?>/S<?= htmlspecialchars($atp->semester) ?><br><?= htmlspecialchars($atp->alokasi_waktu) ?></td>
                                            <?php endif; ?>
                                            <td class="text-center fw-bold"><?= htmlspecialchars($tp->kode_tp) ?></td>
                                            <td>
                                                <?= htmlspecialchars($tp->deskripsi_tp) ?>
                                                <?php if (!empty($tp->indikator_ketercapaian)): ?>
                                                    <div style="font-size: 8.5pt; color: #333; margin-top: 2px;"><em>KKTP: <?= htmlspecialchars($tp->indikator_ketercapaian) ?></em></div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between mt-4" style="page-break-inside: avoid;">
        <div style="width: 42%;">
            <div>Mengetahui,</div>
            <div>Kepala <?= htmlspecialchars(ucwords(strtolower($nama_sekolah))) ?></div>
            <div style="height: 55px;"></div>
            <div class="fw-bold text-decoration-underline"><?= htmlspecialchars($kepsek) ?></div>
            <div>NIP. <?= htmlspecialchars($nip_kepsek) ?></div>
        </div>
        <div style="width: 42%;">
            <div><?= htmlspecialchars($kota) ?>, <?= date('d/m/Y') ?></div>
            <div>Guru Mata Pelajaran</div>
            <div style="height: 55px;"></div>
            <div class="fw-bold">___________________________</div>
            <div>NIP. _______________________</div>
        </div>
    </div>
</div>
</body>
</html>
