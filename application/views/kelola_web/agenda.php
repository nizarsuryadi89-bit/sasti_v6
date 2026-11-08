<div class="content-wrapper p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?= base_url('home') ?>" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('kelola_web') ?>" class="text-decoration-none">Manajemen Web</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Agenda Kegiatan</li>
                </ol>
            </nav>
            <h3 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-event text-warning me-2"></i> Kelola Agenda Kegiatan Sekolah</h3>
            <p class="text-muted small mb-0">Jadwal kegiatan ujian, upacara, rapat guru, dan kegiatan kesiswaan.</p>
        </div>
        <button type="button" class="btn btn-warning fw-bold rounded-pill px-4 btn-sm text-dark" data-bs-toggle="modal" data-bs-target="#modalTambahAgenda">
            <i class="bi bi-plus-lg me-1"></i> Tambah Agenda Baru
        </button>
    </div>

    <!-- Alert -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('success') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <div><?= $this->session->flashdata('error') ?></div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 rounded-4 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-muted">
                        <th style="width: 170px;">Tanggal Pelaksanaan</th>
                        <th>Nama Kegiatan / Agenda</th>
                        <th>Waktu & Lokasi</th>
                        <th style="width: 160px;">Status</th>
                        <th class="text-end" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($agenda_list)): ?>
                        <?php foreach ($agenda_list as $ag): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-primary"><?= date('d/m/Y', strtotime($ag->tanggal_mulai)) ?></div>
                                    <?php if (!empty($ag->tanggal_selesai) && $ag->tanggal_selesai != $ag->tanggal_mulai): ?>
                                        <small class="text-muted">s/d <?= date('d/m/Y', strtotime($ag->tanggal_selesai)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($ag->judul) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($ag->keterangan) ?></small>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-clock me-1 text-warning"></i> <?= htmlspecialchars($ag->waktu ?: '-') ?></div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1 text-danger"></i> <?= htmlspecialchars($ag->lokasi ?: 'Kampus SMAN 4') ?></div>
                                </td>
                                <td>
                                    <div class="form-check form-switch d-inline-flex align-items-center gap-2 mb-0">
                                        <input class="form-check-input toggle-status-agenda shadow-none" 
                                               type="checkbox" 
                                               role="switch" 
                                               id="switch_ag_<?= $ag->id ?>" 
                                               data-id="<?= $ag->id ?>" 
                                               <?= ($ag->status == 'aktif') ? 'checked' : '' ?>
                                               style="cursor: pointer; width: 2.8em; height: 1.45em;"
                                               title="Klik untuk mengubah status aktif / nonaktif">
                                        <label class="form-check-label mb-0" for="switch_ag_<?= $ag->id ?>" id="label_ag_<?= $ag->id ?>">
                                            <span class="badge <?= ($ag->status == 'aktif') ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                                                <?= ucfirst($ag->status) ?>
                                            </span>
                                        </label>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 btn-edit-agenda" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditAgenda"
                                                data-id="<?= $ag->id ?>" 
                                                data-judul="<?= htmlspecialchars($ag->judul) ?>" 
                                                data-tgl-mulai="<?= $ag->tanggal_mulai ?>" 
                                                data-tgl-selesai="<?= $ag->tanggal_selesai ?>" 
                                                data-waktu="<?= htmlspecialchars($ag->waktu) ?>" 
                                                data-lokasi="<?= htmlspecialchars($ag->lokasi) ?>" 
                                                data-keterangan="<?= htmlspecialchars($ag->keterangan) ?>" 
                                                data-status="<?= $ag->status ?>" 
                                                title="Edit Agenda">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </button>
                                        <a href="<?= base_url('kelola_web/hapus_agenda/' . $ag->id) ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Hapus agenda ini?')" title="Hapus Agenda" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted p-4">Belum ada agenda terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Agenda -->
<div class="modal fade" id="modalTambahAgenda" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-calendar-plus me-2"></i> Tambah Agenda Baru</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_agenda') ?>" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Kegiatan</label>
                        <input type="text" name="judul" class="form-control rounded-3" placeholder="Contoh: Try Out 3 TKA Kelas XII" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tanggal Selesai (Opsional)</label>
                            <input type="date" name="tanggal_selesai" class="form-control">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Waktu Pelaksanaan</label>
                            <input type="text" name="waktu" class="form-control" placeholder="07.30 - 12.00 WIB">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Aula / Lapangan">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Keterangan / Catatan Tambahan</label>
                        <textarea name="keterangan" rows="2" class="form-control" placeholder="Deskripsi atau instruksi untuk siswa/guru..."></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="aktif">Aktif (Akan Berlangsung)</option>
                            <option value="nonaktif">Nonaktif</option>
                            <option value="selesai">Selesai (Telah Terlaksana)</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold text-dark rounded-pill px-4">Simpan Agenda</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Agenda -->
<div class="modal fade" id="modalEditAgenda" tabindex="-1" aria-labelledby="modalEditAgendaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-primary" id="modalEditAgendaLabel"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit Agenda Kegiatan</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('kelola_web/simpan_agenda') ?>" method="POST">
                <input type="hidden" name="id" id="edit_ag_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Kegiatan</label>
                        <input type="text" name="judul" id="edit_ag_judul" class="form-control rounded-3" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="edit_ag_tgl_mulai" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Tanggal Selesai (Opsional)</label>
                            <input type="date" name="tanggal_selesai" id="edit_ag_tgl_selesai" class="form-control">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Waktu Pelaksanaan</label>
                            <input type="text" name="waktu" id="edit_ag_waktu" class="form-control" placeholder="07.30 - 12.00 WIB">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Lokasi</label>
                            <input type="text" name="lokasi" id="edit_ag_lokasi" class="form-control" placeholder="Aula / Lapangan">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Keterangan / Catatan Tambahan</label>
                        <textarea name="keterangan" id="edit_ag_keterangan" rows="2" class="form-control"></textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" id="edit_ag_status" class="form-select form-select-sm">
                            <option value="aktif">Aktif (Akan Berlangsung)</option>
                            <option value="nonaktif">Nonaktif</option>
                            <option value="selesai">Selesai (Telah Terlaksana)</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top p-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm"><i class="bi bi-check-lg me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Agenda Populator
    const editBtns = document.querySelectorAll('.btn-edit-agenda');
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_ag_id').value = this.dataset.id;
            document.getElementById('edit_ag_judul').value = this.dataset.judul;
            document.getElementById('edit_ag_tgl_mulai').value = this.dataset.tglMulai;
            document.getElementById('edit_ag_tgl_selesai').value = this.dataset.tglSelesai || '';
            document.getElementById('edit_ag_waktu').value = this.dataset.waktu;
            document.getElementById('edit_ag_lokasi').value = this.dataset.lokasi;
            document.getElementById('edit_ag_keterangan').value = this.dataset.keterangan;
            document.getElementById('edit_ag_status').value = this.dataset.status;
        });
    });

    // Toggle Status Agenda via AJAX
    const statusToggles = document.querySelectorAll('.toggle-status-agenda');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const agId = this.dataset.id;
            const isChecked = this.checked;
            const labelEl = document.getElementById('label_ag_' + agId);
            const originalChecked = !isChecked;

            this.disabled = true;

            fetch('<?= base_url("kelola_web/toggle_status_agenda/") ?>' + agId, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + encodeURIComponent(agId)
            })
            .then(res => res.json())
            .then(data => {
                this.disabled = false;
                if (data.status === 'success') {
                    if (labelEl && data.badge_html) {
                        labelEl.innerHTML = data.badge_html;
                    }
                    if (typeof Swal !== 'undefined') {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                        Toast.fire({
                            icon: 'success',
                            title: data.message || 'Status agenda diperbarui'
                        });
                    }
                } else {
                    this.checked = originalChecked;
                    alert(data.message || 'Gagal mengubah status');
                }
            })
            .catch(err => {
                this.disabled = false;
                this.checked = originalChecked;
                console.error(err);
                alert('Terjadi kendala jaringan saat memperbarui status.');
            });
        });
    });
});
</script>
