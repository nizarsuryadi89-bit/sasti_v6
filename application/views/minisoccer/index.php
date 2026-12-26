<?php defined('BASEPATH') or exit('No direct script access allowed');
$guests = $guests ?? [];
$all_guests = $all_guests ?? [];
$inputted_today_keys = $inputted_today_keys ?? [];
$active_guest_count = count($guests);
$played_count = 0;
foreach ($klasemen as $kc) {
    if ((int) ($kc->total_main ?? 0) > 0) {
        $played_count++;
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/css/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-results__option[aria-disabled="true"] {
        display: none !important;
    }

    .ms-filter-pills {
        background: #f1f5f9;
        padding: 3px;
        border-radius: 10px;
        display: inline-flex;
        gap: 3px;
    }

    .ms-filter-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .ms-filter-btn.active {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .ms-guest-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        background: rgba(124, 58, 237, 0.12);
        color: #6d28d9;
        border: 1px solid rgba(124, 58, 237, 0.25);
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        padding: 2px 7px;
        border-radius: 999px;
        text-transform: uppercase;
        vertical-align: middle;
    }

    .ms-kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.3rem;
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
                        <i class="bi bi-trophy-fill me-1"></i> GURU LAKI-LAKI &amp; GUEST SMAN 4
                    </span>
                    <h3 class="fw-bold mb-1">Mini Soccer &amp; Klasemen</h3>
                    <p class="mb-0 text-white-50 small">
                        Aturan Poin: <strong class="text-white">Menang = 3 Poin</strong> &bull;
                        <strong class="text-white">Seri = 1 Poin</strong> &bull;
                        <strong class="text-white">Kalah = 0 Poin</strong>
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('liga') ?>" target="_blank" class="btn btn-warning text-dark rounded-pill px-3 py-2 fw-bold shadow-sm">
                    <i class="bi bi-broadcast me-1"></i> Landing Page Liga <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.78rem;"></i>
                </a>
                <?php if (!empty($is_admin)): ?>
                    <button type="button" class="btn btn-outline-light rounded-pill px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalKelolaGuest">
                        <i class="bi bi-person-plus-fill me-1"></i> Kelola Guest
                        <?php if ($active_guest_count > 0): ?>
                            <span class="badge bg-white text-success rounded-pill ms-1"><?= $active_guest_count ?></span>
                        <?php endif; ?>
                    </button>
                    <button type="button" class="btn btn-light text-success rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalInputMiniSoccer">
                        <i class="bi bi-plus-circle-fill me-1"></i> Input Hasil Main
                    </button>
                <?php endif; ?>
            </div>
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
                    <div class="ms-kpi-icon" style="background: rgba(245, 158, 11, 0.16); color: #d97706;">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="small text-muted fw-semibold">Puncak Klasemen</div>
                        <div class="fw-bold text-dark d-flex align-items-center gap-1 flex-wrap">
                            <span class="text-truncate"><?= $top_poin ? htmlspecialchars($top_poin->guru_namalengkap) : 'Belum ada data' ?></span>
                            <?php if ($top_poin && ($top_poin->player_type ?? 'guru') === 'guest'): ?>
                                <span class="ms-guest-badge">Guest</span>
                            <?php endif; ?>
                        </div>
                        <small class="text-success fw-bold"><?= $top_poin ? (int) $top_poin->total_poin . ' Poin' : '-' ?></small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="ms-kpi-icon" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="small text-muted fw-semibold">Top Skor (Gol Terbanyak)</div>
                        <div class="fw-bold text-dark d-flex align-items-center gap-1 flex-wrap">
                            <span class="text-truncate"><?= $top_gol ? htmlspecialchars($top_gol->guru_namalengkap) : 'Belum ada data' ?></span>
                            <?php if ($top_gol && ($top_gol->player_type ?? 'guru') === 'guest'): ?>
                                <span class="ms-guest-badge">Guest</span>
                            <?php endif; ?>
                        </div>
                        <small class="text-primary fw-bold"><?= $top_gol ? (int) $top_gol->total_gol . ' Gol' : '-' ?></small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="border-left: 4px solid #2563eb !important;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="ms-kpi-icon" style="background: rgba(37, 99, 235, 0.12); color: #2563eb;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="small text-muted fw-semibold">Peserta Terdaftar</div>
                        <div class="fs-5 fw-bold text-dark lh-sm">
                            <?= count($gurus) ?> <span class="fs-6 fw-normal text-muted">guru</span>
                            <span class="text-muted fw-normal mx-1">&bull;</span>
                            <span style="color: #6d28d9;"><?= $active_guest_count ?></span> <span class="fs-6 fw-normal text-muted">guest</span>
                        </div>
                        <small class="text-muted"><?= $played_count ?> pemain sudah pernah main</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- KLASEMEN GURU & GUEST -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h6 class="fw-bold mb-0"><i class="bi bi-list-ol text-success me-2"></i>Klasemen Mini Soccer</h6>
                        <span class="badge bg-light text-dark border rounded-pill">Urutan: Poin &rarr; Gol &rarr; Menang</span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="ms-filter-pills" role="tablist">
                            <button type="button" class="ms-filter-btn active" data-type-filter="all">Semua</button>
                            <button type="button" class="ms-filter-btn" data-type-filter="guru">Guru SMAN 4</button>
                            <button type="button" class="ms-filter-btn" data-type-filter="guest">Guest</button>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <div class="form-check form-switch mb-0 small">
                                <input class="form-check-input" type="checkbox" role="switch" id="msOnlyPlayedSwitch" <?= $played_count > 0 ? 'checked' : '' ?>>
                                <label class="form-check-label text-muted fw-semibold" for="msOnlyPlayedSwitch" style="font-size: 0.74rem; cursor: pointer;">
                                    Sudah main saja
                                </label>
                            </div>
                            <input type="text" id="msSearchPlayer" class="form-control form-control-sm rounded-pill px-3" style="width: 155px; font-size: 0.75rem;" placeholder="Cari nama...">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tableKlasemenMiniSoccer">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3 text-center" width="52">Rank</th>
                                    <th>Nama Pemain</th>
                                    <th class="text-center" width="52">Main</th>
                                    <th class="text-center" width="46">M</th>
                                    <th class="text-center" width="46">S</th>
                                    <th class="text-center" width="46">K</th>
                                    <th class="text-center" width="50">Gol</th>
                                    <th class="pe-3 text-center" width="68">Poin</th>
                                </tr>
                            </thead>
                            <tbody id="msKlasemenBody">
                                <?php $rk = 1; foreach ($klasemen as $k):
                                    $is_guest = (($k->player_type ?? 'guru') === 'guest');
                                    $g_foto = trim((string) ($k->guru_photo ?? ''));
                                    $foto_src = '';
                                    if (!$is_guest && $g_foto !== '') {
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
                                    $words = preg_split('/\s+/', trim((string) $k->guru_namalengkap));
                                    $inisial = strtoupper(substr($words[0] ?? 'P', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                    $ket = trim((string) ($k->keterangan ?? ''));
                                    $search_str = strtolower(trim((string) $k->guru_namalengkap . ' ' . $ket . ' ' . ($is_guest ? 'guest tamu' : 'guru')));
                                ?>
                                    <tr class="ms-klasemen-row"
                                        data-player-type="<?= $is_guest ? 'guest' : 'guru' ?>"
                                        data-main="<?= (int) $k->total_main ?>"
                                        data-poin="<?= (int) $k->total_poin ?>"
                                        data-search="<?= htmlspecialchars($search_str) ?>">
                                        <td class="ps-3 text-center ms-rank-cell">
                                            <?php if ($rk <= 3 && $k->total_poin > 0): ?>
                                                <span class="badge bg-warning text-dark rounded-pill px-2 fw-bold">#<?= $rk ?></span>
                                            <?php else: ?>
                                                <span class="text-muted fw-semibold"><?= $rk ?></span>
                                            <?php endif; ?>
                                            <?php $rk++; ?>
                                        </td>
                                        <td class="fw-bold text-dark">
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($foto_src !== ''): ?>
                                                    <img src="<?= htmlspecialchars($foto_src) ?>" alt="Foto" class="rounded-circle border flex-shrink-0" style="width: 32px; height: 32px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    <div class="rounded-circle bg-success bg-opacity-10 text-success fw-bold align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.72rem; display: none;">
                                                        <?= htmlspecialchars($inisial) ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                                         style="width: 32px; height: 32px; font-size: 0.72rem; <?= $is_guest ? 'background: rgba(124, 58, 237, 0.14); color: #6d28d9;' : 'background: rgba(16, 185, 129, 0.12); color: #059669;' ?>">
                                                        <?= htmlspecialchars($inisial) ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="overflow-hidden">
                                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                                        <span><?= htmlspecialchars($k->guru_namalengkap) ?></span>
                                                        <?php if ($is_guest): ?>
                                                            <span class="ms-guest-badge">Guest</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($is_guest && $ket !== ''): ?>
                                                        <div class="text-muted fw-normal" style="font-size: 0.7rem;"><?= htmlspecialchars($ket) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center"><?= (int) $k->total_main ?></td>
                                        <td class="text-center text-success fw-semibold"><?= (int) $k->total_menang ?></td>
                                        <td class="text-center text-warning fw-semibold"><?= (int) $k->total_seri ?></td>
                                        <td class="text-center text-danger fw-semibold"><?= (int) $k->total_kalah ?></td>
                                        <td class="text-center fw-bold text-primary"><?= (int) $k->total_gol ?></td>
                                        <td class="pe-3 text-center">
                                            <span class="badge <?= (int) $k->total_poin > 0 ? 'bg-success' : 'bg-secondary bg-opacity-50' ?> rounded-pill px-3 fw-bold"><?= (int) $k->total_poin ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div id="msEmptyFilterMsg" class="text-center py-4 text-muted small d-none">
                            Tidak ada pemain yang sesuai dengan filter saat ini.
                        </div>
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
                        <div class="table-responsive" style="max-height: 540px; overflow-y: auto;">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th class="ps-3">Tanggal &amp; Pemain</th>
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
                                        $r_is_guest = (($r->player_type ?? 'guru') === 'guest');
                                        $r_foto = trim((string) ($r->guru_photo ?? ''));
                                        $r_src = '';
                                        if (!$r_is_guest && $r_foto !== '') {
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
                                        $r_words = preg_split('/\s+/', trim((string) $r->guru_namalengkap));
                                        $r_inisial = strtoupper(substr($r_words[0] ?? 'P', 0, 1) . (isset($r_words[1]) ? substr($r_words[1], 0, 1) : ''));
                                    ?>
                                        <tr>
                                            <td class="ps-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <?php if ($r_src !== ''): ?>
                                                        <img src="<?= htmlspecialchars($r_src) ?>" alt="Foto" class="rounded-circle border flex-shrink-0" style="width: 28px; height: 28px; object-fit: cover;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold align-items-center justify-content-center flex-shrink-0" style="width: 28px; height: 28px; font-size: 0.68rem; display: none;">
                                                            <?= htmlspecialchars($r_inisial) ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="rounded-circle fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                                             style="width: 28px; height: 28px; font-size: 0.68rem; <?= $r_is_guest ? 'background: rgba(124, 58, 237, 0.14); color: #6d28d9;' : 'background: rgba(37, 99, 235, 0.12); color: #2563eb;' ?>">
                                                            <?= htmlspecialchars($r_inisial) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <div class="fw-bold text-dark small d-flex align-items-center gap-1 flex-wrap">
                                                            <span><?= htmlspecialchars($r->guru_namalengkap) ?></span>
                                                            <?php if ($r_is_guest): ?>
                                                                <span class="ms-guest-badge" style="font-size: 0.56rem; padding: 1px 5px;">Guest</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <small class="text-muted">
                                                            <?= date('d/m/Y', strtotime($r->tanggal)) ?>
                                                            <?php if (!empty($r->catatan)): ?>
                                                                &bull; <?= htmlspecialchars($r->catatan) ?>
                                                            <?php endif; ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center small text-nowrap">
                                                <span class="fw-semibold"><?= (int) $r->jumlah_main ?>x</span> &bull;
                                                <span class="text-primary fw-bold"><?= (int) $r->jumlah_gol ?> gol</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge <?= $h_cls ?> rounded-pill px-2">
                                                    <?= ucfirst($r->hasil) ?> (+<?= (int) $r->poin ?>)
                                                </span>
                                            </td>
                                            <?php if (!empty($is_admin)):
                                                $r_pkey = $r_is_guest ? ('guest:' . (int) $r->guest_id) : ('guru:' . (int) $r->guru_id);
                                            ?>
                                                <td class="pe-3 text-end text-nowrap">
                                                    <button type="button"
                                                            class="btn btn-sm btn-link text-primary p-0 me-2 btn-edit-ms-match"
                                                            data-id="<?= (int) $r->id ?>"
                                                            data-tanggal="<?= htmlspecialchars((string) $r->tanggal) ?>"
                                                            data-player-key="<?= htmlspecialchars($r_pkey) ?>"
                                                            data-main="<?= (int) $r->jumlah_main ?>"
                                                            data-gol="<?= (int) $r->jumlah_gol ?>"
                                                            data-hasil="<?= htmlspecialchars((string) $r->hasil) ?>"
                                                            data-catatan="<?= htmlspecialchars((string) ($r->catatan ?? '')) ?>"
                                                            title="Edit catatan ini">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    <a href="<?= base_url('minisoccer/hapus/' . $r->id) ?>" class="btn btn-sm btn-link text-danger p-0" onclick="return confirm('Hapus catatan ini?');" title="Hapus catatan ini">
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
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold mb-0">Nama Pemain (Guru / Guest) *</label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" style="font-size: 0.74rem; color: #6d28d9;" id="btnToggleQuickGuest">
                                <i class="bi bi-person-plus-fill me-1"></i>Tambah Guest Baru
                            </button>
                        </div>

                        <!-- Quick Add Guest Box -->
                        <div id="msQuickGuestBox" class="p-2.5 rounded-3 mb-2 d-none" style="background: #f5f3ff; border: 1px solid #ddd6fe; padding: 10px 12px;">
                            <div class="small fw-bold mb-1" style="color: #5b21b6;">Tambah Pemain Guest Cepat</div>
                            <div class="row g-2">
                                <div class="col-7">
                                    <input type="text" id="msQuickGuestNama" class="form-control form-control-sm" placeholder="Nama lengkap guest">
                                </div>
                                <div class="col-5">
                                    <input type="text" id="msQuickGuestKet" class="form-control form-control-sm" placeholder="Asal (Alumni/Rekan)">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small id="msQuickGuestStatus" class="text-muted" style="font-size: 0.7rem;"></small>
                                <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background: #7c3aed; font-size: 0.72rem;" id="btnSaveQuickGuest">
                                    Simpan &amp; Pilih
                                </button>
                            </div>
                        </div>

                        <select name="player_key" id="ms_player_select" class="form-select" required>
                            <option value="">-- Pilih Guru atau Guest --</option>
                            <optgroup label="Guru SMAN 4 (Laki-laki)" id="msOptgroupGuru">
                                <?php foreach ($gurus as $g):
                                    $pkey = 'guru:' . (int) $g->guru_id;
                                    $is_used = in_array($pkey, $inputted_today_keys, true);
                                ?>
                                    <option value="<?= $pkey ?>" <?= $is_used ? 'hidden disabled' : '' ?>><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Pemain Tamu (Guest)" id="msOptgroupGuest">
                                <?php foreach ($guests as $gst):
                                    $pkey = 'guest:' . (int) $gst->id;
                                    $is_used = in_array($pkey, $inputted_today_keys, true);
                                    $g_label = $gst->nama . (!empty($gst->keterangan) ? ' (' . $gst->keterangan . ')' : '');
                                ?>
                                    <option value="<?= $pkey ?>" <?= $is_used ? 'hidden disabled' : '' ?>>[GUEST] <?= htmlspecialchars($g_label) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                        <small class="text-muted" id="ms_guru_hint">Pemain yang sudah diinput pada tanggal tersebut otomatis disembunyikan.</small>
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

<?php if (!empty($is_admin)): ?>
<!-- MODAL EDIT HASIL MAIN -->
<div class="modal fade" id="modalEditMiniSoccer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="post" action="<?= base_url('minisoccer/update') ?>">
                <input type="hidden" name="id" id="edit_ms_id">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Hasil Main Mini Soccer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Main Tanggal *</label>
                        <input type="date" name="tanggal" id="edit_ms_tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Pemain (Guru / Guest) *</label>
                        <select name="player_key" id="edit_ms_player_select" class="form-select" required>
                            <option value="">-- Pilih Guru atau Guest --</option>
                            <optgroup label="Guru SMAN 4 (Laki-laki)">
                                <?php foreach ($gurus as $g): ?>
                                    <option value="guru:<?= (int) $g->guru_id ?>"><?= htmlspecialchars($g->guru_namalengkap) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Pemain Tamu (Guest)">
                                <?php foreach ($all_guests as $gst):
                                    $g_label = $gst->nama . (!empty($gst->keterangan) ? ' (' . $gst->keterangan . ')' : '');
                                ?>
                                    <option value="guest:<?= (int) $gst->id ?>">[GUEST] <?= htmlspecialchars($g_label) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-bold">Main (x) *</label>
                            <input type="number" name="jumlah_main" id="edit_ms_main" class="form-control" min="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Jumlah Gol *</label>
                            <input type="number" name="jumlah_gol" id="edit_ms_gol" class="form-control" min="0" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-bold">Hasil *</label>
                            <select name="hasil" id="edit_ms_hasil" class="form-select" required>
                                <option value="menang">Menang (3 Poin)</option>
                                <option value="seri">Seri (1 Poin)</option>
                                <option value="kalah">Kalah (0 Poin)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Catatan (Opsional)</label>
                        <input type="text" name="catatan" id="edit_ms_catatan" class="form-control" placeholder="Cth: Lapangan A / Match 1">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
                    <a href="#" id="edit_ms_delete_btn" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold"
                       onclick="return confirm('Yakin ingin menghapus catatan pertandingan ini?');">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL KELOLA PEMAIN TAMU (GUEST) -->
<div class="modal fade" id="modalKelolaGuest" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 100%);">
                <div>
                    <h5 class="modal-title fw-bold mb-0"><i class="bi bi-people-fill me-2"></i>Kelola Pemain Tamu (Guest)</h5>
                    <div class="small text-white-50">Pemain luar SMAN 4 yang rutin ikut main &amp; masuk klasemen Mini Soccer</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Form Tambah Guest -->
                <form method="post" action="<?= base_url('minisoccer/simpan_guest') ?>" class="p-3 rounded-4 bg-light border mb-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold mb-1">Nama Lengkap Guest *</label>
                            <input type="text" name="nama" class="form-control form-control-sm" placeholder="Contoh: Budi Santoso" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Keterangan / Asal (Opsional)</label>
                            <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Contoh: Alumni / Rekan / TU">
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-sm w-100 rounded-pill fw-bold text-white py-2" style="background: #7c3aed;">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Guest
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Daftar Guest -->
                <?php if (empty($all_guests)): ?>
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-person-plus fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada pemain guest terdaftar. Tambahkan nama pemain luar di formulir atas agar bisa diinput dan masuk klasemen.
                    </div>
                <?php else: ?>
                    <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Nama Guest</th>
                                    <th>Keterangan</th>
                                    <th class="text-center">Catatan / Poin</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($all_guests as $ag): ?>
                                    <tr>
                                        <td class="fw-bold text-dark"><?= htmlspecialchars($ag->nama) ?></td>
                                        <td class="small text-muted"><?= !empty($ag->keterangan) ? htmlspecialchars($ag->keterangan) : '-' ?></td>
                                        <td class="text-center small">
                                            <span class="fw-semibold"><?= (int) $ag->total_catatan ?>x</span> &bull;
                                            <span class="text-success fw-bold"><?= (int) $ag->total_poin ?> pt</span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ((int) $ag->is_active === 1): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary bg-opacity-15 text-secondary rounded-pill px-2">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="<?= base_url('minisoccer/toggle_guest/' . (int) $ag->id) ?>"
                                               class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-0"
                                               style="font-size: 0.72rem;"
                                               title="<?= (int) $ag->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan kembali' ?>">
                                                <?= (int) $ag->is_active === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </a>
                                            <a href="<?= base_url('minisoccer/hapus_guest/' . (int) $ag->id) ?>"
                                               class="btn btn-sm btn-link text-danger p-0 ms-2"
                                               onclick="return confirm('Hapus guest ini? (Jika sudah punya riwayat main, guest hanya akan dinonaktifkan agar klasemen tidak hilang)');"
                                               title="Hapus Guest">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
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
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function initMiniSoccerSelect2() {
    if (window.jQuery && $.fn.select2) {
        $('#ms_player_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modalInputMiniSoccer'),
            placeholder: '-- Cari & Pilih Guru atau Guest --',
            allowClear: true,
            width: '100%'
        });
        if (document.getElementById('edit_ms_player_select')) {
            $('#edit_ms_player_select').select2({
                theme: 'bootstrap-5',
                dropdownParent: $('#modalEditMiniSoccer'),
                placeholder: '-- Cari & Pilih Guru atau Guest --',
                width: '100%'
            });
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    initMiniSoccerSelect2();

    // 1. Filter Klasemen (Semua / Guru / Guest + Sudah Main Saja + Search)
    const filterBtns = document.querySelectorAll('.ms-filter-btn');
    const onlyPlayedSwitch = document.getElementById('msOnlyPlayedSwitch');
    const searchInput = document.getElementById('msSearchPlayer');
    const emptyMsg = document.getElementById('msEmptyFilterMsg');
    let currentType = 'all';

    function applyKlasemenFilter() {
        const onlyPlayed = onlyPlayedSwitch ? onlyPlayedSwitch.checked : false;
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const rows = document.querySelectorAll('tr.ms-klasemen-row');

        let rankNum = 1;
        let visibleCount = 0;

        rows.forEach(row => {
            const ptype = row.getAttribute('data-player-type') || 'guru';
            const mainCnt = parseInt(row.getAttribute('data-main') || '0', 10);
            const poinCnt = parseInt(row.getAttribute('data-poin') || '0', 10);
            const blob = row.getAttribute('data-search') || '';

            const matchType = (currentType === 'all') || (ptype === currentType);
            const matchPlayed = !onlyPlayed || mainCnt > 0;
            const matchSearch = !q || blob.includes(q);

            const show = matchType && matchPlayed && matchSearch;
            row.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
                const rankCell = row.querySelector('.ms-rank-cell');
                if (rankCell) {
                    if (rankNum <= 3 && poinCnt > 0) {
                        rankCell.innerHTML = '<span class="badge bg-warning text-dark rounded-pill px-2 fw-bold">#' + rankNum + '</span>';
                    } else {
                        rankCell.innerHTML = '<span class="text-muted fw-semibold">' + rankNum + '</span>';
                    }
                }
                rankNum++;
            }
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('d-none', visibleCount > 0);
        }
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentType = this.getAttribute('data-type-filter') || 'all';
            applyKlasemenFilter();
        });
    });

    if (onlyPlayedSwitch) onlyPlayedSwitch.addEventListener('change', applyKlasemenFilter);
    if (searchInput) searchInput.addEventListener('input', applyKlasemenFilter);
    applyKlasemenFilter();

    // 2. Edit Match Modal Handler
    const editMsModalEl = document.getElementById('modalEditMiniSoccer');
    const msDelBaseUrl = <?= json_encode(base_url('minisoccer/hapus/')) ?>;
    document.querySelectorAll('.btn-edit-ms-match').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            document.getElementById('edit_ms_id').value = id;
            document.getElementById('edit_ms_tanggal').value = this.getAttribute('data-tanggal') || '';
            document.getElementById('edit_ms_main').value = this.getAttribute('data-main') || '1';
            document.getElementById('edit_ms_gol').value = this.getAttribute('data-gol') || '0';
            document.getElementById('edit_ms_hasil').value = this.getAttribute('data-hasil') || 'menang';
            document.getElementById('edit_ms_catatan').value = this.getAttribute('data-catatan') || '';

            const sel = document.getElementById('edit_ms_player_select');
            if (sel) {
                sel.value = this.getAttribute('data-player-key') || '';
                if (window.jQuery && $.fn.select2) {
                    $('#edit_ms_player_select').trigger('change');
                }
            }
            const delBtn = document.getElementById('edit_ms_delete_btn');
            if (delBtn) delBtn.href = msDelBaseUrl + encodeURIComponent(id);

            if (editMsModalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(editMsModalEl).show();
            }
        });
    });

    // 3. Quick Add Guest inside Input Match Modal
    const btnToggleQuick = document.getElementById('btnToggleQuickGuest');
    const quickBox = document.getElementById('msQuickGuestBox');
    const quickNama = document.getElementById('msQuickGuestNama');
    const quickKet = document.getElementById('msQuickGuestKet');
    const quickStatus = document.getElementById('msQuickGuestStatus');
    const btnSaveQuick = document.getElementById('btnSaveQuickGuest');

    if (btnToggleQuick && quickBox) {
        btnToggleQuick.addEventListener('click', function () {
            quickBox.classList.toggle('d-none');
            if (!quickBox.classList.contains('d-none') && quickNama) {
                quickNama.focus();
            }
        });
    }

    if (btnSaveQuick) {
        btnSaveQuick.addEventListener('click', function () {
            const nama = (quickNama ? quickNama.value : '').trim();
            const ket = (quickKet ? quickKet.value : '').trim();
            if (nama.length < 2) {
                if (quickStatus) {
                    quickStatus.textContent = 'Nama guest minimal 2 karakter.';
                    quickStatus.className = 'text-danger fw-semibold';
                }
                return;
            }

            btnSaveQuick.disabled = true;
            btnSaveQuick.textContent = 'Menyimpan...';

            const fd = new FormData();
            fd.append('nama', nama);
            fd.append('keterangan', ket);
            fd.append('ajax', '1');

            fetch('<?= base_url('minisoccer/simpan_guest') ?>', {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                btnSaveQuick.disabled = false;
                btnSaveQuick.textContent = 'Simpan & Pilih';

                if (res.status === 'success') {
                    const optgroup = document.getElementById('msOptgroupGuest');
                    const sel = document.getElementById('ms_player_select');
                    const labelText = '[GUEST] ' + res.nama + (res.keterangan ? ' (' + res.keterangan + ')' : '');

                    if (optgroup && sel) {
                        let existingOpt = Array.from(sel.options).find(o => o.value === res.player_key);
                        if (!existingOpt) {
                            existingOpt = document.createElement('option');
                            existingOpt.value = res.player_key;
                            optgroup.appendChild(existingOpt);
                        }
                        existingOpt.textContent = labelText;
                        existingOpt.hidden = false;
                        existingOpt.disabled = false;
                        sel.value = res.player_key;

                        if (window.jQuery && $.fn.select2) {
                            $('#ms_player_select').trigger('change');
                        }
                    }

                    if (quickNama) quickNama.value = '';
                    if (quickKet) quickKet.value = '';
                    if (quickStatus) {
                        quickStatus.textContent = res.message;
                        quickStatus.className = 'text-success fw-semibold';
                    }
                    setTimeout(() => {
                        if (quickBox) quickBox.classList.add('d-none');
                        if (quickStatus) quickStatus.textContent = '';
                    }, 900);
                } else {
                    if (quickStatus) {
                        quickStatus.textContent = res.message || 'Gagal menambah guest.';
                        quickStatus.className = 'text-danger fw-semibold';
                    }
                }
            })
            .catch(() => {
                btnSaveQuick.disabled = false;
                btnSaveQuick.textContent = 'Simpan & Pilih';
                if (quickStatus) {
                    quickStatus.textContent = 'Koneksi gagal, coba lagi.';
                    quickStatus.className = 'text-danger fw-semibold';
                }
            });
        });
    }
});

function filterGuruByDate(tgl) {
    const sel = document.getElementById('ms_player_select');
    if (!sel || !tgl) return;
    fetch('<?= base_url('minisoccer/get_guru_tersedia') ?>?tanggal=' + encodeURIComponent(tgl))
        .then(r => r.json())
        .then(res => {
            const used = new Set((res.used_keys || []).map(String));
            Array.from(sel.options).forEach((opt, idx) => {
                if (idx === 0 || !opt.value) return;
                const isUsed = used.has(String(opt.value));
                opt.hidden = isUsed;
                opt.disabled = isUsed;
                if (isUsed && opt.selected) {
                    sel.value = '';
                }
            });
            if (window.jQuery && $.fn.select2) {
                $('#ms_player_select').trigger('change.select2');
            }
        })
        .catch(() => {});
}
</script>
