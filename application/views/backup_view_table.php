<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
    
    .table-responsive {
        max-height: 70vh;
        overflow: auto;
    }
    
    .table-preview th {
        position: sticky;
        top: 0;
        background: #f8fafc;
        z-index: 10;
        white-space: nowrap;
    }

    .table-preview td {
        max-width: 300px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <a href="<?= base_url('backup') ?>" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Backup
    </a>
    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill fw-bold ms-2">
        <i class="bi bi-table me-1"></i> Preview: <?= $table_name ?>
    </span>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Preview Tabel Database',
        'subtitle' => 'Melihat isi dari tabel <strong>' . $table_name . '</strong>. Menampilkan maksimal 100 baris terbaru.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="row">
        <div class="col-12">
            <div class="card p-card border-0 h-100 shadow-sm">
                <div class="card-body p-0">
                    <?php if (empty($records)): ?>
                        <div class="text-center p-5">
                            <i class="bi bi-inbox text-muted display-1"></i>
                            <h4 class="mt-3 text-muted">Tabel Kosong</h4>
                            <p class="text-muted">Tabel ini tidak memiliki data untuk ditampilkan.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered table-preview mb-0 text-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" width="50">#</th>
                                        <?php foreach ($columns as $col): ?>
                                            <th><?= $col ?></th>
                                        <?php endforeach; ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; foreach ($records as $row): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <?php foreach ($columns as $col): ?>
                                            <td>
                                                <?php 
                                                    $val = $row[$col];
                                                    // Truncate long strings for display purposes
                                                    if (is_string($val) && strlen($val) > 100) {
                                                        echo htmlspecialchars(substr($val, 0, 100)) . '... <span class="badge bg-secondary ms-1" title="Data dipotong karena terlalu panjang">...</span>';
                                                    } else {
                                                        echo htmlspecialchars($val ?? '');
                                                    }
                                                ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 text-muted small bg-light border-top">
                            <i class="bi bi-info-circle me-1"></i>
                            Data dipotong jika terlalu panjang untuk menjaga performa tampilan. Hanya menampilkan maksimal 100 baris pertama.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
