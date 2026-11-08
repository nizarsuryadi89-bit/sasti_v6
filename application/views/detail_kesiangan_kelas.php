<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="mb-4"><i class="bi bi-list-ul"></i> <?= $judul ?></h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="<?= base_url('surat/rekap_kesiangan?tahun=' . $tahun) ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <form method="GET" class="d-inline ms-2">
                <div class="input-group">
                    <select name="tahun" class="form-select" onchange="this.form.submit()">
                        <option value="2025" <?= ($tahun == '2025') ? 'selected' : '' ?>>2025</option>
                        <option value="2024" <?= ($tahun == '2024') ? 'selected' : '' ?>>2024</option>
                        <option value="2023" <?= ($tahun == '2023') ? 'selected' : '' ?>>2023</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Informasi Kelas</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Nama Kelas:</strong> <?= $rombel_nama ?>
                </div>
                <div class="col-md-3">
                    <strong>Wali Kelas:</strong> <?= $nama_walikelas ?>
                </div>
                <div class="col-md-3">
                    <strong>Tahun:</strong> <?= $tahun ?>
                </div>
                <div class="col-md-3">
                    <strong>Total Kesiangan:</strong> 
                    <span class="badge bg-warning text-dark"><?= count($detail_kesiangan) ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <?php $is_admin = ($this->session->userdata('level') == 'administrator'); ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Tanggal Kesiangan</th>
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
                            <td><?= $row->nim ?></td>
                            <td><?= $row->nama ?></td>
                            <td><?= $row->rombel_nama ?></td>
                            <td class="text-center"><?= date('d M Y', strtotime($row->pelanggaran_tgl)) ?></td>
                            <?php if($is_admin): ?>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-danger btn-hapus" data-id="<?= isset($row->pelanggaran_siswa_id) ? $row->pelanggaran_siswa_id : $row->id ?>" data-nim="<?= $row->nim ?>" title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>    
                <?php else: ?>
                <tr>
                    <td colspan="<?= $is_admin ? '6' : '5' ?>" class="text-center text-muted">Tidak ada data kesiangan untuk kelas ini.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($detail_kesiangan)): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistik Kesiangan</h5>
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
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Statistik Kesiangan per Minggu</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-info text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Minggu</th>
                                    <th>Periode</th>
                                    <th>Jumlah Kesiangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($kesiangan_per_minggu as $minggu): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center">Minggu ke-<?= substr($minggu->tahun_minggu, -2) ?></td>
                                        <td class="text-center"><?= $minggu->minggu_mulai ?> - <?= $minggu->minggu_selesai ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-warning text-dark"><?= $minggu->jumlah_kesiangan ?></span>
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
