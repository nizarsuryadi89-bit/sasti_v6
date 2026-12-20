<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-results__option[aria-disabled="true"] {
        display: none !important;
    }
</style>

<div class="container-fluid px-3 px-md-4 py-4">
    <!-- Hero Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #064e3b 0%, #059669 60%, #10b981 100%); color: #fff;">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-white bg-opacity-15 border border-white border-opacity-25 d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 58px; height: 58px; font-size: 2rem;">
                    ⚽
                </div>
                <div>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mb-2">
                        <i class="bi bi-trophy-fill me-1"></i> KHUSUS GURU LAKI-LAKI
                    </span>
                    <h3 class="fw-bold mb-1">Mini Soccer &amp; Klasemen Guru</h3>
                    <p class="mb-0 text-white-50 small">
                        Aturan Poin: <strong class="text-white">Menang = 3 Poin</strong> &bull;
                        <strong class="text-white">Seri = 1 Poin</strong> &bull;
                        <strong class="text-white">Kalah = 0 Poin</strong>
                    </p>
                </div>
            </div>
            <?php if (!empty($is_admin)): ?>
                <button type="button" class="btn btn-light text-success rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalInputMiniSoccer">
                    <i class="bi bi-plus-circle-fill me-1"></i> Input Hasil Main
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Highlight Puncak Klasemen & Top Skor -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #f59e0b !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-warning bg-opacity-15 text-warning d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-award-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="small text-muted fw-semibold">Puncak Klasemen</div>
                        <div class="fw-bold text-dark"><?= $top_poin ? htmlspecialchars($top_poin->guru_namalengkap) : 'Belum ada data' ?></div>
                        <small class="text-success fw-bold"><?= $top_poin ? $top_poin->total_poin . ' Poin' : '-' ?></small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-bullseye fs-4"></i>
                    </div>
                    <div>
                        <div class="small text-muted fw-semibold">Top Skor (Gol Terbanyak)</div>
                        <div class="fw-bold text-dark"><?= $top_gol ? htmlspecialchars($top_gol->guru_namalengkap) : 'Belum ada data' ?></div>
                        <small class="text-primary fw-bold"><?= $top_gol ? $top_gol->total_gol . ' Gol' : '-' ?></small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #2563eb !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="small text-muted fw-semibold">Peserta Guru Laki-laki</div>
                        <div class="fs-4 fw-bold text-dark"><?= count($gurus) ?> <span class="fs-6 fw-normal text-muted">guru</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- KLASEMEN GURU -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-list-ol text-success me-2"></i>Klasemen Mini Soccer Guru</h6>
                    <span class="badge bg-light text-dark border rounded-pill">Urutan: Poin &rarr; Gol &rarr; Menang</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 text-center" width="50">Rank</th>
                                    <th>Nama Guru</th>
                                    <th class="text-center" width="55">Main</th>
                                    <th class="text-center" width="55">M</th>
                                    <th class="text-center" width="55">S</th>
                                    <th class="text-center" width="55">K</th>
                                    <th class="text-center" width="55">Gol</th>
                                    <th class="pe-3 text-center" width="70">Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $rk = 1; foreach ($klasemen as $k): ?>
                                    <tr>
                                        <td class="ps-3 text-center">
                                            <?php if ($rk <= 3 && $k->total_poin > 0): ?>
                                                <span class="badge bg-warning text-dark rounded-pill px-2 fw-bold">#<?= $rk ?></span>
                                            <?php else: ?>
                                                <span class="text-muted fw-semibold"><?= $rk ?></span>
                                            <?php endif; ?>
                                            <?php $rk++; ?>
                                        </td>
                                        <td class="fw-bold text-dark">
                                            <?php
                                            $g_foto = trim((string) ($k->guru_photo ?? ''));
                                            $foto_src = '';
                                            if ($g_foto !== '') {
                                                if (preg_match('#^https?://#i', $g_foto)) {
                                                    $foto_src = $g_foto;
                                                } elseif (file_exists(FCPATH . 'assets/foto_guru/' . $g_foto)) {
                                                    $foto_src = base_url('assets/foto_guru/' . $g_foto);
                                                } elseif (file_exists(FCPATH . 'assets/images/guru/' . $g_foto)) {
                                                    $foto_src = base_url('assets/images/guru/' . $g_foto);
                                                } else {
                                                    $foto_src = 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . rawurlencode($g_foto);
                                                }
                                            }
                                            $inisial = strtoupper(substr(trim((string) $k->guru_namalengkap), 0, 1));
                                            ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($foto_src !== ''): ?>
                                                    <img src="<?= htmlspecialchars($foto_src) ?>" alt="Foto" class="rounded-circle border flex-shrink-0" style="width: 30px; height: 30px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div class="rounded-circle bg-success bg-opacity-10 text-success fw-bold align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; font-size: 0.75rem; display: none;">
                                                        <?= $inisial ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="rounded-circle bg-success bg-opacity-10 text-success fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; font-size: 0.75rem;">
                                                        <?= $inisial ?>
                                                    </div>
                                                <?php endif; ?>
                                                <span><?= htmlspecialchars($k->guru_namalengkap) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-center"><?= (int) $k->total_main ?></td>
                                        <td class="text-center text-success fw-semibold"><?= (int) $k->total_menang ?></td>
                                        <td class="text-center text-warning fw-semibold"><?= (int) $k->total_seri ?></td>
                                        <td class="text-center text-danger fw-semibold"><?= (int) $k->total_kalah ?></td>
                                        <td class="text-center fw-bold text-primary"><?= (int) $k->total_gol ?></td>
                                        <td class="pe-3 text-center">
                                            <span class="badge bg-success rounded-pill px-3 fw-bold"><?= (int) $k->total_poin ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIWAYAT PERTANDINGAN -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Main Terbaru</h6>
                    <span class="badge bg-light text-dark border rounded-pill"><?= count($riwayat) ?> catatan</span>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($riwayat)): ?>
                        <div class="text-center py-5 text-muted small">
                            Belum ada catatan pertandingan. Klik <b>Input Hasil Main</b> untuk mulai mencatat.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th class="ps-3">Tanggal &amp; Guru</th>
                                        <th class="text-center">Main / Gol</th>
                                        <th class="text-center">Hasil</th>
                                        <?php if (!empty($is_admin)): ?>
                                            <th class="pe-3 text-end" width="45">Aksi</th>
                                        <?php endif; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($riwayat as $r):
                                        $h_cls = $r->hasil === 'menang' ? 'bg-success' : ($r->hasil === 'seri' ? 'bg-warning text-dark' : 'bg-danger');
                                    ?>
                                        <tr>
                                            <td class="ps-3">
                                                <?php
                                                $r_foto = trim((string) ($r->guru_photo ?? ''));
                                                $r_src = '';
                                                if ($r_foto !== '') {
                                                    if (preg_match('#^https?://#i', $r_foto)) {
                                                        $r_src = $r_foto;
                                                    } elseif (file_exists(FCPATH . 'assets/foto_guru/' . $r_foto)) {
                                                        $r_src = base_url('assets/foto_guru/' . $r_foto);
                                                    } elseif (file_exists(FCPATH . 'assets/images/guru/' . $r_foto)) {
                                                        $r_src = base_url('assets/images/guru/' . $r_foto);
                                                    } else {
                                                        $r_src = 'https://siaga.sman4-tsm.sch.id/assets/foto_guru/' . rawurlencode($r_foto);
                                                    }
                                                }
                                                $r_inisial = strtoupper(substr(trim((string) $r->guru_namalengkap), 0, 1));
                                                ?>
                                                <div class="d-flex align-items-center gap-2">
                                                    <?php if ($r_src !== ''): ?>
                                                        <img src="<?= htmlspecialchars($r_src) ?>" alt="Foto" class="rounded-circle border flex-shrink-0" style="width: 28px; height: 28px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px; font-size: 0.7rem; display: none;">
                                                            <?= $r_inisial ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px; font-size: 0.7rem;">
                                                            <?= $r_inisial ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="fw-bold text-dark small"><?= htmlspecialchars($r->guru_namalengkap) ?></div>
                                                        <small class="text-muted"><?= date('d/m/Y', strtotime($r->tanggal)) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center small">
                                                <span class="fw-semibold"><?= (int) $r->jumlah_main ?>x</span> &bull;
                                                <span class="text-primary fw-bold"><?= (int) $r->jumlah_gol ?> gol</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge <?= $h_cls ?> rounded-pill px-2">
                                                    <?= ucfirst($r->hasil) ?> (+<?= (int) $r->poin ?>)
                                                </span>
                                            </td>
                                            <?php if (!empty($is_admin)): ?>
                                                <td class="pe-3 text-end">
                                                    <a href="<?= base_url('minisoccer/hapus/' . $r->id) ?>" class="btn btn-sm btn-link text-danger p-0" onclick="return confirm('Hapus catatan ini?');">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL INPUT HASIL MAIN -->
<div class="modal fade" id="modalInputMiniSoccer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('minisoccer/simpan') ?>">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-trophy-fill text-success me-2"></i>Input Hasil Main Mini Soccer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Main Tanggal *</label>
                        <input type="date" name="tanggal" id="ms_tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required onchange="filterGuruByDate(this.value)">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Guru (Laki-laki) *</label>
                        <select name="guru_id" id="ms_guru_select" class="form-select" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach ($gurus as $g):
                                $is_used = in_array((int) $g->guru_id, $inputted_today ?? [], true);
                            ?>
                                <option value="<?= $g->guru_id ?>" <?= $is_used ? 'hidden disabled' : '' ?>><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted" id="ms_guru_hint">Guru yang sudah diinput pada tanggal tersebut otomatis disembunyikan.</small>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Main (x) *</label>
                            <input type="number" name="jumlah_main" class="form-control" value="1" min="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Jumlah Gol *</label>
                            <input type="number" name="jumlah_gol" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Hasil *</label>
                            <select name="hasil" class="form-select" required>
                                <option value="menang">Menang (3 Poin)</option>
                                <option value="seri">Seri (1 Poin)</option>
                                <option value="kalah">Kalah (0 Poin)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Catatan (Opsional)</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Cth: Lapangan A / Match 1">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">Simpan Hasil</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function initMiniSoccerSelect2() {
    if (window.jQuery && $.fn.select2) {
        $('#ms_guru_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modalInputMiniSoccer'),
            placeholder: '-- Cari & Pilih Guru --',
            allowClear: true,
            width: '100%'
        });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    initMiniSoccerSelect2();
});

function filterGuruByDate(tgl) {
    const sel = document.getElementById('ms_guru_select');
    if (!sel || !tgl) return;
    fetch('<?= base_url('minisoccer/get_guru_tersedia') ?>?tanggal=' + encodeURIComponent(tgl))
        .then(r => r.json())
        .then(res => {
            const used = new Set((res.used_ids || []).map(String));
            Array.from(sel.options).forEach((opt, idx) => {
                if (idx === 0) return;
                const isUsed = used.has(String(opt.value));
                opt.hidden = isUsed;
                opt.disabled = isUsed;
                if (isUsed && opt.selected) {
                    sel.value = '';
                }
            });
            if (window.jQuery && $.fn.select2) {
                $('#ms_guru_select').trigger('change.select2');
            }
        })
        .catch(() => {});
}
</script>
