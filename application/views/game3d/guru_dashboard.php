<style>
    .g3d-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #4f46e5 100%);
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }
    .g3d-hero::after {
        content: "";
        position: absolute;
        right: -60px;
        top: -60px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.35), transparent 70%);
        pointer-events: none;
    }
    .g3d-stat-card {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #fff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .g3d-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
    }
    .g3d-misi-card {
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .g3d-misi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
    }
    .g3d-tema-bar {
        height: 6px;
        width: 100%;
    }
    .g3d-code-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        letter-spacing: 0.08em;
        background: #f1f5f9;
        color: #0f172a;
        border: 1px dashed #94a3b8;
    }
</style>

<div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1280px; margin: 0 auto;">
    <!-- Hero Header -->
    <div class="g3d-hero p-4 p-md-5 text-white shadow-sm mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 mb-2 fw-semibold">
                    <i class="bi bi-badge-3d-fill me-1"></i> EduQuest 3D &bull; Simulasi Pembelajaran Multi-Mapel
                </span>
                <h2 class="fw-bold mb-2 outfit">Studio Misi Pembelajaran 3D</h2>
                <p class="text-white text-opacity-75 mb-0" style="max-width: 680px;">
                    Rancang dunia eksplorasi 3D dengan pos target pembelajaran (CP/TP) untuk mata pelajaran apa saja. Siswa menjelajah dari HP atau laptop, menyelesaikan tantangan, dan skor otomatis siap disinkronkan ke Nilai Mapel.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                <button type="button" class="btn btn-light fw-bold rounded-pill px-4 shadow-sm" onclick="openModalMisi()">
                    <i class="bi bi-plus-circle-fill text-primary me-1"></i> Buat Misi 3D
                </button>
                <a href="<?= base_url('game3d/buat_contoh') ?>" class="btn btn-outline-light fw-semibold rounded-pill px-3"
                   onclick="return confirm('Buat 1 Misi Contoh 3D lengkap dengan 4 pos target siap main?')">
                    <i class="bi bi-magic me-1"></i> Buat Contoh Siap Main
                </a>
            </div>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($this->session->flashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($this->session->flashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Statistik Ringkas -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="g3d-stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                        <i class="bi bi-globe-asia-australia fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Misi 3D</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int)$stats['total_misi'] ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="g3d-stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                        <i class="bi bi-broadcast fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Misi Aktif</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int)$stats['misi_aktif'] ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="g3d-stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Siswa Berpartisipasi</div>
                        <div class="fs-4 fw-bold text-dark"><?= (int)$stats['total_peserta'] ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="g3d-stat-card p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px;">
                        <i class="bi bi-award-fill fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Rata-rata Skor</div>
                        <div class="fs-4 fw-bold text-dark"><?= number_format((float)$stats['rata_nilai'], 1) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Misi -->
    <?php if (empty($misi_list)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary" style="width:84px;height:84px;">
                <i class="bi bi-badge-3d fs-1"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">Belum Ada Misi Pembelajaran 3D</h4>
            <p class="text-muted mx-auto mb-4" style="max-width: 520px;">
                Mulai dengan membuat Misi 3D baru untuk mata pelajaran Anda, atau klik <strong>Buat Contoh Siap Main</strong> untuk langsung mencoba dunia eksplorasi 3D dengan 4 pos target pembelajaran.
            </p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" onclick="openModalMisi()">
                    <i class="bi bi-plus-circle me-1"></i> Buat Misi Pertama
                </button>
                <a href="<?= base_url('game3d/buat_contoh') ?>" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-magic me-1"></i> Buat Misi Contoh (4 Pos)
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($misi_list as $m):
                $tema = $tema_options[$m['tema_dunia']] ?? ['label' => ucfirst($m['tema_dunia']), 'icon' => 'bi-globe', 'badge' => '#4f46e5'];
                $mode_key = !empty($m['mode_game']) ? $m['mode_game'] : 'diorama';
                $mode_info = $mode_options[$mode_key] ?? ['label' => 'Simulator Diorama 3D', 'icon' => 'bi-house-heart-fill', 'badge' => '#f59e0b'];
                $status_badge = $m['status'] === 'aktif' ? 'bg-success-subtle text-success' : ($m['status'] === 'draft' ? 'bg-secondary-subtle text-secondary' : 'bg-dark-subtle text-dark');
            ?>
            <div class="col-md-6 col-xl-4">
                <div class="card g3d-misi-card bg-white h-100 d-flex flex-column">
                    <div class="g3d-tema-bar" style="background: <?= htmlspecialchars($tema['badge']) ?>;"></div>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex gap-1 flex-wrap">
                                <span class="badge rounded-pill <?= $status_badge ?> px-2.5 py-1 text-uppercase" style="font-size: 0.68rem;">
                                    <?= htmlspecialchars($m['status']) ?>
                                </span>
                                <span class="badge rounded-pill px-2.5 py-1 text-white" style="font-size: 0.68rem; background: <?= htmlspecialchars($mode_info['badge']) ?>;">
                                    <i class="bi <?= htmlspecialchars($mode_info['icon']) ?> me-1"></i><?= $mode_key === 'diorama' ? 'Diorama 3D' : 'Eksplorasi 3D' ?>
                                </span>
                            </div>
                            <span class="badge g3d-code-pill rounded-pill px-2.5 py-1" title="Kode Misi untuk dibagikan ke siswa">
                                KODE: <?= htmlspecialchars($m['kode_misi']) ?>
                            </span>
                        </div>

                        <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($m['judul']) ?></h5>
                        <div class="small text-muted mb-2 d-flex flex-wrap gap-2">
                            <span><i class="bi <?= htmlspecialchars($tema['icon']) ?> me-1" style="color:<?= htmlspecialchars($tema['badge']) ?>"></i><?= htmlspecialchars($tema['label']) ?></span>
                            <span>&bull;</span>
                            <span><i class="bi bi-book me-1"></i><?= htmlspecialchars($m['nama_mapel'] ?: 'Multi-Mapel') ?></span>
                        </div>
                        <div class="small text-secondary mb-3">
                            <span class="badge bg-light text-dark border me-1">
                                <i class="bi bi-people me-1"></i><?= htmlspecialchars($m['rombel_nama'] ?: 'Semua Kelas') ?>
                            </span>
                            <span class="badge bg-light text-dark border me-1">
                                <i class="bi bi-flag-fill text-primary me-1"></i><?= (int)$m['jumlah_pos'] ?> Pos Target
                            </span>
                            <span class="badge bg-light text-dark border">
                                KKM <?= (int)$m['kkm'] ?>
                            </span>
                        </div>

                        <?php if (!empty($m['deskripsi'])): ?>
                            <p class="small text-muted mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <?= htmlspecialchars($m['deskripsi']) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Mini Statistik Misi -->
                        <div class="row g-2 text-center bg-light rounded-3 p-2 mb-3 mt-auto">
                            <div class="col-4">
                                <div class="fw-bold text-dark"><?= (int)$m['total_peserta'] ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;">Peserta</div>
                            </div>
                            <div class="col-4 border-start border-end">
                                <div class="fw-bold text-success"><?= (int)$m['jumlah_tuntas'] ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;">Tuntas</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-bold text-primary"><?= number_format((float)$m['rata_nilai'], 1) ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;">Rata-rata</div>
                            </div>
                        </div>

                        <!-- Aksi -->
                        <div class="d-grid gap-2">
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('game3d/kelola_pos/' . (int)$m['id']) ?>" class="btn btn-primary btn-sm rounded-pill flex-fill fw-semibold">
                                    <i class="bi bi-geo-alt-fill me-1"></i> Pos Target (<?= (int)$m['jumlah_pos'] ?>)
                                </a>
                                <a href="<?= base_url('game3d/rekap/' . (int)$m['id']) ?>" class="btn btn-success btn-sm rounded-pill flex-fill fw-semibold">
                                    <i class="bi bi-bar-chart-fill me-1"></i> Nilai &amp; Rekap
                                </a>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('game3d/main/' . (int)$m['id']) ?>" class="btn btn-outline-dark btn-sm rounded-pill flex-fill fw-semibold <?= (int)$m['jumlah_pos'] === 0 ? 'disabled' : '' ?>">
                                    <i class="bi bi-controller me-1"></i> Pratinjau 3D
                                </a>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                                        onclick='openModalMisi(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, "UTF-8") ?>)' title="Edit Pengaturan Misi">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <a href="<?= base_url('game3d/hapus_misi/' . (int)$m['id']) ?>"
                                   class="btn btn-outline-danger btn-sm rounded-pill px-3"
                                   onclick="return confirm('Hapus misi ini beserta seluruh pos target dan riwayat nilai siswanya?')" title="Hapus Misi">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Buat / Edit Misi 3D -->
<div class="modal fade" id="modalMisi3D" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="<?= base_url('game3d/simpan_misi') ?>" method="post" class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold" id="modalMisiTitle">Buat Misi Pembelajaran 3D</h5>
                    <small class="text-muted">Atur tema dunia 3D, kelas/mapel target, dan konfigurasi penilaian.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="misi_id" value="">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Misi / Petualangan Belajar <span class="text-danger">*</span></label>
                    <input type="text" name="judul" id="misi_judul" class="form-control rounded-3" required
                           placeholder="Contoh: Ekspedisi 3D Hukum Newton / Petualangan Sejarah Kemerdekaan">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi &amp; Capaian Pembelajaran (CP / TP)</label>
                    <textarea name="deskripsi" id="misi_deskripsi" rows="2" class="form-control rounded-3"
                              placeholder="Jelaskan tujuan pembelajaran yang harus diselesaikan siswa di dunia 3D..."></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Hubungkan ke Jadwal Mengajar (Opsional — untuk Sinkron Otomatis Nilai Mapel)</label>
                        <select name="jadwal_id" id="misi_jadwal_id" class="form-select rounded-3" onchange="onJadwalChange()">
                            <option value="">-- Bebas / Pilih Mapel &amp; Kelas Manual di Bawah --</option>
                            <?php foreach ($jadwal_list as $j): ?>
                                <option value="<?= (int)$j->id ?>" data-mapel="<?= (int)$j->mapel_id ?>" data-rombel="<?= (int)$j->rombel_id ?>">
                                    <?= htmlspecialchars(($j->rombel_nama ?? '-') . ' — ' . ($j->nama_mapel ?? '-') . (!empty($j->hari) ? ' (' . $j->hari . ')' : '')) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Jika dipilih, Mapel dan Kelas otomatis terisi dan nilai siswa langsung bisa disinkronkan ke <code>tbl_nilai_mapel</code>.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mata Pelajaran</label>
                        <select name="mapel_id" id="misi_mapel_id" class="form-select rounded-3">
                            <option value="">-- Umum / Lintas Mapel --</option>
                            <?php foreach ($mapel_list as $mp): ?>
                                <option value="<?= (int)$mp->id ?>"><?= htmlspecialchars($mp->nama_mapel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Target Kelas / Rombel</label>
                        <select name="rombel_id" id="misi_rombel_id" class="form-select rounded-3">
                            <option value="">-- Terbuka untuk Semua Kelas --</option>
                            <?php foreach ($rombel_list as $rb): ?>
                                <option value="<?= (int)$rb->rombel_id ?>"><?= htmlspecialchars($rb->rombel_nama) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mode Simulasi Game 3D</label>
                    <div class="row g-2">
                        <?php foreach ($mode_options as $mk => $mv): ?>
                        <div class="col-md-6">
                            <label class="border rounded-3 p-2.5 d-flex align-items-start gap-2 w-100" style="cursor:pointer;">
                                <input class="form-check-input mt-1" type="radio" name="mode_game" value="<?= htmlspecialchars($mk) ?>" id="mode_<?= htmlspecialchars($mk) ?>" <?= $mk === 'diorama' ? 'checked' : '' ?>>
                                <div>
                                    <div class="fw-semibold small text-dark">
                                        <i class="bi <?= htmlspecialchars($mv['icon']) ?> me-1" style="color:<?= htmlspecialchars($mv['badge']) ?>"></i><?= htmlspecialchars($mv['label']) ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($mv['desc']) ?></div>
                                </div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tema Latar Dunia 3D</label>
                    <div class="row g-2">
                        <?php foreach ($tema_options as $tk => $tv): ?>
                        <div class="col-6">
                            <label class="border rounded-3 p-2.5 d-flex align-items-start gap-2 w-100 cursor-pointer" style="cursor:pointer;">
                                <input class="form-check-input mt-1" type="radio" name="tema_dunia" value="<?= htmlspecialchars($tk) ?>" id="tema_<?= htmlspecialchars($tk) ?>" <?= $tk === 'kampus' ? 'checked' : '' ?>>
                                <div>
                                    <div class="fw-semibold small text-dark">
                                        <i class="bi <?= htmlspecialchars($tv['icon']) ?> me-1" style="color:<?= htmlspecialchars($tv['badge']) ?>"></i><?= htmlspecialchars($tv['label']) ?>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($tv['desc']) ?></div>
                                </div>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold">KKM / Tuntas</label>
                        <input type="number" name="kkm" id="misi_kkm" class="form-control rounded-3" value="75" min="0" max="100">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold">Durasi (Menit)</label>
                        <input type="number" name="waktu_menit" id="misi_waktu" class="form-control rounded-3" value="30" min="0" max="180" title="0 = tanpa batas waktu">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold">Maks. Percobaan</label>
                        <input type="number" name="max_percobaan" id="misi_percobaan" class="form-control rounded-3" value="3" min="1" max="20">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label fw-semibold">Status Misi</label>
                        <select name="status" id="misi_status" class="form-select rounded-3">
                            <option value="aktif">Aktif (Dibuka)</option>
                            <option value="draft">Draft (Tersembunyi)</option>
                            <option value="selesai">Selesai (Ditutup)</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Slot Target Nilai Mapel</label>
                        <select name="target_slot_nilai" id="misi_slot" class="form-select rounded-3">
                            <?php foreach ($slot_options as $sk => $sv): ?>
                                <option value="<?= htmlspecialchars($sk) ?>"><?= htmlspecialchars($sv) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 pt-md-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="urutan_ketat" id="misi_urutan_ketat" value="1">
                            <label class="form-check-label small fw-semibold" for="misi_urutan_ketat">
                                Wajib selesaikan Pos Target secara berurutan (Pos 1 &rarr; 2 &rarr; ...)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Misi 3D
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function onJadwalChange() {
    const sel = document.getElementById('misi_jadwal_id');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.value) {
        const mapel = opt.getAttribute('data-mapel');
        const rombel = opt.getAttribute('data-rombel');
        if (mapel) document.getElementById('misi_mapel_id').value = mapel;
        if (rombel) document.getElementById('misi_rombel_id').value = rombel;
    }
}

function openModalMisi(data = null) {
    document.getElementById('modalMisiTitle').textContent = data ? 'Edit Misi Pembelajaran 3D' : 'Buat Misi Pembelajaran 3D';
    document.getElementById('misi_id').value = data ? (data.id || '') : '';
    document.getElementById('misi_judul').value = data ? (data.judul || '') : '';
    document.getElementById('misi_deskripsi').value = data ? (data.deskripsi || '') : '';
    document.getElementById('misi_jadwal_id').value = data && data.jadwal_id ? data.jadwal_id : '';
    document.getElementById('misi_mapel_id').value = data && data.mapel_id ? data.mapel_id : '';
    document.getElementById('misi_rombel_id').value = data && data.rombel_id ? data.rombel_id : '';
    document.getElementById('misi_kkm').value = data ? (data.kkm || 75) : 75;
    document.getElementById('misi_waktu').value = data ? (data.waktu_menit ?? 30) : 30;
    document.getElementById('misi_percobaan').value = data ? (data.max_percobaan || 3) : 3;
    document.getElementById('misi_status').value = data ? (data.status || 'aktif') : 'aktif';
    document.getElementById('misi_slot').value = data ? (data.target_slot_nilai || 'tugas1') : 'tugas1';
    document.getElementById('misi_urutan_ketat').checked = data ? (parseInt(data.urutan_ketat || 0) === 1) : false;

    const mode = data ? (data.mode_game || 'diorama') : 'diorama';
    const modeRadio = document.getElementById('mode_' + mode);
    if (modeRadio) modeRadio.checked = true;

    const tema = data ? (data.tema_dunia || 'kampus') : 'kampus';
    const radio = document.getElementById('tema_' + tema);
    if (radio) radio.checked = true;

    const modalEl = document.getElementById('modalMisi3D');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
}
</script>
