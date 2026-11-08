<?php 
$available_roles = ['administrator', 'superadmin', 'admin', 'guru', 'operator', 'kasir', 'siswa', 'orangtua', 'walikelas', 'bk']; 
?>
<div class="content-wrapper bg-light" style="min-height: 100vh;">
    <div class="container-fluid px-4 py-4">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-2 border-primary">
            <div>
                <h4 class="fw-bold text-dark mb-0"><i class="bi bi-diagram-3-fill me-2 text-primary"></i> Pengaturan Struktur Menu</h4>
                <p class="text-muted small mb-0 mt-1">Kelola hierarki Menu Utama dan Sub Menu secara terpusat dalam satu tampilan.</p>
            </div>
            <div>
                <button class="btn btn-primary shadow-sm rounded-pill px-3 me-2" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
                    <i class="bi bi-folder-plus me-1"></i> Tambah Menu Utama
                </button>
                <button class="btn btn-info text-white shadow-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambahSubmenu">
                    <i class="bi bi-file-plus me-1"></i> Tambah Sub Menu
                </button>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Tree View Card -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="min-width: 1000px;">
                        <thead class="table-light">
                            <tr>
                                <th width="35%" class="ps-4">Struktur Navigasi (Menu & Sub)</th>
                                <th>Kategori / Label</th>
                                <th>URL</th>
                                <th>Hak Akses (Role)</th>
                                <th class="text-center" width="10%">Status</th>
                                <th class="text-center" width="12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menus as $m): ?>
                            <!-- PARENT MENU ROW -->
                            <tr class="table-active bg-light bg-opacity-50">
                                <td class="ps-4 fw-bold text-primary border-start border-4 border-primary">
                                    <i class="<?= $m->icon ?> me-2 text-primary"></i> <?= $m->title ?>
                                </td>
                                <td><span class="badge bg-secondary"><?= $m->kategori ?: '-' ?></span></td>
                                <td>
                                    <?php if($m->url == '#'): ?>
                                        <span class="badge bg-light text-dark border"># (Dropdown)</span>
                                    <?php else: ?>
                                        <code><?= $m->url ?></code>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= strlen($m->akses_role) > 50 ? substr($m->akses_role, 0, 50).'...' : $m->akses_role ?></small></td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-flex justify-content-center fs-5 m-0 p-0">
                                        <input style="margin-left:-20px;" class="form-check-input toggle-menu-status cursor-pointer" type="checkbox" data-id="<?= $m->id ?>" <?= $m->is_active ? 'checked' : '' ?>>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditMenu<?= $m->id ?>" title="Edit Menu">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm ms-1 btn-delete" data-url="<?= base_url('pengaturan/hapus_menu/'.$m->id) ?>" title="Hapus Menu Utama beserta Submenunya">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- CHILD SUBMENU ROWS -->
                            <?php 
                                $has_children = false;
                                foreach ($submenus as $s): 
                                    if($s->menu_id == $m->id): 
                                        $has_children = true;
                            ?>
                            <tr>
                                <td class="ps-5">
                                    <div class="d-flex align-items-center">
                                        <div style="width: 20px; height: 1px; background: #cbd5e1; margin-right: 10px;"></div>
                                        <span class="text-dark fw-semibold"><?= $s->title ?></span>
                                    </div>
                                </td>
                                <td class="ps-3"><span class="badge bg-light text-dark border border-secondary border-opacity-25"><?= $s->kategori_submenu ?: '-' ?></span></td>
                                <td><code><?= $s->url ?></code></td>
                                <td><small class="text-muted"><?= strlen($s->akses_role) > 50 ? substr($s->akses_role, 0, 50).'...' : $s->akses_role ?></small></td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-flex justify-content-center fs-6 m-0 p-0">
                                        <input style="margin-left:-15px;" class="form-check-input toggle-submenu-status cursor-pointer" type="checkbox" data-id="<?= $s->id ?>" <?= $s->is_active ? 'checked' : '' ?>>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-light text-primary rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditSub<?= $s->id ?>" title="Edit Submenu">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-sm btn-light text-danger rounded-circle shadow-sm ms-1 btn-delete" data-url="<?= base_url('pengaturan/hapus_submenu/'.$s->id) ?>" title="Hapus Submenu">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endif; endforeach; ?>
                            
                            <!-- Spacer for Visual Grouping -->
                            <?php if($has_children): ?>
                                <tr><td colspan="6" class="p-1 border-0"></td></tr>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ================= MODALS SECTION ================= -->

<?php foreach ($menus as $m): ?>
<!-- Modal Edit Menu -->
<div class="modal fade" id="modalEditMenu<?= $m->id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/edit_menu/'.$m->id) ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Menu Utama</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kategori Header</label>
                        <input type="text" class="form-control" name="kategori" value="<?= $m->kategori ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Title Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required value="<?= $m->title ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Icon (Bootstrap Icon) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="<?= $m->icon ?>" id="preview_icon_edit_<?= $m->id ?>"></i></span>
                            <input type="text" class="form-control icon-input" data-target="preview_icon_edit_<?= $m->id ?>" name="icon" required value="<?= $m->icon ?>" list="iconList" placeholder="Pilih atau ketik icon...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">URL (Ketik # untuk dropdown) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required value="<?= $m->url ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Akses Role <span class="text-danger">*</span></label>
                        <div>
                            <?php 
                            $current_roles = explode(',', $m->akses_role);
                            foreach($available_roles as $role): 
                            ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="role_menu_<?= $m->id ?>_<?= $role ?>" <?= in_array($role, $current_roles) ? 'checked' : '' ?>>
                                <label class="form-check-label text-capitalize" for="role_menu_<?= $m->id ?>_<?= $role ?>"><?= $role ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Urutan (Semakin kecil = di atas)</label>
                            <input type="number" class="form-control" name="urutan" value="<?= $m->urutan ?>">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch fs-5">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= $m->is_active ? 'checked' : '' ?>>
                                <label class="form-check-label fs-6 ms-2 text-muted">Menu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php foreach ($submenus as $s): ?>
<!-- Modal Edit Submenu -->
<div class="modal fade" id="modalEditSub<?= $s->id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/edit_submenu/'.$s->id) ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Sub Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Parent Menu Utama <span class="text-danger">*</span></label>
                        <select class="form-select" name="menu_id" required>
                            <?php foreach($menus as $m): if($m->url == '#'): ?>
                                <option value="<?= $m->id ?>" <?= $m->id == $s->menu_id ? 'selected' : '' ?>><?= $m->title ?></option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Label Kategori (Opsional)</label>
                        <input type="text" class="form-control" name="kategori_submenu" value="<?= $s->kategori_submenu ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Title Submenu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required value="<?= $s->title ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">URL <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required value="<?= $s->url ?>">
                        <small class="text-muted fst-italic">Ketik <b>divider</b> untuk membuat garis pemisah.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Akses Role <span class="text-danger">*</span></label>
                        <div>
                            <?php 
                            $current_roles = explode(',', $s->akses_role);
                            foreach($available_roles as $role): 
                            ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="role_sub_<?= $s->id ?>_<?= $role ?>" <?= in_array($role, $current_roles) ? 'checked' : '' ?>>
                                <label class="form-check-label text-capitalize" for="role_sub_<?= $s->id ?>_<?= $role ?>"><?= $role ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="<?= $s->urutan ?>">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch fs-5">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= $s->is_active ? 'checked' : '' ?>>
                                <label class="form-check-label fs-6 ms-2 text-muted">Submenu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Tambah Menu Utama -->
<div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/tambah_menu') ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Menu Utama Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kategori Header (Opsional)</label>
                        <input type="text" class="form-control" name="kategori" placeholder="Contoh: AKADEMIK">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Title Menu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required placeholder="Contoh: Dashboard">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Icon (Bootstrap Icon) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-circle" id="preview_icon_add"></i></span>
                            <input type="text" class="form-control icon-input" data-target="preview_icon_add" name="icon" required list="iconList" placeholder="Pilih atau ketik icon...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">URL (Ketik # untuk dropdown) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required placeholder="Contoh: home">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Akses Role <span class="text-danger">*</span></label>
                        <div>
                            <?php foreach($available_roles as $role): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="add_role_menu_<?= $role ?>">
                                <label class="form-check-label text-capitalize" for="add_role_menu_<?= $role ?>"><?= $role ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="0">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch fs-5">
                                <input class="form-check-input" type="checkbox" name="is_active" checked>
                                <label class="form-check-label fs-6 ms-2 text-muted">Menu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Sub Menu -->
<div class="modal fade" id="modalTambahSubmenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('pengaturan/tambah_submenu') ?>" method="post">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Sub Menu Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Parent Menu Utama <span class="text-danger">*</span></label>
                        <select class="form-select" name="menu_id" required>
                            <option value="">-- Pilih Parent Menu --</option>
                            <?php foreach($menus as $m): if($m->url == '#'): ?>
                                <option value="<?= $m->id ?>"><?= $m->title ?></option>
                            <?php endif; endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Label Kategori (Opsional)</label>
                        <input type="text" class="form-control" name="kategori_submenu" placeholder="Contoh: Pembelajaran">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Title Submenu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required placeholder="Contoh: Bank Soal">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">URL <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="url" required placeholder="Contoh: akademik/bank_soal">
                        <small class="text-muted fst-italic">Ketik <b>divider</b> untuk membuat garis pemisah antar submenu.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Akses Role <span class="text-danger">*</span></label>
                        <div>
                            <?php foreach($available_roles as $role): ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="akses_role[]" value="<?= $role ?>" id="add_role_sub_<?= $role ?>">
                                <label class="form-check-label text-capitalize" for="add_role_sub_<?= $role ?>"><?= $role ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">Urutan</label>
                            <input type="number" class="form-control" name="urutan" value="0">
                        </div>
                        <div class="col-md-6 mb-3 d-flex align-items-end pb-2">
                            <div class="form-check form-switch fs-5">
                                <input class="form-check-input" type="checkbox" name="is_active" checked>
                                <label class="form-check-label fs-6 ms-2 text-muted">Submenu Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white rounded-pill px-4">Simpan Submenu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Datalist Icon Bootstrap Umum -->
<datalist id="iconList">
    <option value="bi bi-house-door">🏠 Dashboard / Beranda</option>
    <option value="bi bi-grid-3x3-gap-fill text-info">🎛️ Portal App (Info)</option>
    <option value="bi bi-mortarboard">🎓 Akademik / Toga</option>
    <option value="bi bi-person-badge text-warning">🏷️ Wali Kelas (Warning)</option>
    <option value="bi bi-people">👥 Kesiswaan / Siswa</option>
    <option value="bi bi-compass">🧭 Ko-Kurikuler / Kompas</option>
    <option value="bi bi-calendar-check">📅 Presensi & Izin</option>
    <option value="bi bi-app-indicator">📱 Layanan Sekolah</option>
    <option value="bi bi-box2-heart text-info">🗳️ Pilketos (Info)</option>
    <option value="bi bi-shield-lock text-danger">🛡️ Admin System (Danger)</option>
    <option value="bi bi-gear-fill">⚙️ Pengaturan</option>
    <option value="bi bi-folder-fill">📁 Dokumen</option>
    <option value="bi bi-wallet2">💳 Keuangan / Dompet</option>
    <option value="bi bi-star-fill text-warning">⭐ Jurnal / Bintang (Warning)</option>
    <option value="bi bi-exclamation-triangle">⚠️ Pelanggaran / Peringatan</option>
    <option value="bi bi-bar-chart-line">📊 Laporan / Grafik</option>
    <option value="bi bi-chat-dots">💬 Konseling / Pesan</option>
    <option value="bi bi-journal-text">📓 Buku / Catatan</option>
    <option value="bi bi-award">🏅 Prestasi / Penghargaan</option>
    <option value="bi bi-bank">🏦 Bank / Institusi</option>
    <option value="bi bi-book">📖 Buku Pelajaran</option>
    <option value="bi bi-calculator">🧮 Kalkulator</option>
    <option value="bi bi-camera">📷 Galeri Foto</option>
    <option value="bi bi-cpu">🖥️ Sistem / Komputer</option>
    <option value="bi bi-display">💻 Layar Kiosk</option>
    <option value="bi bi-envelope">✉️ Surat Menyurat</option>
    <option value="bi bi-file-earmark-text">📄 File Laporan</option>
    <option value="bi bi-globe">🌐 Website</option>
    <option value="bi bi-info-circle">ℹ️ Info Bantuan</option>
</datalist>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Retain Scroll Position after page reload
    var scrollpos = sessionStorage.getItem('scrollpos');
    if (scrollpos) {
        window.scrollTo(0, scrollpos);
        sessionStorage.removeItem('scrollpos');
    }

    // Save scroll position on any form submit
    document.addEventListener('submit', function() {
        sessionStorage.setItem('scrollpos', window.scrollY);
    });

    // Icon Preview Updater
    const iconInputs = document.querySelectorAll('.icon-input');
    iconInputs.forEach(input => {
        input.addEventListener('input', function() {
            const targetId = this.getAttribute('data-target');
            const targetEl = document.getElementById(targetId);
            if(targetEl) {
                targetEl.className = this.value;
            }
        });
    });

    // Basic Delete Confirmation with SweetAlert2
    const deleteBtns = document.querySelectorAll('.btn-delete');
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('data-url');
            
            Swal.fire({
                title: 'Hapus Item ini?',
                text: "Data yang dihapus tidak dapat dikembalikan! Jika Anda menghapus Menu Utama, semua submenunya juga akan terhapus.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                border: 'none'
            }).then((result) => {
                if (result.isConfirmed) {
                    sessionStorage.setItem('scrollpos', window.scrollY);
                    window.location.href = url;
                }
            });
        });
    });

    // Toggle Menu Status
    const toggleMenus = document.querySelectorAll('.toggle-menu-status');
    toggleMenus.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const status = this.checked ? 1 : 0;
            
            fetch('<?= base_url('pengaturan/toggle_menu_status') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'id': id,
                    'status': status
                })
            }).then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Status Menu berhasil diubah',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        });
    });

    // Toggle Submenu Status
    const toggleSubmenus = document.querySelectorAll('.toggle-submenu-status');
    toggleSubmenus.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.getAttribute('data-id');
            const status = this.checked ? 1 : 0;
            
            fetch('<?= base_url('pengaturan/toggle_submenu_status') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'id': id,
                    'status': status
                })
            }).then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Status Submenu berhasil diubah',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        });
    });
});
</script>
