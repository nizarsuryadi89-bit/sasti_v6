<!-- MODAL PENGINGAT PETUGAS HARI INI & ULANG TAHUN -->
<?php 
$show_modal = false;
$has_petugas = (!empty($petugas_piket_hari_ini) || !empty($petugas_ppp_hari_ini));
$has_ultah = (!empty($guru_ultah_hari_ini) || !empty($siswa_ultah_hari_ini));

$jadwal_hari_ini = [];
if (isset($jadwal_guru) && !empty($jadwal_guru) && isset($hari_ini_nama)) {
    foreach ($jadwal_guru as $jg) {
        if (strtolower($jg->hari) == strtolower($hari_ini_nama)) {
            $jadwal_hari_ini[] = $jg;
        }
    }
    // Sort schedules by start time
    usort($jadwal_hari_ini, function($a, $b) {
        return strcmp($a->jam_mulai, $b->jam_mulai);
    });
}
$has_jadwal = !empty($jadwal_hari_ini);

if ($has_petugas || $has_ultah || $has_jadwal) {
    $show_modal = true;
}

$today_key = 'petugas_ultah_modal_shown_' . date('Ymd');
if ($show_modal && !$this->session->userdata($today_key)): 
    $this->session->set_userdata($today_key, true);
?>
    <div class="modal fade" id="modalPetugasHariIni" tabindex="-1" style="z-index: 1060;">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
                <div class="modal-header border-0 bg-primary text-white p-4">
                    <h5 class="modal-title fw-bold outfit mb-0"><i class="bi bi-bell-fill me-2"></i> Pengingat & Info Hari <?= isset($hari_ini_nama) ? $hari_ini_nama : '' ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <?php if ($has_jadwal): ?>
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; border-left: 5px solid #0ea5e9 !important;">
                        <div class="card-header bg-white border-0 pt-4 pb-2 d-flex align-items-center">
                            <h5 class="fw-bold mb-0 outfit text-info"><i class="bi bi-calendar-check-fill me-2"></i> Jadwal Mengajar Anda Hari Ini</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <?php foreach($jadwal_hari_ini as $j): ?>
                                    <div class="list-group-item px-0 border-0 d-flex flex-column flex-sm-row gap-3 align-items-start align-items-sm-center py-3 border-bottom">
                                        <div class="bg-info bg-opacity-10 text-info rounded-3 px-3 py-2 text-center" style="min-width: 130px;">
                                            <div class="fw-bold fs-6"><?= substr($j->jam_mulai, 0, 5) ?> - <?= substr($j->jam_selesai, 0, 5) ?></div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($j->nama_mapel) ?></h6>
                                            <div class="d-flex align-items-center text-muted small">
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 me-2"><i class="bi bi-door-open-fill me-1"></i> Kelas <?= htmlspecialchars($j->rombel_nama) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($has_petugas): ?>
                    <div class="row g-4 mb-4">
                        <?php if (!empty($petugas_piket_hari_ini)): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                                <div class="card-header bg-white border-0 pt-4 pb-0">
                                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-clipboard-check me-2"></i> Petugas Piket</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <?php foreach($petugas_piket_hari_ini as $p): ?>
                                            <li class="list-group-item px-0 border-0 d-flex align-items-center gap-3">
                                                <div class="bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person-fill fs-5"></i>
                                                </div>
                                                <div class="fw-bold text-dark small"><?= $p->nama_guru ?></div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($petugas_ppp_hari_ini)): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                                <div class="card-header bg-white border-0 pt-4 pb-0">
                                    <h6 class="fw-bold text-success mb-0"><i class="bi bi-book me-2"></i> Petugas PPP (Pembiasaan)</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush" style="max-height: 180px; overflow-y: auto;">
                                        <?php 
                                        $grouped_ppp = [];
                                        foreach($petugas_ppp_hari_ini as $p) {
                                            if(!isset($grouped_ppp[$p->guru_namalengkap])) {
                                                $grouped_ppp[$p->guru_namalengkap] = [];
                                            }
                                            $grouped_ppp[$p->guru_namalengkap][] = $p->rombel_nama;
                                        }
                                        foreach($grouped_ppp as $guru => $rombels): ?>
                                            <li class="list-group-item px-0 border-0 d-flex align-items-center gap-3">
                                                <div class="bg-success-soft text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person-video3 fs-5"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold text-dark small"><?= $guru ?></div>
                                                    <div class="text-muted" style="font-size: 0.75rem;">Kelas: <?= implode(', ', $rombels) ?></div>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($has_ultah): 
                        $default_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                    ?>
                    <div class="card border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-left: 5px solid #f59e0b !important;">
                        <div class="card-header bg-transparent border-0 pt-4 pb-2 d-flex align-items-center">
                            <h5 class="fw-bold mb-0 outfit" style="color: #d97706;"><i class="bi bi-gift-fill me-2"></i> Ulang Tahun Hari Ini!</h5>
                        </div>
                        <div class="card-body pt-0">
                            <div class="d-flex flex-column gap-3">
                                <?php if (!empty($guru_ultah_hari_ini)): ?>
                                    <h6 class="fw-bold text-muted mb-0 mt-2"><i class="bi bi-person-badge-fill me-1"></i> Bapak/Ibu Guru</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        <?php foreach($guru_ultah_hari_ini as $g): ?>
                                            <div class="bg-white rounded-3 p-2 shadow-sm d-flex align-items-center gap-2" style="flex: 1; min-width: 250px;">
                                                <?php
                                                $foto_url = (!empty($g->foto) && file_exists(FCPATH . 'assets/foto_guru/' . $g->foto))
                                                    ? base_url('assets/foto_guru/' . $g->foto)
                                                    : $default_avatar;
                                                ?>
                                                <img src="<?= $foto_url ?>" class="rounded-circle border border-2 border-warning" style="width: 40px; height: 40px; object-fit: cover;" onerror="this.onerror=null; this.src='<?= $default_avatar ?>'">
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold text-dark mb-0" style="font-size: 0.85rem;"><?= htmlspecialchars($g->guru_namalengkap) ?></div>
                                                    <span class="badge bg-warning bg-opacity-10 text-warning px-2 rounded-pill fw-medium" style="font-size: 0.7rem;"><i class="bi bi-balloon-fill"></i> HBD!</span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($siswa_ultah_hari_ini)): ?>
                                    <h6 class="fw-bold text-muted mb-0 mt-2"><i class="bi bi-people-fill me-1"></i> Siswa/i</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        <?php foreach($siswa_ultah_hari_ini as $s): ?>
                                            <div class="bg-white rounded-3 p-2 shadow-sm d-flex align-items-center gap-2" style="flex: 1; min-width: 250px;">
                                                <?php
                                                $foto_url = (!empty($s->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $s->foto))
                                                    ? base_url('assets/foto_siswa/' . $s->foto)
                                                    : $default_avatar;
                                                ?>
                                                <img src="<?= $foto_url ?>" class="rounded-circle border border-2 border-info" style="width: 40px; height: 40px; object-fit: cover;" onerror="this.onerror=null; this.src='<?= $default_avatar ?>'">
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold text-dark mb-0" style="font-size: 0.85rem;"><?= htmlspecialchars($s->nama) ?></div>
                                                    <div class="d-flex align-items-center gap-1">
                                                        <span class="badge bg-info bg-opacity-10 text-info px-2 rounded-pill" style="font-size: 0.7rem;"><?= htmlspecialchars($s->rombel_nama) ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0 bg-white p-3 justify-content-center">
                    <button type="button" class="btn btn-secondary rounded-pill px-5 fw-bold" data-bs-dismiss="modal">Siap, Pantau Terus!</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Tampilkan Modal Petugas Hari Ini (Bila ada)
            const modalPetugasEl = document.getElementById('modalPetugasHariIni');
            if (modalPetugasEl) {
                setTimeout(() => {
                    const modalPetugas = new bootstrap.Modal(modalPetugasEl);
                    modalPetugas.show();
                }, 800);
            }
        });
    </script>
<?php endif; ?>
