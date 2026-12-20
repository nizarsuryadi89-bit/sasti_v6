<?php
$qs_filter = isset($filter_query) ? $filter_query : ('tahun=' . urlencode((string) $tahun) . '&semester=' . urlencode((string) $semester));
?>
<div class="container mt-4 mb-5">
    <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-5">
            <h3 class="fw-bold mb-1"><i class="bi bi-list-ul text-warning me-2"></i><?= html_escape($judul) ?></h3>
            <p class="text-muted mb-0 small">Kelas <?= html_escape($rombel_nama) ?> &bull; <?= html_escape(isset($periode_label) ? $periode_label : ('Tahun ' . $tahun)) ?></p>
        </div>
        <div class="col-lg-7 text-lg-end">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="<?= base_url('surat/cetak_detail_kesiangan_kelas_pdf/' . (int) $rombel_id . '?' . $qs_filter) ?>" target="_blank" class="btn btn-danger rounded-pill px-3 fw-semibold shadow-sm">
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak PDF Kelas
                </a>
                <a href="<?= base_url('surat/cetak_detail_kesiangan_kelas_pdf/' . (int) $rombel_id . '?' . $qs_filter . '&download=1') ?>" class="btn btn-outline-danger rounded-pill px-3 fw-semibold shadow-sm">
                    <i class="bi bi-download me-1"></i> Download PDF
                </a>
                <a href="<?= base_url('surat/detail_kesiangan_kelas/' . (int) $rombel_id . '?export=excel&' . $qs_filter) ?>" class="btn btn-warning text-dark rounded-pill px-3 fw-semibold shadow-sm">
                    <i class="bi bi-file-earmark-excel-fill me-1"></i> Excel
                </a>
                <a href="<?= base_url('surat/rekap_kesiangan?' . $qs_filter) ?>" class="btn btn-dark rounded-pill px-3 fw-semibold shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="<?= base_url('surat/detail_kesiangan_kelas/' . (int) $rombel_id) ?>" class="row g-2 align-items-end">
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Tahun</label>
                    <select name="tahun" class="form-select form-select-sm">
                        <?php if (!empty($tahun_list)): ?>
                            <?php foreach ($tahun_list as $th): ?>
                                <option value="<?= $th ?>" <?= ((string) $tahun === (string) $th) ? 'selected' : '' ?>><?= $th ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <option value="semua" <?= ($tahun === 'semua') ? 'selected' : '' ?>>Semua Tahun</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Semester</label>
                    <select name="semester" class="form-select form-select-sm">
                        <option value="ganjil" <?= ($semester == 'ganjil') ? 'selected' : '' ?>>Ganjil (Jul - Des)</option>
                        <option value="genap" <?= ($semester == 'genap') ? 'selected' : '' ?>>Genap (Jan - Jun)</option>
                        <option value="semua" <?= ($semester == 'semua') ? 'selected' : '' ?>>Semua Semester</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Bulan</label>
                    <select name="bulan" class="form-select form-select-sm">
                        <option value="">Sesuai Semester</option>
                        <?php if (!empty($bulan_list)): ?>
                            <?php foreach ($bulan_list as $num => $nama_bln): ?>
                                <option value="<?= $num ?>" <?= ((string) ($bulan ?? '') === (string) $num) ? 'selected' : '' ?>><?= html_escape($nama_bln) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="<?= html_escape($start_date ?? '') ?>" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="<?= html_escape($end_date ?? '') ?>" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-1 d-grid">
                    <button type="submit" class="btn btn-warning btn-sm fw-bold">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">Informasi Kelas</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <strong>Nama Kelas:</strong> <?= html_escape($rombel_nama) ?>
                </div>
                <div class="col-md-3">
                    <strong>Wali Kelas:</strong> <?= html_escape($nama_walikelas) ?>
                </div>
                <div class="col-md-3">
                    <strong>Periode:</strong> <?= html_escape(isset($periode_label) ? $periode_label : $tahun) ?>
                </div>
                <div class="col-md-3">
                    <strong>Total Kesiangan:</strong>
                    <span class="badge bg-warning text-dark"><?= count($detail_kesiangan) ?> Kali</span>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($rekap_siswa_kelas)): ?>
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">Rekap Frekuensi per Siswa</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th class="text-start">Nama Siswa</th>
                            <th>&lt; 10 Mnt</th>
                            <th>&gt; 10 Mnt</th>
                            <th>Total</th>
                            <th>Poin</th>
                            <th>Terakhir Terlambat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no_s = 1; foreach ($rekap_siswa_kelas as $rsk): ?>
                        <tr>
                            <td class="text-center"><?= $no_s++ ?></td>
                            <td class="text-center"><?= html_escape($rsk->nim) ?></td>
                            <td class="fw-semibold"><?= html_escape($rsk->nama) ?></td>
                            <td class="text-center"><?= (int) $rsk->jml_kurang_10 ?></td>
                            <td class="text-center"><?= (int) $rsk->jml_lebih_10 ?></td>
                            <td class="text-center"><span class="badge bg-warning text-dark"><?= (int) $rsk->jumlah_kesiangan ?>x</span></td>
                            <td class="text-center"><?= (int) $rsk->total_poin ?></td>
                            <td class="text-center"><?= !empty($rsk->terakhir_terlambat) ? date('d M Y', strtotime($rsk->terakhir_terlambat)) : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title mb-0 fw-bold">Riwayat Kejadian Kesiangan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <?php $is_admin = ($this->session->userdata('level') == 'administrator'); ?>
                <table class="table table-bordered table-striped mb-0 align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Tanggal</th>
                            <th>Jenis Pelanggaran</th>
                            <th>Poin</th>
                            <th>Pencatat</th>
                            <?php if($is_admin): ?>
                            <th>Opsi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($detail_kesiangan)): ?>
                            <?php $no = 1; foreach ($detail_kesiangan as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-center"><?= html_escape($row->nim) ?></td>
                                    <td><?= html_escape($row->nama) ?></td>
                                    <td class="text-center"><?= html_escape($row->rombel_nama) ?></td>
                                    <td class="text-center"><?= date('d M Y', strtotime($row->pelanggaran_tgl)) ?></td>
                                    <td><?= html_escape(isset($row->pelanggaran_nama) ? $row->pelanggaran_nama : 'Terlambat') ?></td>
                                    <td class="text-center"><?= isset($row->pelanggaran_point) ? (int) $row->pelanggaran_point : 0 ?></td>
                                    <td><?= html_escape(isset($row->nama_pencatat) ? $row->nama_pencatat : '-') ?></td>
                                    <?php if($is_admin): ?>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="<?= isset($row->pelanggaran_siswa_id) ? (int) $row->pelanggaran_siswa_id : (int) $row->id ?>" data-nim="<?= html_escape($row->nim) ?>" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="<?= $is_admin ? '9' : '8' ?>" class="text-center text-muted py-4">Tidak ada data kesiangan untuk kelas ini.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if (!empty($detail_kesiangan)): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">Statistik Kesiangan</h5>
                </div>
                <div class="card-body">
                    <?php
                    $total_siswa_kesiangan = count(array_unique(array_column($detail_kesiangan, 'nim')));
                    $total_kesiangan = count($detail_kesiangan);
                    ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center">
                                <h4 class="text-warning"><?= $total_siswa_kesiangan ?></h4>
                                <p class="text-muted">Siswa yang Kesiangan</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center">
                                <h4 class="text-danger"><?= $total_kesiangan ?></h4>
                                <p class="text-muted">Total Kejadian Kesiangan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Statistik Kesiangan per Minggu -->
    <?php if (!empty($kesiangan_per_minggu)): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="card-title mb-0 fw-bold">Statistik Kesiangan per Minggu</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="table-info text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Minggu</th>
                                    <th>Periode</th>
                                    <th>Siswa Terlibat</th>
                                    <th>Jumlah Kesiangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($kesiangan_per_minggu as $minggu): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center">Minggu ke-<?= html_escape(substr($minggu->tahun_minggu, -2)) ?></td>
                                        <td class="text-center"><?= html_escape($minggu->minggu_mulai) ?> - <?= html_escape($minggu->minggu_selesai) ?></td>
                                        <td class="text-center"><?= isset($minggu->jumlah_siswa) ? (int) $minggu->jumlah_siswa . ' siswa' : '-' ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-warning text-dark"><?= (int) $minggu->jumlah_kesiangan ?> kali</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if($is_admin): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hapusBtns = document.querySelectorAll('.btn-hapus');
    hapusBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nim = this.getAttribute('data-nim');

            Swal.fire({
                title: 'Hapus Data Kesiangan?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= base_url('pelanggaran/hapus_pelanggaran') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: id,
                            nim: nim
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            Swal.fire(
                                'Terhapus!',
                                'Data kesiangan berhasil dihapus.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire(
                                'Gagal!',
                                data.message || 'Terjadi kesalahan saat menghapus data.',
                                'error'
                            );
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan pada server.',
                            'error'
                        );
                    });
                }
            });
        });
    });
});
</script>
<?php endif; ?>
