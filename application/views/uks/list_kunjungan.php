<div class="main-content p-4" style="background: #f8fafc; min-height: 100vh;">
    <div class="container-fluid">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="<?= site_url('uks') ?>"
                                class="text-decoration-none">Dashboard UKS</a></li>
                        <li class="breadcrumb-item active" aria-current="page">List Kunjungan</li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0" style="color: var(--p-dark);">
                    Siswa
                    <?= $status_label ?>
                </h2>
                <p class="text-secondary small mb-0">Total:
                    <?= count($kunjungan) ?> Siswa tercatat hari ini
                </p>
            </div>
            <div>
                <a href="<?= site_url('uks') ?>" class="btn btn-outline-secondary px-4 rounded-pill">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Table Card -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Waktu</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Nama / NIS</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Kelas</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Keluhan</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase">Tindakan</th>
                                <th class="px-4 py-3 border-0 text-secondary small text-uppercase text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($kunjungan)):
                                foreach ($kunjungan as $k): ?>
                                    <tr>
                                        <td class="px-4 py-3">
                                            <span class="badge bg-light text-dark fw-normal border">
                                                <?= date('H:i', strtotime($k->tgl_kunjungan)) ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="fw-bold text-dark">
                                                <?= $k->nama ?>
                                            </div>
                                            <div class="text-muted small">
                                                <?= $k->nim ?>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?= $k->rombel_nama ?>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-secondary small d-inline-block text-truncate"
                                                style="max-width: 250px;">
                                                <?= $k->keluhan ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?php
                                            $badge_class = 'bg-primary';
                                            if ($k->tindakan == 'Rujuk')
                                                $badge_class = 'bg-danger';
                                            if ($k->tindakan == 'Kembali ke Kelas')
                                                $badge_class = 'bg-success';
                                            ?>
                                            <span
                                                class="badge <?= $badge_class ?> bg-opacity-10 text-<?= str_replace('bg-', '', $badge_class) ?> px-3 py-2 rounded-pill small">
                                                <?= $k->tindakan ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="<?= site_url('uks/cetak_surat/' . $k->id_kunjungan) ?>" target="_blank"
                                                class="btn btn-sm btn-light border-0 rounded-3 p-2" title="Cetak Surat Izin">
                                                <i class="bi bi-printer text-dark"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox fs-1 mb-2 d-block opacity-25"></i>
                                            Tidak ada data siswa dengan status ini untuk hari ini.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb-item+.breadcrumb-item::before {
        content: "›";
        font-size: 1.2rem;
        line-height: 1;
        vertical-align: middle;
    }

    .table thead th {
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .table tbody tr {
        transition: background-color 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f1f5f9;
    }
</style>