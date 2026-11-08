<style>
    .habit-card {
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.25rem;
        transition: all 0.25s ease;
        background: #ffffff;
        cursor: pointer;
    }
    .habit-card:hover {
        border-color: #6366f1;
        box-shadow: 0 8px 16px rgba(99, 102, 241, 0.1);
    }
    .habit-card.active {
        border-color: #10b981;
        background-color: #f0fdf4;
    }
    .habit-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .image-preview-box {
        width: 100%;
        max-height: 220px;
        border-radius: 14px;
        object-fit: cover;
        display: none;
        border: 2px dashed #cbd5e1;
    }
</style>

<div class="container-fluid py-4 px-3 px-md-4">

            <!-- Header Section -->
            <?php ob_start(); ?>
            <div class="d-flex gap-2 flex-wrap justify-content-end align-items-center">
                <a href="<?= base_url('jurnal_harian') ?>" class="btn btn-light btn-sm fw-bold rounded-pill px-3 text-dark shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold border border-primary border-opacity-25 shadow-sm">
                    <i class="bi bi-calendar-event me-1"></i> <?= date('d F Y') ?>
                </span>
            </div>
            <?php $actions = ob_get_clean(); ?>
            <?php $this->load->view('components/header', [
                'title' => 'Isi Jurnal 7 Kebiasaan',
                'subtitle' => 'Catat kegiatan pembiasaan karakter unggulmu untuk hari ini.',
                'actions' => $actions
            ]); ?>

            <form action="<?= base_url('jurnal_harian/simpan') ?>" method="POST" id="formJurnalHarian">
                <!-- Card Tanggal -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark"><i class="bi bi-calendar3 me-2 text-primary"></i>Pilih Tanggal Jurnal</label>
                                <input type="date" name="tanggal" id="inputTanggal" class="form-control form-control-lg rounded-3" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                                <small class="text-muted mt-1 d-block">Jurnal diisi harian. Anda tidak dapat mengisi jurnal tanggal masa depan.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 7 Kebiasaan Checklist -->
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-star-fill text-warning me-2"></i>Checklist 7 Kebiasaan Anak Hebat Hari Ini</h5>
                
                <div class="row g-3 mb-4">
                    <!-- Kebiasaan 1 -->
                    <div class="col-12 col-md-6">
                        <div class="habit-card d-flex align-items-center justify-content-between" onclick="toggleHabit(1)">
                            <div class="d-flex align-items-center">
                                <div class="habit-icon-box bg-info bg-opacity-10 text-info me-3">
                                    <i class="bi bi-alarm"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">1. Bangun Pagi Tepat Waktu</h6>
                                    <small class="text-muted">Bangun pagi, Subuh / Doa Pagi tepat waktu.</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input habit-switch" type="checkbox" name="kebiasaan_1" id="k_1" value="1">
                            </div>
                        </div>
                    </div>

                    <!-- Kebiasaan 2 -->
                    <div class="col-12 col-md-6">
                        <div class="habit-card d-flex align-items-center justify-content-between" onclick="toggleHabit(2)">
                            <div class="d-flex align-items-center">
                                <div class="habit-icon-box bg-primary bg-opacity-10 text-primary me-3">
                                    <i class="bi bi-moon-stars"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">2. Beribadah Tepat Waktu</h6>
                                    <small class="text-muted">Menjalankan ibadah 5 waktu / harian.</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input habit-switch" type="checkbox" name="kebiasaan_2" id="k_2" value="1">
                            </div>
                        </div>
                    </div>

                    <!-- Kebiasaan 3 -->
                    <div class="col-12 col-md-6">
                        <div class="habit-card d-flex align-items-center justify-content-between" onclick="toggleHabit(3)">
                            <div class="d-flex align-items-center">
                                <div class="habit-icon-box bg-success bg-opacity-10 text-success me-3">
                                    <i class="bi bi-activity"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">3. Berolahraga & Fisik</h6>
                                    <small class="text-muted">Aktivitas fisik / olahraga rutin 15-30 menit.</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input habit-switch" type="checkbox" name="kebiasaan_3" id="k_3" value="1">
                            </div>
                        </div>
                    </div>

                    <!-- Kebiasaan 4 -->
                    <div class="col-12 col-md-6">
                        <div class="habit-card d-flex align-items-center justify-content-between" onclick="toggleHabit(4)">
                            <div class="d-flex align-items-center">
                                <div class="habit-icon-box bg-warning bg-opacity-10 text-warning me-3">
                                    <i class="bi bi-cup-hot"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">4. Makan Sehat & Bergizi</h6>
                                    <small class="text-muted">Makan makanan bergizi seimbang & air cukup.</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input habit-switch" type="checkbox" name="kebiasaan_4" id="k_4" value="1">
                            </div>
                        </div>
                    </div>

                    <!-- Kebiasaan 5 -->
                    <div class="col-12 col-md-6">
                        <div class="habit-card d-flex align-items-center justify-content-between" onclick="toggleHabit(5)">
                            <div class="d-flex align-items-center">
                                <div class="habit-icon-box bg-secondary bg-opacity-10 text-dark me-3">
                                    <i class="bi bi-book"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">5. Gemar Membaca & Belajar</h6>
                                    <small class="text-muted">Membaca buku / mengulang pelajaran sekolah.</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input habit-switch" type="checkbox" name="kebiasaan_5" id="k_5" value="1">
                            </div>
                        </div>
                    </div>

                    <!-- Kebiasaan 6 -->
                    <div class="col-12 col-md-6">
                        <div class="habit-card d-flex align-items-center justify-content-between" onclick="toggleHabit(6)">
                            <div class="d-flex align-items-center">
                                <div class="habit-icon-box bg-danger bg-opacity-10 text-danger me-3">
                                    <i class="bi bi-heart"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">6. Membantu Orang Tua</h6>
                                    <small class="text-muted">Bantu pekerjaan rumah & berbuat kebaikan.</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input habit-switch" type="checkbox" name="kebiasaan_6" id="k_6" value="1">
                            </div>
                        </div>
                    </div>

                    <!-- Kebiasaan 7 -->
                    <div class="col-12 col-md-12">
                        <div class="habit-card d-flex align-items-center justify-content-between" onclick="toggleHabit(7)">
                            <div class="d-flex align-items-center">
                                <div class="habit-icon-box bg-dark bg-opacity-10 text-dark me-3">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">7. Tidur Tepat Waktu</h6>
                                    <small class="text-muted">Istirahat cukup dan tidak begadangan di malam hari.</small>
                                </div>
                            </div>
                            <div class="form-check form-switch fs-4">
                                <input class="form-check-input habit-switch" type="checkbox" name="kebiasaan_7" id="k_7" value="1">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Refleksi -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div>
                            <label class="form-label fw-bold text-dark">
                                <i class="bi bi-journal-text me-2 text-primary"></i>Catatan Refleksi / Kebaikan Hari Ini
                            </label>
                            <textarea name="catatan_refleksi" rows="3" class="form-control rounded-3" placeholder="Tuliskan cerita singkat kebaikan atau pengalaman belajarmu hari ini..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="d-flex justify-content-end gap-2 mb-5">
                    <a href="<?= base_url('jurnal_harian') ?>" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan Jurnal Harian
                    </button>
                </div>
            </form>

</div>

<script>
    function toggleHabit(index) {
        const checkbox = document.getElementById('k_' + index);
        checkbox.checked = !checkbox.checked;
        updateCardStyle(index);
    }

    document.querySelectorAll('.habit-switch').forEach((sw, idx) => {
        sw.addEventListener('click', function(e) {
            e.stopPropagation();
            updateCardStyle(idx + 1);
        });
    });

    function updateCardStyle(index) {
        const checkbox = document.getElementById('k_' + index);
        const card = checkbox.closest('.habit-card');
        if (checkbox.checked) {
            card.classList.add('active');
        } else {
            card.classList.remove('active');
        }
    }
</script>
