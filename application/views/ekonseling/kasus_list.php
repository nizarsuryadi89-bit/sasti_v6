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
    <a href="<?= base_url('ekonseling/tambah_kasus') ?>" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
        <i class="bi bi-plus-lg me-2"></i> Input Kasus Baru
    </a>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Daftar Kasus Siswa 📝',
        'subtitle' => 'Manajemen data kasus dan riwayat penanganan konseling.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover" id="tableKasus">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">No</th>
                            <th class="border-0">Siswa</th>
                            <th class="border-0">Kelas</th>
                            <th class="border-0">Judul Kasus</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Status Terakhir</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($kasus as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold"><?= $row->nama ?></div>
                                <small class="text-muted"><?= $row->nim ?></small>
                            </td>
                            <td><?= $row->rombel_nama ?></td>
                            <td><?= $row->judul_kasus ?></td>
                            <td>
                                <?php 
                                    $badge = 'bg-success';
                                    if($row->kategori == 'Sedang') $badge = 'bg-warning';
                                    if($row->kategori == 'Berat') $badge = 'bg-danger';
                                ?>
                                <span class="badge <?= $badge ?> bg-opacity-10 text-dark"><?= $row->kategori ?></span>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2">
                                    <i class="bi bi-clock-history me-1"></i> <?= $row->status_tahap ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('ekonseling/detail/'.$row->kasus_id) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i> Timeline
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

<script>
$(document).ready(function() {
    $('#tableKasus').DataTable({
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari data kasus..."
        }
    });
});
</script>
