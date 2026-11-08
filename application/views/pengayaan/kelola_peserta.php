<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="<?= base_url('pengayaan') ?>" class="btn btn-light rounded-pill px-3 shadow-sm mb-3">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
        <h3 class="fw-bold outfit">Kelas: <?= htmlspecialchars($kelas->nama_kelas) ?></h3>
        <p class="text-muted">Kelola peserta siswa dan jadwal pertemuan untuk kelas ini.</p>
    </div>

    <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Kolom Peserta -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-people-fill me-2"></i>Peserta Kelas</h5>
                    <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambahPeserta">
                        <i class="bi bi-plus-lg me-1"></i> Tambah
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover align-middle">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-3">Nama Siswa</th>
                                    <th>Kelas Asal</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($peserta)): ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Belum ada peserta di kelas ini.</td>
                                </tr>
                                <?php endif; ?>
                                
                                <?php foreach($peserta as $p): ?>
                                <tr>
                                    <td class="ps-3 fw-medium">
                                        <?= htmlspecialchars($p->nama_siswa ?? '') ?>
                                        <div class="small text-muted"><?= htmlspecialchars($p->nisn ?? '') ?></div>
                                    </td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary border"><?= htmlspecialchars($p->rombel_nama ?? '') ?></span></td>
                                    <td class="text-end pe-3">
                                        <a href="<?= base_url('pengayaan/hapus_peserta/'.$p->id.'/'.$kelas->id_pengayaan_kelas) ?>" class="btn btn-sm btn-outline-danger rounded-circle" onclick="return confirm('Keluarkan siswa ini dari kelas pengayaan?')" title="Keluarkan">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Jadwal -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                <div class="card-header bg-white border-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-info"><i class="bi bi-calendar-event me-2"></i>Jadwal Pertemuan</h5>
                    <button class="btn btn-sm btn-info text-white rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                        <i class="bi bi-plus-lg me-1"></i> Tambah
                    </button>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto;">
                        <?php if(empty($jadwal)): ?>
                            <div class="text-center py-4 text-muted">Belum ada jadwal yang dibuat.</div>
                        <?php endif; ?>

                        <?php foreach($jadwal as $j): ?>
                        <div class="list-group-item px-0 py-3 border-0 border-bottom d-flex align-items-center justify-content-between">
                            <div>
                                <h6 class="fw-bold mb-1 text-dark"><?= date('d F Y', strtotime($j->tanggal)) ?></h6>
                                <div class="text-muted small">
                                    <i class="bi bi-clock me-1"></i> <?= substr($j->jam_mulai, 0, 5) ?> - <?= substr($j->jam_selesai, 0, 5) ?>
                                </div>
                            </div>
                            <div>
                                <a href="<?= base_url('pengayaan/hapus_jadwal/'.$j->id_jadwal.'/'.$kelas->id_pengayaan_kelas) ?>" class="btn btn-sm btn-light text-danger rounded-circle" onclick="return confirm('Yakin menghapus jadwal ini? Data absensi di jadwal ini juga mungkin akan terpengaruh.')" title="Hapus Jadwal">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Peserta -->
<div class="modal fade" id="modalTambahPeserta" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form action="<?= base_url('pengayaan/tambah_peserta') ?>" method="post" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Tambah Peserta TKA</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="id_pengayaan_kelas" value="<?= $kelas->id_pengayaan_kelas ?>">
                <p class="text-muted small mb-3">Pilih siswa yang akan dimasukkan ke kelas ini. Anda bisa memilih lebih dari satu.</p>
                
                <!-- Search input for filtering -->
                <input type="text" id="searchSiswa" class="form-control rounded-pill mb-3" placeholder="Cari nama atau kelas asal...">

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="tableSiswa">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th style="width: 40px;">
                                    <input class="form-check-input" type="checkbox" id="checkAllSiswa">
                                </th>
                                <th>Nama Siswa</th>
                                <th>Kelas Asal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($siswa_tersedia as $s): ?>
                            <tr class="siswa-row">
                                <td>
                                    <input class="form-check-input check-siswa" type="checkbox" name="id_siswa[]" value="<?= $s->nim ?>">
                                </td>
                                <td>
                                    <div class="fw-medium siswa-nama"><?= htmlspecialchars($s->nama ?? '') ?></div>
                                    <div class="small text-muted"><?= htmlspecialchars($s->nisn ?? '') ?></div>
                                </td>
                                <td class="siswa-rombel"><?= htmlspecialchars($s->rombel_nama ?? '') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Tambahkan Terpilih</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Jadwal -->
<div class="modal fade" id="modalTambahJadwal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?= base_url('pengayaan/tambah_jadwal') ?>" method="post" class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-calendar-plus-fill me-2 text-info"></i>Tambah Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="id_pengayaan_kelas" value="<?= $kelas->id_pengayaan_kelas ?>">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Pertemuan</label>
                    <input type="date" name="tanggal" class="form-control rounded-3" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control rounded-3" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control rounded-3" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-info text-white rounded-pill px-4">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Check all functionality
    const checkAll = document.getElementById('checkAllSiswa');
    const checkboxes = document.querySelectorAll('.check-siswa');
    
    if (checkAll) {
        checkAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                // only check if visible (not filtered out)
                if (cb.closest('tr').style.display !== 'none') {
                    cb.checked = checkAll.checked;
                }
            });
        });
    }

    // Filter functionality
    const searchInput = document.getElementById('searchSiswa');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('.siswa-row');
            
            rows.forEach(row => {
                const nama = row.querySelector('.siswa-nama').textContent.toLowerCase();
                const rombel = row.querySelector('.siswa-rombel').textContent.toLowerCase();
                if (nama.includes(filter) || rombel.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                    // uncheck if hidden
                    row.querySelector('.check-siswa').checked = false;
                }
            });
        });
    }
});
</script>
