<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('ekonseling') ?>" class="btn btn-light fw-bold text-dark border shadow-sm" style="border-radius: 12px; padding: 0.6rem 1.25rem;">
        <i class="bi bi-arrow-left me-1"></i> Dashboard BK
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Daftar Siswa Binaan BK 👨‍🏫',
        'subtitle' => 'Daftar seluruh siswa aktif yang berada di bawah bimbingan dan pengawasan Anda.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tableSiswaBinaan">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">No</th>
                            <th class="border-0">Identitas Siswa</th>
                            <th class="border-0">Kelas (Rombel)</th>
                            <th class="border-0 text-center">Gender</th>
                            <th class="border-0 text-center">Poin Reward</th>
                            <th class="border-0 text-center">Poin Pelanggaran</th>
                            <th class="border-0 text-center">Status Kerawanan</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($siswa as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php
                                    $foto_url = (!empty($row->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $row->foto))
                                        ? base_url('assets/foto_siswa/' . $row->foto)
                                        : base_url('assets/foto_siswa/default.png');
                                    ?>
                                    <img src="<?= $foto_url ?>" class="rounded-circle me-3 border border-2 border-light shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row->nama) ?></div>
                                        <small class="text-muted d-block">NISN/NIM: <?= htmlspecialchars($row->nim) ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3 py-2 fw-semibold">
                                    <?= htmlspecialchars($row->rombel_nama) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-pill fw-bold">
                                    <?= strtoupper($row->jenis_kelamin) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-3 py-2 rounded-pill fw-bold">
                                    <i class="bi bi-star-fill me-1"></i> <?= $row->total_poin_reward ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10 px-3 py-2 rounded-pill fw-bold">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $row->total_poin_pelanggaran ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($row->total_poin_pelanggaran >= 25): ?>
                                    <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold shadow-sm">
                                        Darurat Pembinaan
                                    </span>
                                <?php elseif ($row->total_poin_pelanggaran >= 15): ?>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold shadow-sm">
                                        Perlu Tindakan
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-light text-success border border-success border-opacity-10 px-3 py-2 rounded-pill fw-bold">
                                        Kondisi Aman
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="<?= base_url('ekonseling/tambah_kasus?nim=' . $row->nim) ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">
                                        <i class="bi bi-plus-lg me-1"></i> Input Kasus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#tableSiswaBinaan').DataTable({
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
        language: {
            search: "Cari Siswa:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ siswa",
            paginate: {
                previous: "<i class='bi bi-chevron-left'></i>",
                next: "<i class='bi bi-chevron-right'></i>"
            }
        }
    });
});
</script>
