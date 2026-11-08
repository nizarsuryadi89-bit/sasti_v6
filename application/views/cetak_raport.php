<style>
    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: #f8fafc;
    }
    .raport-container {
        max-width: 1000px;
        margin: 2rem auto;
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .header-section {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 3px solid #e2e8f0;
    }
    .header-section img {
        height: 90px;
        margin-bottom: 1rem;
    }
    .header-section h6 {
        font-size: 0.875rem;
        line-height: 1.6;
        color: #374151;
        margin: 0;
    }
    .header-section h5 {
        font-size: 1.25rem;
        color: #1e40af;
        margin-top: 0.75rem;
    }
    .header-section small {
        font-size: 0.75rem;
        color: #64748b;
    }
    .header-section hr {
        margin: 1rem 0;
        border: none;
        border-top: 2px solid #e2e8f0;
    }
    .title-raport {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        display: inline-block;
        margin-top: 1rem;
        font-size: 1.1rem;
    }
    .siswa-info-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
    }
    .siswa-info-card img {
        border-radius: 8px;
        border: 2px solid #e2e8f0;
    }
    .siswa-info-card p {
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
    }
    .siswa-info-card strong {
        color: #1e40af;
    }
    .section-title {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        margin-bottom: 1rem;
        font-size: 1rem;
        font-weight: 600;
    }
    .table {
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .table thead {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
    }
    .table thead th {
        border: none;
        padding: 0.75rem 1rem;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .table tbody td {
        padding: 0.75rem 1rem;
        border-color: #e2e8f0;
        font-size: 0.9rem;
    }
    .table tbody tr:last-child {
        background: #f8fafc;
    }
    .table tbody tr:last-child th {
        border-color: #e2e8f0;
        color: #1e40af;
        font-weight: 700;
    }
    .signature-section {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 2px solid #e2e8f0;
    }
    .signature-box {
        text-align: center;
        padding: 1rem;
    }
    .signature-box p {
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        color: #374151;
    }
    .signature-box strong {
        color: #1e40af;
    }
    .ttd-space {
        height: 80px;
        margin: 1rem 0;
    }
    .btn-print {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }
    @media print {
        body {
            background: white;
        }
        .raport-container {
            box-shadow: none;
            padding: 1rem;
            margin: 0;
        }
        .no-print {
            display: none !important;
        }
        .header-section {
            border-bottom: 2px solid #000;
        }
        .table thead {
            background: #3b82f6 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .section-title {
            background: #fbbf24 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .title-raport {
            background: #3b82f6 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page-break {
            page-break-after: always;
        }
    }
    @media (max-width: 768px) {
        .raport-container {
            padding: 1rem;
            margin: 1rem;
        }
        .header-section img {
            height: 70px;
        }
        .table {
            font-size: 0.85rem;
        }
        .table thead th,
        .table tbody td {
            padding: 0.5rem;
        }
    }
</style>

<div class="raport-container">
    <?php $this->load->view('components/header', [
    'title' => 'PEMERINTAH DAERAH PROVINSI JAWA BARAT<br>DINAS PENDIDIKAN JAWA BARAT<br>CABANG DINAS PENDIDIKAN WILAYAH XII',
    'subtitle' => '',
    'actions' => ''
]); ?>

    <div class="siswa-info-card">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                <?php
                $foto = !empty($siswa['foto']) && file_exists(FCPATH . 'assets/foto_siswa/' . $siswa['foto'])
                    ? base_url('assets/foto_siswa/' . $siswa['foto'])
                    : base_url('assets/foto_siswa/default.jpg');
                ?>
                <img width="100px" src="<?= $foto ?>" alt="Foto Siswa" class="img img-responsive">
            </div>
            <div class="col-md-10">
                <p class="mb-2"><strong>NAMA:</strong> <?= htmlspecialchars($siswa['nama']) ?></p>
                <p class="mb-2"><strong>NISN/NIS:</strong> <?= htmlspecialchars($siswa['nisn']) ?> / <?= htmlspecialchars($siswa['nim']) ?></p>
                <p class="mb-0"><strong>Kelas:</strong> <?= htmlspecialchars($siswa['rombel_nama']) ?></p>
            </div>
        </div>
    </div>

    <?php if (isset($is_my_walikelas) && $is_my_walikelas): ?>
    <div class="card border-0 mb-4 no-print" style="background: #eef2ff; border-radius: 12px; border: 1px solid #c7d2fe !important;">
        <div class="card-body p-4">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-pencil-square me-2"></i>Informasi Pribadi / Catatan Wali Kelas</h6>
            <form action="<?= base_url('siswa/simpan_catatan_walikelas') ?>" method="post">
                <input type="hidden" name="nim" value="<?= $siswa['nim'] ?>">
                <div class="mb-3">
                    <textarea class="form-control border-primary bg-white" name="catatan_walikelas" rows="3" placeholder="Contoh: Siswa termasuk menengah kebawah, anak yatim piatu, perlu perhatian khusus, dll..."><?= htmlspecialchars($siswa['catatan_walikelas'] ?? '') ?></textarea>
                    <small class="text-muted mt-2 d-block"><i class="bi bi-lock-fill me-1"></i>Catatan ini bersifat rahasia dan hanya dapat dikelola oleh Anda sebagai Wali Kelas.</small>
                </div>
                <button type="submit" class="btn btn-primary px-4 rounded-pill"><i class="bi bi-save me-2"></i>Simpan Catatan</button>
            </form>

            <?php if (!empty($jurnal_walikelas)): ?>
            <hr class="my-4 border-primary opacity-25">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-clock-history me-2"></i>Riwayat Jurnal Kelas</h6>
            <div class="timeline" style="max-height: 300px; overflow-y: auto; padding-right: 10px;">
                <?php foreach($jurnal_walikelas as $j): ?>
                <div class="p-3 bg-white rounded-3 shadow-sm mb-3 border-start border-primary border-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-primary fw-bold"><i class="bi bi-calendar-event me-1"></i> <?= date('d M Y', strtotime($j->tanggal)) ?></small>
                        <small class="text-muted"><i class="bi bi-person me-1"></i> <?= htmlspecialchars($j->penulis ?? 'Wali Kelas') ?></small>
                    </div>
                    <p class="mb-0 text-dark"><?= nl2br(htmlspecialchars($j->catatan)) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php elseif (!empty($siswa['catatan_walikelas'])): ?>
    <div class="alert alert-info mb-4 border-0 no-print" style="background: #eef2ff; border-radius: 12px; color: #1e40af;">
        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle-fill me-2"></i>Informasi Khusus Siswa</h6>
        <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($siswa['catatan_walikelas']) ?></p>
    </div>
    <?php endif; ?>

    <div class="section-title">
        <i class="bi bi-trophy-fill me-2"></i>Daftar Reward
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center" style="width: 60px;">No</th>
                <th>Nama Reward</th>
                <th class="text-center" style="width: 100px;">Point</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $jmlreward = 0;
            if (!empty($reward_siswa)):
                foreach ($reward_siswa as $pel):
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($pel->reward_nama) ?></td>
                <td class="text-center"><?= $pel->reward_point ?></td>
            </tr>
            <?php 
                $jmlreward += $pel->reward_point;
                endforeach;
            endif;
            ?>
            <tr>
                <th colspan="2" class="text-end">Jumlah</th>
                <th class="text-center"><?= $jmlreward ?></th>
            </tr>
        </tbody>
    </table>

    <div class="section-title">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>Daftar Pelanggaran Yang Dilakukan Siswa
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center" style="width: 60px;">No</th>
                <th>Nama Pelanggaran</th>
                <th>Waktu Melakukan Pelanggaran</th>
                <th class="text-center" style="width: 100px;">Point</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $jmlpelanggaran = 0;
            if (!empty($pelanggaran_siswa)):
                foreach ($pelanggaran_siswa as $pel):
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($pel->pelanggaran_nama) ?></td>
                <td><?= date('d M Y', strtotime($pel->pelanggaran_tgl)) ?></td>
                <td class="text-center"><?= $pel->pelanggaran_point ?></td>
            </tr>
            <?php 
                $jmlpelanggaran += $pel->pelanggaran_point;
                endforeach;
            endif;
            ?>
            <tr>
                <th colspan="3" class="text-end">Jumlah</th>
                <th class="text-center"><?= $jmlpelanggaran ?></th>
            </tr>
        </tbody>
    </table>

    <div class="signature-section">
        <div class="row">
            <div class="col-md-4">
                <div class="signature-box">
                    <p class="mb-2">Mengetahui,<br>Orang Tua Siswa</p>
                    <div class="ttd-space"></div>
                    <p class="mb-0">(...............................)</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="signature-box">
                    <p class="mb-2">Mengetahui,<br>Wali Kelas</p>
                    <div class="ttd-space"></div>
                    <p class="mb-0">
                        <strong><?= htmlspecialchars($walikelas['guru_namalengkap'] ?? '-') ?></strong><br>
                        <small>NIP. <?= htmlspecialchars($walikelas['guru_nip'] ?? '-') ?></small>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="signature-box">
                    <p class="mb-2">Tasikmalaya, <?= date('d F Y') ?><br>Guru BP/BK</p>
                    <div class="ttd-space"></div>
                    <p class="mb-0">
                        <strong><?= htmlspecialchars($bp['guru_namalengkap'] ?? '-') ?></strong><br>
                        <small><?= htmlspecialchars($bp['guru_nip'] ?? '-') ?></small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center no-print mt-4">
        <button onclick="window.print()" class="btn btn-print">
            <i class="bi bi-printer-fill me-2"></i>Cetak / Print
        </button>
    </div>
</div>
