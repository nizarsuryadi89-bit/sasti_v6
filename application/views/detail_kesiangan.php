<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kesiangan Siswa | SASTI Premium</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --p-primary: #4f46e5;
            --p-success: #10b981;
            --p-danger: #ef4444;
            --p-warning: #f59e0b;
            --p-info: #0ea5e9;
            --p-dark: #1e293b;
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        }

        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        .premium-bg {
            background: linear-gradient(135deg, #fefce8 0%, #f8fafc 100%);
            min-height: 100vh;
            padding-bottom: 3rem;
        }
.p-card {
            background: white;
            border-radius: 24px;
            border: none;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .profile-identity {
            display: flex;
            align-items: center;
            padding: 2rem;
            gap: 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            background: #fff7ed;
            color: #f59e0b;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            flex-shrink: 0;
        }

        .violation-item {
            padding: 1.25rem 2rem;
            border-bottom: 1px solid #f1f5f9;
            transition: 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .violation-item:last-child {
            border-bottom: none;
        }

        .violation-item:hover {
            background-color: #f8fafc;
        }

        .btn-premium {
            border-radius: 16px;
            padding: 1rem 2rem;
            font-weight: 700;
            transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            border: none;
        }

        .btn-warning-premium {
            background: #f59e0b;
            color: #451a03;
            box-shadow: 0 4px 15px -1px rgba(245, 158, 11, 0.4);
        }

        .btn-warning-premium:hover {
            background: #d97706;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(245, 158, 11, 0.5);
            color: #451a03;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        @media (max-width: 768px) {
.profile-identity {
                flex-direction: column;
                text-align: center;
            }
            .btn-premium {
                width: 100%;
                justify-content: center;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="premium-bg">
        <!-- Hero Header -->
        <?php $this->load->view('components/header', [
    'title' => 'Verifikasi Kesiangan ✅',
    'subtitle' => 'Data pelanggaran telah berhasil dicatat ke dalam sistem.',
    'actions' => ''
]); ?>

        <div class="container mt-0">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Profile Card -->
                    <div class="p-card">
                        <div class="profile-identity">
                            <div class="profile-avatar shadow-sm">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold text-dark mb-1"><?= htmlspecialchars($siswa->nama) ?></h3>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-light text-muted border px-3 py-2 rounded-pill fw-bold">NIM: <?= htmlspecialchars($siswa->nim) ?></span>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill fw-bold">Kelas: <?= htmlspecialchars($siswa->rombel) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Violation Summary -->
                        <div class="p-4 bg-light bg-opacity-50">
                            <h6 class="fw-bold text-muted text-uppercase small mb-3" style="letter-spacing: 1px;">Log Pelanggaran Hari Ini</h6>
                            <?php if (!empty($pelanggaran_kesiangan)): ?>
                                <?php foreach ($pelanggaran_kesiangan as $p): ?>
                                    <div class="violation-item bg-white rounded-4 mb-2 shadow-sm border-0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-danger bg-opacity-10 text-danger p-2 rounded-3">
                                                <i class="bi bi-clock-history fs-5"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($p->pelanggaran_nama ?? 'Kesiangan') ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($p->pelanggaran_tgl ?? date('d M Y')) ?></small>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-danger rounded-pill px-3 py-2 fw-800">+<?= $p->pelanggaran_point ?? '0' ?> Poin</span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4 bg-white rounded-4 border border-dashed">
                                    <i class="bi bi-check-circle text-success fs-1 opacity-25"></i>
                                    <p class="text-muted mt-2 mb-0 fw-medium">Tidak ada pelanggaran tambahan hari ini.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Action Hub -->
                    <div class="text-center d-flex flex-column flex-md-row justify-content-center gap-3 mt-4 px-3">
                        <a href="<?= site_url('surat/cetak_surat_izin_masuk_kesiangan/' . $siswa->nim) ?>" target="_blank" class="btn btn-premium btn-warning-premium shadow-lg">
                            <i class="bi bi-printer-fill fs-5"></i> Cetak Surat Izin Masuk
                        </a>
                        <a href="<?= site_url('surat/input_kesiangan') ?>" class="btn btn-premium btn-dark shadow-sm">
                            <i class="bi bi-arrow-left-circle fs-5"></i> Selesai & Kembali
                        </a>
                        <button type="button" class="btn btn-premium bg-white border text-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalSOP">
                            <i class="bi bi-info-circle fs-5"></i> Panduan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal SOP Guide -->
    <div class="modal fade" id="modalSOP" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 28px; overflow: hidden;">
                <div class="modal-header bg-warning border-0 p-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="bi bi-question-circle-fill me-2"></i> Langkah Selanjutnya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex gap-3 mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="fw-bold fs-5">1</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Cetak Bukti Fisik</h6>
                            <p class="text-muted small mb-0">Klik tombol <b>Cetak Surat Izin</b> untuk memberikan tanda masuk kepada siswa tersebut.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="fw-bold fs-5">2</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Serahkan ke Siswa</h6>
                            <p class="text-muted small mb-0">Surat tersebut adalah "Tiket Masuk" kelas yang wajib diserahkan kepada Guru Pengajar.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="fw-bold fs-5">3</span>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Update Otomatis</h6>
                            <p class="text-muted small mb-0">Poin pelanggaran sudah otomatis masuk ke dalam rapor kedisiplinan siswa (E-Disiplin).</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-warning w-100 py-3 fw-bold rounded-pill" data-bs-dismiss="modal">Saya Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>