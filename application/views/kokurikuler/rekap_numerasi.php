<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.2);
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .table-premium {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f1f5f9;
        background: white;
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.025em;
        padding: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .status-badge {
        padding: 0.5em 1em;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    .status-lulus {
        background-color: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    .status-belum {
        background-color: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 1.25rem;
        transition: transform 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
    }
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    .stat-icon.primary { background: rgba(79, 70, 229, 0.1); color: var(--p-primary); }
    .stat-icon.success { background: rgba(16, 185, 129, 0.1); color: var(--p-success); }
    .stat-icon.danger { background: rgba(239, 68, 68, 0.1); color: var(--p-danger); }
    .stat-icon.warning { background: rgba(245, 158, 11, 0.1); color: var(--p-warning); }
    .stat-content h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0;
        color: var(--p-dark);
    }
    .stat-content p {
        margin: 0;
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 500;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <div class="premium-hero d-flex flex-column flex-md-row justify-content-between align-items-center gap-4 border-bottom" style="border-bottom-color: #f59e0b !important; border-bottom-width: 4px !important;">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="<?= base_url('kokurikuler/nilai') ?>" class="text-white text-decoration-none small fw-bold">
                    <i class="bi bi-chevron-left"></i> Kembali ke Daftar Kelas
                </a>
            </div>
            <h2 class="fw-bold mb-0 text-warning"><i class="bi bi-lightbulb-fill"></i> Rekap Hafalan Numerasi</h2>
            <p class="mb-0 text-white-50">Tabel monitoring kelulusan hafalan perkalian (2-9) seluruh siswa.</p>
        </div>
    </div>

    <?php
    $total_siswa = count($rekap);
    $lulus = 0;
    foreach ($rekap as $r) {
        if ($r->tuntas_count >= 8) {
            $lulus++;
        }
    }
    $belum_lulus = $total_siswa - $lulus;
    $persentase_lulus = $total_siswa > 0 ? round(($lulus / $total_siswa) * 100, 1) : 0;
    ?>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-content">
                    <p>Total Siswa</p>
                    <h3><?= $total_siswa ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-content">
                    <p>Siswa Lulus</p>
                    <h3><?= $lulus ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon danger">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <div class="stat-content">
                    <p>Belum Lulus</p>
                    <h3><?= $belum_lulus ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="stat-content">
                    <p>Tingkat Kelulusan</p>
                    <h3><?= $persentase_lulus ?>%</h3>
                </div>
            </div>
        </div>
    </div>

    <?php
    $kelas_list = [];
    foreach ($rekap as $r) {
        if (!in_array($r->kelas, $kelas_list)) {
            $kelas_list[] = $r->kelas;
        }
    }
    sort($kelas_list);
    ?>

    <!-- Table Section -->
    <div class="p-card table-premium shadow-sm p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
            <h5 class="fw-bold mb-0">Daftar Siswa</h5>
            <div class="d-flex align-items-center gap-2">
                <label for="filterKelas" class="fw-bold small mb-0 text-muted">Filter Kelas:</label>
                <select id="filterKelas" class="form-select form-select-sm border-0 bg-light fw-semibold" style="min-width: 150px;">
                    <option value="">Semua Kelas</option>
                    <?php foreach ($kelas_list as $k): ?>
                        <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="button" id="btnExportExcel" class="btn btn-sm btn-success d-flex align-items-center gap-1 shadow-sm ms-2">
                    <i class="bi bi-file-earmark-excel"></i> Export
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="rekapTable" style="width: 100%;">
                <thead>
                    <tr class="table-light">
                        <th class="text-center" style="width: 50px;">No.</th>
                        <th>Nama Siswa</th>
                        <th>NIM</th>
                        <th>Kelas</th>
                        <th class="text-center">Progres Hafalan</th>
                        <th class="text-center">Status Kelulusan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    foreach ($rekap as $r): 
                        $is_lulus = $r->tuntas_count >= 8;
                    ?>
                    <tr>
                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                        <td><span class="fw-semibold text-dark"><?= htmlspecialchars($r->nama) ?></span></td>
                        <td class="text-muted small"><?= htmlspecialchars($r->nim) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($r->kelas) ?></span></td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-2">
                                <span class="fw-bold <?= $is_lulus ? 'text-success' : 'text-danger' ?>"><?= $r->tuntas_count ?></span>
                                <span class="text-muted small">/ 8</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <?php if($is_lulus): ?>
                                <span class="status-badge status-lulus"><i class="bi bi-check-circle-fill"></i> LULUS</span>
                            <?php else: ?>
                                <span class="status-badge status-belum"><i class="bi bi-x-circle-fill"></i> BELUM</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        if ($.fn.DataTable) {
            var table = $('#rekapTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
                },
                "pageLength": 25
            });

            $('#filterKelas').on('change', function() {
                var val = $.fn.dataTable.util.escapeRegex($(this).val());
                table.column(3).search(val ? '^' + val + '$' : '', true, false).draw();
            });

            $('#btnExportExcel').on('click', function() {
                var filterValue = $('#filterKelas').val();
                var filename = 'Rekap_Numerasi' + (filterValue ? '_' + filterValue : '_Semua_Kelas') + '.xls';
                
                var data = table.rows({ search: 'applied' }).data();
                
                var html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
                html += '<head><meta charset="utf-8"></head><body>';
                html += '<table border="1">';
                html += '<thead><tr><th>No.</th><th>Nama Siswa</th><th>NIM</th><th>Kelas</th><th>Progres Hafalan</th><th>Status Kelulusan</th></tr></thead><tbody>';
                
                for (var i = 0; i < data.length; i++) {
                    var row = data[i];
                    var tempNo = (i + 1);
                    var tempNama = $('<div>' + row[1] + '</div>').text().trim();
                    var tempNim = $('<div>' + row[2] + '</div>').text().trim();
                    var tempKelas = $('<div>' + row[3] + '</div>').text().trim();
                    var tempProgres = $('<div>' + row[4] + '</div>').text().trim();
                    // Clean up extra spaces/newlines in Progres Hafalan output like "3 / 8"
                    tempProgres = tempProgres.replace(/\s+/g, ' ').trim();
                    var tempStatus = $('<div>' + row[5] + '</div>').text().trim();
                    
                    html += '<tr>';
                    html += '<td>' + tempNo + '</td>';
                    html += '<td>' + tempNama + '</td>';
                    html += '<td>' + tempNim + '</td>';
                    html += '<td>' + tempKelas + '</td>';
                    html += '<td>' + tempProgres + '</td>';
                    html += '<td>' + tempStatus + '</td>';
                    html += '</tr>';
                }
                
                html += '</tbody></table></body></html>';
                
                var blob = new Blob([html], { type: 'application/vnd.ms-excel' });
                var url = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            });
        }
    });
</script>
