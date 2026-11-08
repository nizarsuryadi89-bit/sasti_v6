<style>
    :root {
        --p-primary: #6366f1;
        --p-primary-light: #818cf8;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #0f172a;
        --glass: rgba(255, 255, 255, 0.85);
        --card-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
    }

    .report-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
    }

    .premium-hero {
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        border-radius: 24px;
        padding: 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(99, 102, 241, 0.3);
    }

    .premium-hero::after {
        content: '';
        position: absolute;
        right: -5%;
        bottom: -10%;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
    }

    .p-card {
        background: white;
        border-radius: 20px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: var(--card-shadow);
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .nav-premium-tabs {
        background: white;
        padding: 0.5rem;
        border-radius: 16px;
        display: inline-flex;
        gap: 0.5rem;
        box-shadow: var(--card-shadow);
        border: 1px solid rgba(226, 232, 240, 0.8);
        margin-bottom: 2rem;
    }

    .nav-premium-tabs .nav-link {
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 700;
        color: #64748b;
        transition: 0.3s;
    }

    .nav-premium-tabs .nav-link:hover {
        background: #f1f5f9;
        color: var(--p-primary);
    }

    .nav-premium-tabs .nav-link.active {
        background: var(--p-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .table-premium thead th {
        background: #f8fafc;
        color: var(--p-dark);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 1rem 0.5rem;
        border-bottom: 2px solid #e2e8f0;
        vertical-align: middle;
        text-align: center;
    }

    .table-premium tbody td {
        padding: 0.85rem 0.5rem;
        vertical-align: middle;
        font-size: 0.85rem;
        text-align: center;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-premium-primary {
        background: var(--p-primary);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.2);
    }

    .btn-premium-primary:hover {
        background: #4f46e5;
        color: white;
        transform: translateY(-2px);
    }

    .btn-premium-success {
        background: var(--p-success);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .btn-premium-success:hover {
        background: #059669;
        color: white;
        transform: translateY(-2px);
    }

    .text-h { color: var(--p-success); font-weight: 700; }
    .text-s { color: var(--p-info); font-weight: 700; }
    .text-i { color: var(--p-warning); font-weight: 700; }
    .text-a { color: var(--p-danger); font-weight: 700; }
</style>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 0.5rem; /* matching rounded-3 */
        min-height: 38px;
        padding: 0.375rem 0.75rem;
        border: 1px solid #dee2e6;
    }
</style>

<div class="report-body">
    <!-- Hero Header -->
    <?php
    $this->load->view('components/header', [
        'title' => 'Rekap Laporan Dinas Per Mapel 📊',
        'subtitle' => 'Ekspor rekapitulasi nilai dan kehadiran siswa per mata pelajaran secara global untuk kebutuhan laporan Dinas Pendidikan.'
    ]);
    ?>

    <!-- Navigation Tabs -->
    <?php $guru_param = ($this->session->userdata('level') == 'administrator' && !empty($guru_id)) ? '&guru_id=' . $guru_id : ''; ?>
    <div class="text-center">
        <div class="nav nav-premium-tabs mx-auto" role="tablist">
            <a href="<?= base_url('akademik/laporan_dinas?tab=absensi&rombel_id=' . $rombel_id . '&jadwal_id=' . $jadwal_id . $guru_param) ?>" 
               class="nav-link <?= $tab == 'absensi' ? 'active' : '' ?>">
                <i class="bi bi-calendar-check-fill me-2"></i> Rekap Kehadiran Mapel
            </a>
            <a href="<?= base_url('akademik/laporan_dinas?tab=nilai&rombel_id=' . $rombel_id . '&jadwal_id=' . $jadwal_id . $guru_param) ?>" 
               class="nav-link <?= $tab == 'nilai' ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i> Rekap Nilai Mapel
            </a>
            <a href="<?= base_url('akademik/laporan_dinas?tab=ppp&rombel_id=' . $rombel_id . '&bulan=' . $bulan . '&tahun=' . $tahun . $guru_param) ?>" 
               class="nav-link <?= $tab == 'ppp' ? 'active' : '' ?>">
                <i class="bi bi-sun-fill me-2"></i> Rekap Absensi PPP
            </a>
        </div>
    </div>

    <!-- Filters and Data Table -->
    <div class="p-card bg-white p-4">
        <form method="get" id="filterForm" action="<?= base_url('akademik/laporan_dinas') ?>" class="row g-3 mb-4 align-items-end">
            <input type="hidden" name="tab" value="<?= $tab ?>">

            <?php if ($this->session->userdata('level') == 'administrator'): ?>
            <!-- Filter Guru -->
            <div class="col-md-3">
                <label class="form-label fw-semibold text-dark">Pilih Guru</label>
                <select name="guru_id" class="form-select rounded-3 select2-guru" onchange="document.getElementById('filterForm').submit();">
                    <option value="semua" <?= (empty($guru_id) || $guru_id == 'semua') ? 'selected' : '' ?>>-- Semua Guru --</option>
                    <?php if(!empty($guru_list)) foreach ($guru_list as $g): ?>
                        <option value="<?= $g->guru_id ?>" <?= $guru_id == $g->guru_id ? 'selected' : '' ?>>
                            <?= $g->guru_namalengkap ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <!-- Filter Rombel -->
            <div class="<?= $this->session->userdata('level') == 'administrator' ? 'col-md-3' : 'col-md-3' ?>">
                <label class="form-label fw-semibold text-dark">Pilih Kelas / Rombel</label>
                <select name="rombel_id" class="form-select rounded-3" onchange="document.getElementById('filterForm').submit();">
                    <option value="semua" <?= $rombel_id == 'semua' ? 'selected' : '' ?>>-- Semua Kelas --</option>
                    <?php foreach ($rombel_list as $r): ?>
                        <option value="<?= $r->rombel_id ?>" <?= $rombel_id == $r->rombel_id ? 'selected' : '' ?>>
                            <?= $r->rombel_nama ?> (<?= $r->tahun_ajaran ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Filter Mata Pelajaran / Jadwal -->
            <?php if ($tab != 'ppp'): ?>
                <div class="<?= $this->session->userdata('level') == 'administrator' ? 'col-md-3' : 'col-md-4' ?>">
                    <label class="form-label fw-semibold text-dark">Pilih Mata Pelajaran</label>
                    <select name="jadwal_id" class="form-select rounded-3">
                        <?php if (!empty($mapel_list)): ?>
                            <option value="semua" <?= $jadwal_id == 'semua' ? 'selected' : '' ?>>-- Semua Mapel --</option>
                            <?php foreach ($mapel_list as $m): ?>
                                <option value="<?= $m->jadwal_id ?>" <?= $jadwal_id == $m->jadwal_id ? 'selected' : '' ?>>
                                    <?= $m->nama_mapel ?> <?= isset($m->rombel_nama) ? '- ' . $m->rombel_nama : '' ?> (<?= $m->guru_namalengkap ?? 'Belum ada guru' ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">-- Tidak ada mapel di kelas ini --</option>
                        <?php endif; ?>
                    </select>
                </div>
            <?php else: ?>
                <!-- Filter Bulan -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Bulan</label>
                    <select name="bulan" class="form-select rounded-3">
                        <?php
                        $months = [
                            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
                            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
                            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                        ];
                        foreach ($months as $m_num => $m_name):
                        ?>
                            <option value="<?= $m_num ?>" <?= $bulan == $m_num ? 'selected' : '' ?>><?= $m_name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Filter Tahun -->
                <div class="col-md-2">
                    <label class="form-label fw-semibold text-dark">Tahun</label>
                    <select name="tahun" class="form-select rounded-3">
                        <?php
                        $curr_year = date('Y');
                        for ($y = $curr_year - 2; $y <= $curr_year + 1; $y++):
                        ?>
                            <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <div class="<?= $this->session->userdata('level') == 'administrator' ? 'col-md-12 mt-3 text-end' : 'col-md-5 d-flex gap-2' ?>">
                <div class="d-inline-flex gap-2">
                    <button type="submit" class="btn btn-premium btn-premium-primary text-nowrap">
                        <i class="bi bi-search"></i> Tampilkan Data
                    </button>
                    <?php if (!empty($siswa) && (!empty($jadwal_id) || $tab == 'ppp')): ?>
                        <a href="<?= current_url() . '?' . $_SERVER['QUERY_STRING'] . '&export=excel' ?>" class="btn btn-premium btn-premium-success text-nowrap">
                            <i class="bi bi-file-earmark-excel"></i> Ekspor ke Excel
                        </a>
                        <a href="<?= base_url('akademik/print_laporan_dinas') . '?' . $_SERVER['QUERY_STRING'] ?>" target="_blank" class="btn btn-premium btn-premium-primary text-nowrap" style="background: var(--p-danger); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);">
                            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <hr class="opacity-50 my-4">

        <!-- Info header dari mapel yang dipilih -->
        <?php if (!empty($jadwal_info)): ?>
            <div class="alert alert-light border rounded-4 p-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><?= $jadwal_info->nama_mapel ?> - Kelas <?= $jadwal_info->rombel_nama ?></h5>
                    <small class="text-muted"><i class="bi bi-person-fill"></i> Guru Pengampu: <?= $jadwal_info->guru_namalengkap ?? '-' ?></small>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold">Rombel ID: <?= $rombel_id ?></span>
                    <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill fw-bold">Jadwal ID: <?= $jadwal_id ?></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Table Display -->
        <?php if (!empty($siswa)): ?>
            <div class="table-responsive">
                <?php if ($tab == 'absensi'): ?>
                    <table class="table table-premium table-striped table-hover border align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" rowspan="2">No</th>
                                <th rowspan="2" class="text-start" style="min-width: 200px;">Nama Siswa</th>
                                <th width="60" rowspan="2">L/P</th>
                                <?php if ($jadwal_id == 'semua'): ?>
                                <th rowspan="2" class="text-center">Kelas</th>
                                <th rowspan="2" class="text-center">Mata Pelajaran</th>
                                <?php endif; ?>
                                <th colspan="20">Pertemuan Ke-</th>
                                <th colspan="4">Total</th>
                            </tr>
                            <tr>
                                <?php for ($i = 1; $i <= 20; $i++): ?>
                                    <th width="35" style="font-size: 0.75rem; padding: 0.5rem 0;"><?= $i ?></th>
                                <?php endfor; ?>
                                <th width="35" class="bg-success-subtle text-success">H</th>
                                <th width="35" class="bg-info-subtle text-info">S</th>
                                <th width="35" class="bg-warning-subtle text-warning">I</th>
                                <th width="35" class="bg-danger-subtle text-danger">A</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            foreach ($siswa as $s): 
                                $total_h = 0;
                                $total_s = 0;
                                $total_i = 0;
                                $total_a = 0;
                            ?>
                                <tr>
                                    <td class="fw-bold"><?= $no++ ?></td>
                                    <td class="text-start fw-semibold text-dark"><?= htmlspecialchars($s['nama']) ?></td>
                                    <td><?= strtoupper($s['jk'] ?? '') ?></td>
                                    
                                    <?php if ($jadwal_id == 'semua'): ?>
                                    <td class="text-center" style="font-size: 0.8rem;"><?= htmlspecialchars($s['rombel_nama'] ?? $s['kelas']) ?></td>
                                    <td class="text-center text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($s['nama_mapel']) ?></td>
                                    <?php endif; ?>
                                    
                                    <!-- Render meetings 1-20 -->
                                    <?php for ($i = 1; $i <= 20; $i++): 
                                        $raw_status = isset($s['absensi'][$i]) ? strtolower(trim($s['absensi'][$i])) : '';
                                        
                                        $status = '';
                                        $class = '';
                                        if (empty($raw_status) || $raw_status == '-') {
                                            $status = '-';
                                        } elseif ($raw_status == 'hadir' || $raw_status == 'h' || $raw_status == 'kesiangan' || $raw_status == 'terlambat') {
                                            $status = 'H';
                                            $total_h++;
                                            $class = 'text-h';
                                        } elseif ($raw_status == 'sakit' || $raw_status == 's') {
                                            $status = 'S';
                                            $total_s++;
                                            $class = 'text-s';
                                        } elseif ($raw_status == 'izin' || $raw_status == 'i') {
                                            $status = 'I';
                                            $total_i++;
                                            $class = 'text-i';
                                        } elseif ($raw_status == 'alpa' || $raw_status == 'alpha' || $raw_status == 'alfa' || $raw_status == 'a') {
                                            $status = 'A';
                                            $total_a++;
                                            $class = 'text-a';
                                        } else {
                                            $status = strtoupper(substr($raw_status, 0, 1));
                                            if ($status == 'H') { $total_h++; $class = 'text-h'; }
                                            elseif ($status == 'S') { $total_s++; $class = 'text-s'; }
                                            elseif ($status == 'I') { $total_i++; $class = 'text-i'; }
                                            elseif ($status == 'A') { $total_a++; $class = 'text-a'; }
                                        }
                                    ?>
                                        <td class="<?= $class ?>" style="font-size: 0.8rem;"><?= $status ?></td>
                                    <?php endfor; ?>
                                    
                                    <!-- Totals -->
                                    <td class="bg-success-subtle fw-bold text-success"><?= $total_h ?></td>
                                    <td class="bg-info-subtle fw-bold text-info"><?= $total_s ?></td>
                                    <td class="bg-warning-subtle fw-bold text-warning"><?= $total_i ?></td>
                                    <td class="bg-danger-subtle fw-bold text-danger"><?= $total_a ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php elseif ($tab == 'ppp'): ?>
                    <table class="table table-premium table-striped table-hover border align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="60" class="text-center">No</th>
                                <th>NIM</th>
                                <th class="text-start">Nama Siswa</th>
                                <th class="text-center" width="100">L/P</th>
                                <?php if ($rombel_id == 'semua'): ?>
                                <th class="text-center">Kelas</th>
                                <?php endif; ?>
                                <th class="text-center" width="120">Hadir PPP</th>
                                <th class="text-center" width="150">Tidak Hadir PPP</th>
                                <th class="text-center" width="120">Total Sesi</th>
                                <th class="text-center" width="150">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            foreach ($siswa as $s): 
                                $percent = $s['total_sesi'] > 0 ? ($s['total_hadir'] / $s['total_sesi']) * 100 : 0;
                            ?>
                                <tr>
                                    <td class="text-center fw-bold"><?= $no++ ?></td>
                                    <td><?= $s['nim'] ?></td>
                                    <td class="text-start fw-semibold text-dark"><?= htmlspecialchars($s['nama']) ?></td>
                                    <td class="text-center"><?= strtoupper($s['jk'] ?? '') ?></td>
                                    <?php if ($rombel_id == 'semua'): ?>
                                    <td class="text-center" style="font-size: 0.85rem;"><?= htmlspecialchars($s['kelas']) ?></td>
                                    <?php endif; ?>
                                    <td class="text-center"><span class="badge-att badge-att-h" style="width:auto; padding:0 8px;"><?= $s['total_hadir'] ?></span></td>
                                    <td class="text-center"><span class="badge-att badge-att-a" style="width:auto; padding:0 8px;"><?= $s['total_tidak_hadir'] ?></span></td>
                                    <td class="text-center fw-bold text-muted"><?= $s['total_sesi'] ?></td>
                                    <td class="text-center fw-bold text-primary"><?= number_format($percent, 1) ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <!-- Setup Bobot Parameter -->
                    <?php
                    $bobot_tugas  = isset($jadwal_info->bobot_tugas) && $jadwal_info->bobot_tugas > 0 ? (int)$jadwal_info->bobot_tugas : 30;
                    $bobot_uh     = isset($jadwal_info->bobot_uh) && $jadwal_info->bobot_uh > 0 ? (int)$jadwal_info->bobot_uh : 30;
                    $bobot_ujian  = isset($jadwal_info->bobot_ujian) && $jadwal_info->bobot_ujian > 0 ? (int)$jadwal_info->bobot_ujian : 40;
                    $bobot_sikap  = isset($jadwal_info->bobot_sikap) ? (int)$jadwal_info->bobot_sikap : 0;
                    $jumlah_tugas = isset($jadwal_info->jumlah_tugas) && $jadwal_info->jumlah_tugas > 0 ? (int)$jadwal_info->jumlah_tugas : 4;
                    $jumlah_uh    = isset($jadwal_info->jumlah_uh) && $jadwal_info->jumlah_uh > 0 ? (int)$jadwal_info->jumlah_uh : 2;
                    ?>
                    <table class="table table-premium table-striped table-hover border align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="50" rowspan="2">No</th>
                                <th rowspan="2" class="text-start" style="min-width: 200px;">Nama Siswa</th>
                                <th width="60" rowspan="2">L/P</th>
                                <?php if ($jadwal_id == 'semua'): ?>
                                <th rowspan="2" class="text-center">Kelas</th>
                                <th rowspan="2" class="text-center">Mata Pelajaran</th>
                                <?php endif; ?>
                                <th colspan="3">Ulangan Harian</th>
                                <th colspan="5">Tugas / Portofolio</th>
                                <th colspan="3">Ujian & Sikap</th>
                                <th width="90" rowspan="2" class="bg-success-subtle text-success">Nilai Akhir</th>
                            </tr>
                            <tr>
                                <th>UH1</th>
                                <th>UH2</th>
                                <th class="table-active">Rerata UH (<?= $bobot_uh ?>%)</th>
                                <th>T1</th>
                                <th>T2</th>
                                <th>T3</th>
                                <th>T4</th>
                                <th class="table-active">Rerata Tugas (<?= $bobot_tugas ?>%)</th>
                                <th>UTS</th>
                                <th>UAS</th>
                                <th>Sikap (<?= $bobot_sikap ?>%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            foreach ($siswa as $s): 
                                // Hitung rata-rata UH
                                $sum_uh = (float)($s['uh1'] ?? 0) + (float)($s['uh2'] ?? 0);
                                $avg_uh = $sum_uh / $jumlah_uh;

                                // Hitung rata-rata Tugas
                                $sum_tugas = (float)($s['tugas1'] ?? 0) + (float)($s['tugas2'] ?? 0) + (float)($s['tugas3'] ?? 0) + (float)($s['tugas4'] ?? 0);
                                $avg_tugas = $sum_tugas / $jumlah_tugas;

                                // Hitung rata-rata Ujian
                                $avg_ujian = ((float)($s['uts'] ?? 0) + (float)($s['uas'] ?? 0)) / 2;

                                // Sikap
                                $sikap = (float)($s['sikap'] ?? 0);

                                // Nilai Akhir
                                $na = ($avg_tugas * $bobot_tugas + $avg_uh * $bobot_uh + $avg_ujian * $bobot_ujian + $sikap * $bobot_sikap) / 100;
                            ?>
                                <tr>
                                    <td class="fw-bold"><?= $no++ ?></td>
                                    <td class="text-start fw-semibold text-dark"><?= htmlspecialchars($s['nama']) ?></td>
                                    <td><?= strtoupper($s['jk'] ?? '') ?></td>
                                    
                                    <?php if ($jadwal_id == 'semua'): ?>
                                    <td class="text-center" style="font-size: 0.8rem;"><?= htmlspecialchars($s['rombel_nama'] ?? $s['kelas']) ?></td>
                                    <td class="text-center text-muted" style="font-size: 0.8rem;"><?= htmlspecialchars($s['nama_mapel']) ?></td>
                                    <?php endif; ?>
                                    
                                    <!-- Ulangan Harian -->
                                    <td><?= $s['uh1'] ?: '-' ?></td>
                                    <td><?= $s['uh2'] ?: '-' ?></td>
                                    <td class="table-active fw-bold text-muted"><?= number_format($avg_uh, 1) ?></td>
                                    
                                    <!-- Tugas -->
                                    <td><?= $s['tugas1'] ?: '-' ?></td>
                                    <td><?= $s['tugas2'] ?: '-' ?></td>
                                    <td><?= $s['tugas3'] ?: '-' ?></td>
                                    <td><?= $s['tugas4'] ?: '-' ?></td>
                                    <td class="table-active fw-bold text-muted"><?= number_format($avg_tugas, 1) ?></td>
                                    
                                    <!-- Ujian & Sikap -->
                                    <td><?= $s['uts'] ?: '-' ?></td>
                                    <td><?= $s['uas'] ?: '-' ?></td>
                                    <td><?= $s['sikap'] ?: '-' ?></td>
                                    
                                    <!-- Nilai Akhir -->
                                    <td class="bg-success-subtle fw-bold text-success fs-6"><?= number_format($na, 1) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-bar-graph fs-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3 fw-medium">Silakan pilih kelas dan mata pelajaran, lalu klik "Tampilkan Data" untuk memproses rekap laporan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Select2 Initialization -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(typeof jQuery !== 'undefined' && $.fn.select2) {
            $('.select2-guru').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Guru'
            }).on('select2:select', function (e) {
                // Submit form when selection changes via select2
                document.getElementById('filterForm').submit();
            });
        }
    });
</script>
