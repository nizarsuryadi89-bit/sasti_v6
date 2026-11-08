<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    body {
        background-color: #f8fafc;
    }

    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
        font-family: 'Inter', sans-serif;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .form-label-premium {
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control-premium {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: 0.3s;
        background-color: #f8fafc;
    }

    .form-control-premium:focus {
        background-color: white;
        border-color: var(--p-danger);
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        outline: none;
    }

    .history-card {
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        background: white;
        border: 1px solid #f1f5f9;
        transition: 0.2s;
        position: relative;
    }

    .history-card:hover {
        transform: translateX(5px);
        border-color: #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .status-indicator {
        position: absolute;
        left: 0;
        top: 15%;
        bottom: 15%;
        width: 4px;
        border-radius: 0 4px 4px 0;
    }

    .bg-pending {
        background-color: var(--p-warning);
    }

    .bg-approved {
        background-color: var(--p-success);
    }

    .bg-rejected {
        background-color: var(--p-danger);
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: none;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .btn-premium-light:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .pengguna-body {
            padding: 1rem;
        }
    }

    /* Profile Header Styling */
    .header-premium {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 40px 20px 60px;
        border-radius: 0 0 40px 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.2);
        margin-bottom: 25px;
    }

    .header-premium::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .profile-image-container {
        position: relative;
        width: 60px;
        height: 60px;
    }
</style>

<?php $this->load->view('mobile_siswa/components/header', [
    'title' => 'Pengajuan Izin',
    'back_url' => base_url('home')
]); ?>

    <div class="px-3 mhs-overlap-container">
        <!-- Form Section -->
        <div class="col-lg-12">
            <div class="p-card shadow-sm h-100">
                <div class="card-header bg-white p-4 border-0">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-pencil-square me-2 text-danger"></i>Formulir Izin
                    </h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <form id="formPengajuanIzin">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-premium">Kategori Izin <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-premium" name="jenis_izin" id="jenis_izin"
                                    required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="dispen">Dispensasi</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="pulang">Izin Pulang</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-premium">Label Absensi <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-control-premium" name="keterangan_absen"
                                    id="keterangan_absen" required>
                                    <option value="">-- Pilih Label --</option>
                                    <option value="i">Izin (i)</option>
                                    <option value="s">Sakit (s)</option>
                                    <option value="k">Keluar/Pulang (k)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label-premium">Tanggal Berlaku <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-premium" name="tanggal_absen"
                                    id="tanggal_absen" required min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label-premium">Alasan / Keterangan Lengkap <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control form-control-premium" name="alasan" id="alasan" rows="4"
                                    placeholder="Tulis alasan yang valid..." required></textarea>
                                <div class="form-text text-end"><small class="fw-medium">Minimal 10 karakter</small>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-danger w-100 py-3 fw-bold rounded-4 shadow-lg">
                                    <i class="bi bi-send-fill me-2"></i> Kirim Pengajuan Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- History Section -->
        <div class="col-lg-12 mt-4">
            <div class="p-card shadow-sm h-100">
                <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Status
                        Terbaru</h5>
                    <span
                        class="badge bg-light text-dark shadow-sm rounded-pill fw-bold border p-2 px-3"><?= count($riwayat) ?>
                        Record</span>
                </div>
                <div class="card-body p-4 pt-0" style="max-height: 550px; overflow-y: auto;">
                    <?php if (!empty($riwayat)): ?>
                        <?php foreach ($riwayat as $r): ?>
                            <?php
                            $status = strtolower($r->status_approval);
                            $indicator = 'bg-pending';
                            $text = 'text-warning';
                            $label = 'Menunggu';
                            $icon = 'bi-hourglass-split';
                            if ($status == 'approved') {
                                $indicator = 'bg-approved';
                                $text = 'text-success';
                                $label = 'Disetujui';
                                $icon = 'bi-patch-check-fill';
                            } elseif ($status == 'rejected') {
                                $indicator = 'bg-rejected';
                                $text = 'text-danger';
                                $label = 'Ditolak';
                                $icon = 'bi-x-octagon-fill';
                            }
                            ?>
                            <div class="history-card">
                                <div class="status-indicator <?= $indicator ?>"></div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <div class="fw-bold text-dark fs-6"><?= date('d M Y', strtotime($r->tanggal_absen)) ?>
                                        </div>
                                        <span class="badge bg-light text-dark text-uppercase rounded-pill fw-bold"
                                            style="font-size: 0.65rem;">
                                            <?= htmlspecialchars($r->jenis_izin ?? 'Izin') ?>
                                        </span>
                                    </div>
                                    <div class="fw-bold <?= $text ?> small">
                                        <i class="bi <?= $icon ?> me-1"></i> <?= $label ?>
                                    </div>
                                </div>
                                <p class="text-muted small mb-3"><?= htmlspecialchars($r->alasan) ?></p>

                                <?php if ($status == 'rejected' && !empty($r->alasan_reject)): ?>
                                    <div class="alert alert-danger p-2 border-0 rounded-3 mb-0" style="font-size: 11px;">
                                        <strong>Alasan Penolakan:</strong> <?= htmlspecialchars($r->alasan_reject) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($status == 'approved'): ?>
                                    <div class="mt-3">
                                        <a href="<?= site_url('surat/cetak_surat_izin_pengajuan/' . $r->id) ?>" target="_blank"
                                            class="btn btn-outline-success btn-sm w-100 rounded-pill fw-bold">
                                            <i class="bi bi-printer-fill me-1"></i> Cetak Surat Izin
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 opacity-50">
                            <i class="bi bi-inbox fs-1"></i>
                            <p class="mt-2 fw-medium">Belum ada riwayat pengajuan</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal SOP Service Guide -->
<div class="modal fade" id="modalSOP" tabindex="-1" aria-labelledby="modalSOPLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4"
                style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-20 rounded-3 p-2 me-3">
                        <i class="bi bi-journal-check fs-4"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalSOPLabel">SOP Pengajuan Izin Digital</h5>
                        <small class="text-white-50">Standar Operasional Prosedur Paperless</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 border-end bg-light p-4">
                        <div class="nav flex-column nav-pills gap-2" role="tablist">
                            <button class="nav-link active rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-input" type="button"><i class="bi bi-pencil-fill me-2"></i> Cara
                                Mengisi</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-flow" type="button"><i class="bi bi-arrow-repeat me-2"></i> Alur
                                Approval</button>
                            <button class="nav-link rounded-4 fw-bold py-3 text-start" data-bs-toggle="pill"
                                data-bs-target="#sop-rules" type="button"><i class="bi bi-shield-lock-fill me-2"></i>
                                Peraturan</button>
                        </div>
                    </div>
                    <div class="col-md-8 p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="sop-input">
                                <h6 class="fw-bold mb-3 text-danger">Langkah Pengisian</h6>
                                <ol class="small text-muted ps-3">
                                    <li class="mb-2">Pilih <b>Kategori Izin</b> sesuai keperluan (Sakit/Dispen/Pulang).
                                    </li>
                                    <li class="mb-2">Tentukan <b>Label Absensi</b> agar terekap dengan benar di sistem
                                        guru.</li>
                                    <li class="mb-2">Tulis alasan secara detail (contoh: Nama acara lomba, Rumah Sakit
                                        tujuan, dsb).</li>
                                    <li class="mb-2">Klik tombol <b>Kirim Pengajuan</b> dan tunggu notifikasi sistem.
                                    </li>
                                </ol>
                            </div>
                            <div class="tab-pane fade" id="sop-flow">
                                <h6 class="fw-bold mb-3 text-danger">Mekanisme Verifikasi</h6>
                                <p class="text-muted small">Setelah terkirim, pengajuan Anda akan melewati tahap:</p>
                                <ul class="list-unstyled small text-muted">
                                    <li class="mb-2"><i class="bi bi-check2-circle text-danger me-2"></i> <b>Verifikasi
                                            Guru Piket:</b> Meninjau validitas alasan.</li>
                                    <li class="mb-2"><i class="bi bi-check2-circle text-danger me-2"></i> <b>Approval
                                            Walikelas:</b> (Untuk izin tertentu).</li>
                                    <li><i class="bi bi-check2-circle text-danger me-2"></i> <b>Update Status:</b>
                                        Otomatis terupdate di panel siswa.</li>
                                </ul>
                            </div>
                            <div class="tab-pane fade" id="sop-rules">
                                <h6 class="fw-bold mb-3 text-danger">Syarat & Ketentuan</h6>
                                <div class="alert alert-danger rounded-4 small py-3 border-0">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    Pengajuan yang terbukti palsu akan dikenakan sanksi disiplin berat dan pengurangan
                                    poin kepribadian.
                                </div>
                                <p class="text-muted small">Siswa wajib mencetak surat izin digital setelah status
                                    "Disetujui" sebagai bukti saat melewati gerbang sekolah/piket.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-light text-center">
                <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Saya
                    Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formPengajuanIzin');
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);

                Swal.fire({
                    title: 'Memproses...',
                    text: 'Mengirimkan pengajuan izin Anda',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                fetch('<?= site_url('surat/simpan_pengajuan_izin') ?>', {
                    method: 'POST',
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terkirim!',
                                text: data.message,
                                confirmButtonColor: '#ef4444'
                            }).then(() => { location.reload(); });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: data.message, confirmButtonColor: '#1e293b' });
                        }
                    })
                    .catch(error => {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem server.' });
                    });
            });
        }
    });
</script>