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
    <div class="d-flex gap-2 align-items-center bg-white border px-3 py-2 shadow-sm" style="border-radius: 12px;">
        <label for="filterTahun" class="form-label mb-0 fw-bold text-muted small me-2">Tahun:</label>
        <select id="filterTahun" class="form-select border-0 shadow-none fw-bold text-primary p-0" style="background-color: transparent; cursor: pointer; min-width: 60px;">
            <?php for ($i = date('Y'); $i >= 2023; $i--): ?>
                <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Import dari Data Pelanggaran 📥',
        'subtitle' => 'Deteksi siswa dengan akumulasi poin tinggi untuk diproses ke e-Konseling.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="alert alert-primary bg-primary bg-opacity-10 border-0 rounded-4 d-flex align-items-center p-3 mb-4">
        <i class="bi bi-info-circle-fill fs-4 me-3 text-primary"></i>
        <p class="mb-0 small text-primary fw-medium">Siswa dengan total poin tinggi sangat disarankan untuk segera
            dibuatkan Kasus Konseling agar mendapatkan pembinaan terstruktur.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="checkAll">
                    <label class="form-check-label fw-bold small text-uppercase text-muted" for="checkAll">Pilih
                        Semua</label>
                </div>
                <button id="btnBulkImport" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm"
                    style="display: none;">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Import Terpilih (<span id="checkCount">0</span>)
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover" id="tableImport">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0" width="40"></th>
                            <th class="border-0">Peringkat</th>
                            <th class="border-0">Siswa</th>
                            <th class="border-0">Kelas</th>
                            <th class="border-0 text-center">Kejadian</th>
                            <th class="border-0 text-center">Total Poin</th>
                            <th class="border-0 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($summary as $row): ?>
                            <tr>
                                <td>
                                    <input class="form-check-input checkItem" type="checkbox" value="<?= $row->nim ?>"
                                        data-summary="Berdasarkan akumulasi <?= $row->total_kejadian ?> pelanggaran dengan total <?= $row->total_poin ?> poin.">
                                </td>
                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $row->nama ?></div>
                                    <small class="text-muted"><?= $row->nim ?></small>
                                </td>
                                <td><?= $row->rombel_nama ?></td>
                                <td class="text-center">
                                    <span
                                        class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3"><?= $row->total_kejadian ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-danger rounded-pill px-3"><?= $row->total_poin ?> Pts</span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('ekonseling/tambah_kasus?nim=' . $row->nim . '&summary=' . urlencode('Berdasarkan akumulasi ' . $row->total_kejadian . ' pelanggaran dengan total ' . $row->total_poin . ' poin.')) ?>"
                                        class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        <i class="bi bi-plus-circle"></i>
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
    $(document).ready(function () {
        const table = $('#tableImport').DataTable({
            responsive: true,
            order: [[5, 'desc']],
            columnDefs: [{ orderable: false, targets: [0, 6] }]
        });

        // Handle check all
        $('#checkAll').on('click', function () {
            $('.checkItem').prop('checked', this.checked);
            updateBulkButton();
        });

        // Handle individual check
        $(document).on('change', '.checkItem', function () {
            updateBulkButton();
        });

        function updateBulkButton() {
            const count = $('.checkItem:checked').length;
            $('#checkCount').text(count);
            if (count > 0) {
                $('#btnBulkImport').fadeIn();
            } else {
                $('#btnBulkImport').fadeOut();
            }
        }

        $('#btnBulkImport').on('click', function () {
            const selected = [];
            $('.checkItem:checked').each(function () {
                selected.push({
                    nim: $(this).val(),
                    summary: $(this).data('summary')
                });
            });

            Swal.fire({
                title: 'Konfirmasi Bulk Import',
                text: `Anda akan membuat ${selected.length} kasus konseling baru sekaligus. Lanjutkan?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Import Semua',
                confirmButtonColor: '#4f46e5'
            }).then((result) => {
                if (result.isConfirmed) {
                    bulkProcess(selected);
                }
            });
        });

        function bulkProcess(data) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Mohon tunggu sejenak',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: '<?= base_url("ekonseling/bulk_import") ?>',
                type: 'POST',
                data: { students: data },
                dataType: 'json',
                success: function (res) {
                    if (res.status == 'success') {
                        Swal.fire('Berhasil!', res.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error!', res.message, 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error!', 'Terjadi kesalahan sistem.', 'error');
                }
            });
        }

        $('#filterTahun').on('change', function () {
            window.location.href = '<?= base_url("ekonseling/import_pelanggaran?tahun=") ?>' + $(this).val();
        });
    });
</script>