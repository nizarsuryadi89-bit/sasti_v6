<style>
    .emoney-topup-container {
        padding: 1.5rem 1rem;
        max-width: 1400px;
        margin: 0 auto;
    }
    .header-section {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        color: white;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }
    .header-section h1 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }
    .header-section p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
        font-size: 0.875rem;
    }
    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    .form-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 12px 12px 0 0;
        padding: 1rem 1.5rem;
    }
    .form-card .card-body {
        padding: 1.5rem;
    }
    .table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    .table-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        border-radius: 12px 12px 0 0;
        padding: 1rem 1.5rem;
    }
    .table-card .card-body {
        padding: 1.5rem;
    }
    .table thead th {
        background: #f8fafc;
        color: #1e40af;
        font-weight: 600;
        border-bottom: 2px solid #e2e8f0;
        padding: 1rem;
        font-size: 0.9rem;
    }
    .table tbody td {
        padding: 0.875rem 1rem;
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .table tbody tr:hover {
        background-color: #f8fafc;
    }
    .siswa-info {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        padding: 1.25rem;
        margin-top: 1rem;
        border: 1px solid #e2e8f0;
    }
    .saldo-display {
        font-size: 1.75rem;
        font-weight: 700;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .btn-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-submit:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .btn-search {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        color: white;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .btn-search:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.1);
    }
    .list-group-item {
        border-radius: 8px;
        margin-bottom: 0.5rem;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .list-group-item:hover {
        background-color: #f8fafc;
        border-color: #3b82f6;
        transform: translateX(4px);
    }
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #64748b;
    }
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    @media (max-width: 768px) {
        .emoney-topup-container {
            padding: 1rem 0.75rem;
        }
        .header-section {
            padding: 1.25rem;
        }
        .header-section h1 {
            font-size: 1.25rem;
        }
        .table thead th,
        .table tbody td {
            font-size: 0.85rem;
            padding: 0.75rem 0.5rem;
        }
    }
</style>

<div class="emoney-topup-container">
    <!-- Header Section -->
    <?php $this->load->view('components/header', [
    'title' => '<i class="bi bi-wallet2-fill me-2"></i> Top Up Emoney',
    'subtitle' => '<i class="bi bi-info-circle me-1"></i> Top up saldo emoney untuk siswa',
    'actions' => ''
]); ?>
        <div class="row">
            <!-- Form Top Up -->
            <div class="col-lg-5 mb-4">
                <div class="form-card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-plus-circle-fill text-success me-2"></i>Form Top Up
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="formTopup">
                            <!-- Pencarian Siswa -->
                            <div class="mb-3">
                                <label for="search_siswa" class="form-label fw-bold">Cari Siswa <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control" 
                                           id="search_siswa" 
                                           placeholder="Masukkan NIM atau Nama Siswa..."
                                           autocomplete="off">
                                    <button class="btn btn-search" type="button" id="btnSearch">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                                <div id="search_results" class="mt-2" style="display: none;"></div>
                            </div>

                            <!-- Info Siswa Terpilih -->
                            <div id="siswa_info" class="siswa-info" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <h6 class="mb-1 fw-bold" id="siswa_nama">-</h6>
                                        <small class="text-muted">
                                            NIM: <span id="siswa_nim">-</span> | 
                                            Kelas: <span id="siswa_kelas">-</span>
                                        </small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="btnClearSiswa">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">Saldo Saat Ini:</small>
                                    <div class="saldo-display" id="siswa_saldo">Rp 0</div>
                                </div>
                            </div>

                            <!-- Jumlah Top Up -->
                            <div class="mb-3">
                                <label for="jumlah" class="form-label fw-bold">Jumlah Top Up (Rp) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control" 
                                       id="jumlah" 
                                       name="jumlah" 
                                       placeholder="0" 
                                       min="1000" 
                                       step="1000" 
                                       required>
                                <div class="form-text">Minimum top up: Rp 1.000</div>
                            </div>

                            <!-- Keterangan -->
                            <div class="mb-3">
                                <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                                <textarea class="form-control" 
                                          id="keterangan" 
                                          name="keterangan" 
                                          rows="2" 
                                          placeholder="Keterangan top up (opsional)"></textarea>
                            </div>

                            <!-- Hidden Input -->
                            <input type="hidden" id="nim" name="nim">

                            <!-- Button Submit -->
                            <button type="submit" class="btn btn-submit w-100" id="btnSubmit" disabled>
                                <i class="bi bi-check-circle-fill me-2"></i>Proses Top Up
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Riwayat Top Up -->
            <div class="col-lg-7">
                <div class="table-card">
                    <div class="card-header">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Top Up
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tabel-riwayat-topup" class="table table-hover align-middle" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 60px;">No</th>
                                        <th>Tanggal & Waktu</th>
                                        <th>Siswa</th>
                                        <th class="text-end">Jumlah</th>
                                        <th class="text-end">Saldo Setelah</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($riwayat_topup)): ?>
                                        <?php $no = 1; foreach ($riwayat_topup as $row): ?>
                                            <tr>
                                                <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                                <td>
                                                    <div>
                                                        <div class="fw-semibold"><?= date('d/m/Y', strtotime($row->created_at)) ?></div>
                                                        <small class="text-muted"><?= date('H:i:s', strtotime($row->created_at)) ?></small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <div class="fw-semibold"><?= htmlspecialchars($row->nama ?? '-') ?></div>
                                                        <small class="text-muted"><?= htmlspecialchars($row->nim ?? '-') ?> | <?= htmlspecialchars($row->rombel_nama ?? '-') ?></small>
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <span class="fw-semibold" style="color: #10b981;">
                                                        +Rp <?= number_format($row->jumlah, 0, ',', '.') ?>
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <span class="fw-bold" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Rp <?= number_format($row->saldo_sesudah, 0, ',', '.') ?></span>
                                                </td>
                                                <td class="text-muted small"><?= htmlspecialchars($row->keterangan ?? '-') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="empty-state">
                                                <i class="bi bi-inbox"></i>
                                                <h5 class="mt-3 mb-2">Belum ada riwayat top up</h5>
                                                <p class="text-muted mb-0">Riwayat top up akan muncul di sini setelah melakukan top up</p>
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
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let searchTimeout;
    let selectedSiswa = null;

    // Inisialisasi DataTable
    <?php if (!empty($riwayat_topup)): ?>
    $('#tabel-riwayat-topup').DataTable({
        paging: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
        searching: true,
        info: true,
        ordering: true,
        responsive: true,
        autoWidth: false,
        order: [[1, 'desc']],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ entri",
            info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ entri",
            infoEmpty: "Menampilkan 0 hingga 0 dari 0 entri",
            infoFiltered: "(difilter dari _MAX_ total entri)",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            },
            emptyTable: "Tidak ada data yang tersedia",
            zeroRecords: "Tidak ada data yang cocok dengan pencarian"
        }
    });
    <?php endif; ?>

    // Pencarian siswa
    $('#search_siswa').on('input', function() {
        clearTimeout(searchTimeout);
        const query = $(this).val().trim();
        
        if (query.length < 2) {
            $('#search_results').hide().html('');
            return;
        }

        searchTimeout = setTimeout(function() {
            searchSiswa(query);
        }, 500);
    });

    $('#btnSearch').on('click', function() {
        const query = $('#search_siswa').val().trim();
        if (query.length >= 2) {
            searchSiswa(query);
        }
    });

    // Escape HTML untuk keamanan
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    function searchSiswa(query) {
        $.ajax({
            url: '<?= base_url('emoney/get_siswa') ?>',
            method: 'GET',
            data: { q: query },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    let html = '<div class="list-group">';
                    response.data.forEach(function(siswa) {
                        const nama = escapeHtml(siswa.nama || '');
                        const nim = escapeHtml(siswa.nim || '');
                        const kelas = escapeHtml(siswa.kelas || '');
                        const saldo = parseFloat(siswa.saldo || 0).toLocaleString('id-ID');
                        html += `
                            <a href="#" class="list-group-item list-group-item-action" data-nim="${nim}" data-nama="${nama}" data-kelas="${kelas}" data-saldo="${siswa.saldo || 0}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">${nama}</h6>
                                        <small class="text-muted">NIM: ${nim} | Kelas: ${kelas}</small>
                                    </div>
                                    <div class="text-end">
                                        <small class="fw-bold" style="color: #3b82f6;">Rp ${saldo}</small>
                                    </div>
                                </div>
                            </a>
                        `;
                    });
                    html += '</div>';
                    $('#search_results').html(html).show();
                } else {
                    $('#search_results').html('<div class="alert alert-info mb-0"><i class="bi bi-info-circle me-2"></i>Siswa tidak ditemukan</div>').show();
                }
            },
            error: function() {
                $('#search_results').html('<div class="alert alert-danger mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Error saat mencari siswa</div>').show();
            }
        });
    }

    // Pilih siswa dari hasil pencarian
    $(document).on('click', '#search_results .list-group-item', function(e) {
        e.preventDefault();
        selectedSiswa = {
            nim: $(this).data('nim'),
            nama: $(this).data('nama'),
            kelas: $(this).data('kelas'),
            saldo: $(this).data('saldo')
        };

        $('#nim').val(selectedSiswa.nim);
        $('#siswa_nim').text(selectedSiswa.nim);
        $('#siswa_nama').text(selectedSiswa.nama);
        $('#siswa_kelas').text(selectedSiswa.kelas);
        $('#siswa_saldo').text('Rp ' + parseFloat(selectedSiswa.saldo).toLocaleString('id-ID'));
        
        $('#siswa_info').show();
        $('#search_results').hide();
        $('#search_siswa').val(selectedSiswa.nama + ' (' + selectedSiswa.nim + ')');
        $('#btnSubmit').prop('disabled', false);
    });

    // Clear siswa terpilih
    $('#btnClearSiswa').on('click', function() {
        selectedSiswa = null;
        $('#nim').val('');
        $('#search_siswa').val('');
        $('#siswa_info').hide();
        $('#btnSubmit').prop('disabled', true);
        $('#formTopup')[0].reset();
    });

    // Submit form topup
    $('#formTopup').on('submit', function(e) {
        e.preventDefault();
        
        if (!selectedSiswa) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Pilih siswa terlebih dahulu',
                confirmButtonText: 'OK'
            });
            return;
        }

        const jumlah = parseFloat($('#jumlah').val());
        if (isNaN(jumlah) || jumlah < 1000) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Jumlah minimum top up adalah Rp 1.000',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Top Up',
            html: `
                <div class="text-start">
                    <p><strong>Siswa:</strong> ${escapeHtml(selectedSiswa.nama)}</p>
                    <p><strong>NIM:</strong> ${escapeHtml(selectedSiswa.nim)}</p>
                    <p><strong>Jumlah:</strong> Rp ${jumlah.toLocaleString('id-ID')}</p>
                    <p><strong>Saldo Saat Ini:</strong> Rp ${parseFloat(selectedSiswa.saldo).toLocaleString('id-ID')}</p>
                    <p><strong>Saldo Setelah Top Up:</strong> Rp ${(parseFloat(selectedSiswa.saldo) + jumlah).toLocaleString('id-ID')}</p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Top Up',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = {
                    nim: $('#nim').val(),
                    jumlah: jumlah,
                    keterangan: $('#keterangan').val() || 'Top up saldo oleh <?= $this->session->userdata("nama") ?>'
                };

                $.ajax({
                    url: '<?= base_url('emoney/proses_topup') ?>',
                    method: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat memproses top up',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });
});
</script>

