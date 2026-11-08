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

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.2);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s;
    }

    .group-card {
        border-left: 5px solid var(--p-primary);
        height: 100%;
    }

    .member-item {
        padding: 0.75rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .member-item:last-child { border-bottom: none; }

    .avatar-sm {
        width: 35px;
        height: 35px;
        border-radius: 10px;
        object-fit: cover;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-light {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        backdrop-filter: blur(10px);
    }

    .badge-gender {
        font-size: 0.7rem;
        padding: 0.2rem 0.5rem;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    $header_actions = '';
    
    if (empty($kelompok)) {
        $header_actions .= '
        <button type="button" class="btn btn-outline-light rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalGenerate" style="font-size:0.8rem;">
            <i class="bi bi-magic me-1"></i> Auto-Generate
        </button>';
    } else {
        $header_actions .= '
        <a href="' . base_url('akademik/hapus_semua_kelompok/' . $info['id']) . '" class="btn btn-danger rounded-pill fw-bold shadow-sm px-3" onclick="return confirm(\'Hapus SEMUA data kelompok?\')" style="font-size:0.8rem;">
            <i class="bi bi-trash me-1"></i> Reset Semua
        </a>
        <button type="button" class="btn btn-outline-light rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalGenerate" style="font-size:0.8rem;">
            <i class="bi bi-arrow-repeat me-1"></i> Re-Generate
        </button>';
    }

    $header_actions .= '
    <button type="button" class="btn btn-success text-white rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalManual" style="font-size:0.8rem;">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kelompok
    </button>';

    $title_html = '<a href="' . base_url('akademik/detail_jadwal/' . $info['id']) . '" class="text-white text-decoration-none me-2 opacity-75 hover-opacity-100 transition" title="Kembali ke Detail Jadwal"><i class="bi bi-arrow-left-circle-fill"></i></a> Pembagian Kelompok Heterogen';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => htmlspecialchars($info['mapel']) . ' &bull; ' . htmlspecialchars($info['rombel']),
        'actions' => $header_actions
    ]);
    ?>

    <!-- Info Section for Unassigned Students -->
    <?php if (!empty($available_students)): ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 d-flex justify-content-between align-items-center">
            <div>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Ada <b><?= count($available_students) ?></b> siswa yang belum masuk kelompok.
            </div>
            <button class="btn btn-sm btn-warning fw-bold rounded-pill" data-bs-toggle="collapse" data-bs-target="#listAvailable">Lihat Daftar</button>
        </div>
        <div class="collapse mb-4" id="listAvailable">
            <div class="p-card p-3">
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($available_students as $as): ?>
                        <span class="badge bg-light text-dark border p-2">
                            <i class="bi bi-person me-1"></i> <?= htmlspecialchars($as->nama) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($kelompok as $k): ?>
            <div class="col-md-6 col-lg-4">
                <div class="p-card group-card p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="fw-bold text-dark mb-0"><?= $k->nama_kelompok ?></h5>
                                <a href="<?= base_url('akademik/hapus_satu_kelompok/' . $k->id . '/' . $info['id']) ?>" class="text-danger small" onclick="return confirm('Hapus kelompok ini?')"><i class="bi bi-x-circle"></i></a>
                            </div>
                            <small class="text-muted"><?= count($k->members) ?> Anggota • <?= $k->keterangan ?></small>
                        </div>
                        <button class="btn btn-sm btn-light rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalNilai<?= $k->id ?>">
                            <i class="bi bi-star-fill text-warning me-1"></i> <?= $k->nilai > 0 ? $k->nilai : 'Beri Nilai' ?>
                        </button>
                    </div>

                    <div class="members-list mb-3">
                        <?php foreach ($k->members as $m): ?>
                            <div class="member-item">
                                <img src="<?= base_url('assets/foto_siswa/' . ($m->foto ?: 'default.jpg')) ?>" class="avatar-sm" alt="">
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-dark small"><?= htmlspecialchars($m->nama) ?></div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge <?= strtolower($m->jenis_kelamin) == 'l' ? 'bg-primary' : 'bg-danger' ?> bg-opacity-10 text-<?= strtolower($m->jenis_kelamin) == 'l' ? 'primary' : 'danger' ?> badge-gender">
                                            <?= strtolower($m->jenis_kelamin) == 'l' ? 'Laki-laki' : 'Perempuan' ?>
                                        </span>
                                    </div>
                                </div>
                                <a href="<?= base_url('akademik/hapus_anggota_kelompok/' . $k->id . '/' . $m->nim . '/' . $info['id']) ?>" class="btn btn-sm text-danger opacity-50 hover-opacity-100" onclick="return confirm('Keluarkan siswa ini dari kelompok?')">
                                    <i class="bi bi-person-x"></i>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <button class="btn btn-sm btn-outline-primary w-100 rounded-pill border-dashed" data-bs-toggle="modal" data-bs-target="#modalAddMember<?= $k->id ?>">
                        <i class="bi bi-person-plus-fill me-1"></i> Tambah Anggota
                    </button>
                </div>
            </div>

            <!-- Modal Add Member for each group -->
            <div class="modal fade" id="modalAddMember<?= $k->id ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 shadow">
                        <form action="<?= base_url('akademik/tambah_anggota_kelompok') ?>" method="post">
                            <input type="hidden" name="jadwal_id" value="<?= $info['id'] ?>">
                            <input type="hidden" name="kelompok_id" value="<?= $k->id ?>">
                            <div class="modal-header border-0 p-4 pb-0">
                                <h5 class="fw-bold">Tambah Anggota ke <?= $k->nama_kelompok ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                                <div class="mb-0">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        Pilih Siswa
                                        <div class="form-check small">
                                            <input class="form-check-input" type="checkbox" id="checkAll<?= $k->id ?>" onclick="toggleCheckAll(this, '<?= $k->id ?>')">
                                            <label class="form-check-label text-muted" for="checkAll<?= $k->id ?>">Pilih Semua</label>
                                        </div>
                                    </label>
                                    <div class="border rounded-3 p-3 overflow-auto" style="max-height: 300px;">
                                        <?php if (empty($available_students)): ?>
                                            <div class="text-center text-muted py-3">Semua siswa sudah masuk kelompok.</div>
                                        <?php else: ?>
                                            <?php foreach ($available_students as $as): ?>
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input student-check-<?= $k->id ?>" type="checkbox" name="siswa_nim[]" value="<?= $as->nim ?>" id="siswa_<?= $k->id ?>_<?= $as->nim ?>">
                                                    <label class="form-check-label small" for="siswa_<?= $k->id ?>_<?= $as->nim ?>">
                                                        <b><?= htmlspecialchars($as->nama) ?></b> <br>
                                                        <span class="text-muted extra-small"><?= $as->nim ?> | <?= strtolower($as->jenis_kelamin) == 'l' ? 'L' : 'P' ?></span>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                    <small class="text-muted d-block mt-2">Hanya menampilkan siswa yang belum memiliki kelompok.</small>
                                </div>
                            <div class="modal-footer border-0 p-4 pt-0">
                                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary rounded-3 px-4">Tambahkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Nilai for each group -->
            <div class="modal fade" id="modalNilai<?= $k->id ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 shadow">
                        <form action="<?= base_url('akademik/simpan_nilai_kelompok') ?>" method="post">
                            <input type="hidden" name="jadwal_id" value="<?= $info['id'] ?>">
                            <input type="hidden" name="kelompok_id" value="<?= $k->id ?>">
                            <div class="modal-header border-0 p-4 pb-0">
                                <h5 class="fw-bold">Penilaian <?= $k->nama_kelompok ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Target Kolom Nilai</label>
                                    <select name="target_kolom" class="form-select rounded-3" required>
                                        <option value="tugas1">Tugas 1</option>
                                        <option value="tugas2">Tugas 2</option>
                                        <option value="tugas3">Tugas 3</option>
                                        <option value="tugas4">Tugas 4</option>
                                        <option value="uh1">UH 1</option>
                                        <option value="uh2">UH 2</option>
                                    </select>
                                    <small class="text-muted">Nilai akan didistribusikan ke seluruh anggota kelompok.</small>
                                </div>
                                <div class="mb-0">
                                    <label class="form-label fw-bold">Nilai Kelompok</label>
                                    <input type="number" name="nilai" class="form-control rounded-3" min="0" max="100" value="<?= $k->nilai ?>" required>
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-4 pt-0">
                                <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Nilai</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if (empty($kelompok)): ?>
            <div class="col-12 text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bold text-muted">Belum ada kelompok terbentuk</h4>
                <p class="text-muted">Klik tombol "Generate Kelompok" untuk membagi siswa secara otomatis.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Generate -->
<div class="modal fade" id="modalGenerate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="<?= base_url('akademik/generate_kelompok') ?>" method="post">
                <input type="hidden" name="jadwal_id" value="<?= $info['id'] ?>">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold">Generate Kelompok Heterogen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-4 small">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Sistem akan membagi siswa berdasarkan keseimbangan <b>Jenis Kelamin</b> dan merandom kemampuan akademik (<b>Nilai</b>) agar setiap kelompok heterogen.
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Jumlah Kelompok yang Diinginkan</label>
                        <input type="number" name="jumlah_kelompok" class="form-control rounded-3" min="1" max="50" required placeholder="Contoh: 5">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Generate Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Manual -->
<div class="modal fade" id="modalManual" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="<?= base_url('akademik/tambah_kelompok_manual') ?>" method="post">
                <input type="hidden" name="jadwal_id" value="<?= $info['id'] ?>">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold">Tambah Kelompok Manual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-0">
                        <label class="form-label fw-bold">Nama Kelompok</label>
                        <input type="text" name="nama_kelompok" class="form-control rounded-3" required placeholder="Contoh: Kelompok A">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleCheckAll(source, groupId) {
    const checkboxes = document.getElementsByClassName('student-check-' + groupId);
    for (let i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = source.checked;
    }
}
</script>
