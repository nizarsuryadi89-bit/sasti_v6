<style>
    :root {
        --p-primary: #4f46e5;
        --p-success: #10b981;
        --p-danger: #ef4444;
        --p-warning: #f59e0b;
        --p-info: #0ea5e9;
        --p-dark: #1e293b;
        --glass: rgba(255, 255, 255, 0.8);
        --card-shadow: 0 4px 15px -1px rgba(0, 0, 0, 0.08);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .premium-hero {
        background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
        border-radius: 24px;
        padding: 2rem 2.5rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px -5px rgba(16, 185, 129, 0.15);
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
        vertical-align: middle;
    }

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .set-all-link {
        font-size: 0.7rem;
        text-transform: none;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        color: var(--p-success);
        cursor: pointer;
    }
    .set-all-link:hover {
        color: #047857;
        text-decoration: underline;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <div class="premium-hero d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <a href="<?= base_url('kokurikuler/nilai') ?>" class="text-white text-decoration-none small fw-bold">
                    <i class="bi bi-chevron-left"></i> Kembali ke Daftar Kelas
                </a>
            </div>
            <h2 class="fw-bold mb-0">Presensi Ko-Kurikuler: <?= htmlspecialchars($rombel->rombel_nama) ?> 📅</h2>
        </div>
    </div>

    <!-- Parameter Filter (Pertemuan & Tanggal) -->
    <div class="p-card shadow-sm p-4 mb-4" style="border-top: 4px solid var(--p-info);">
        <form method="get" id="filterForm" class="row g-3 align-items-center">
            <div class="col-md-4">
                <label class="form-label fw-bold text-muted small"><i class="bi bi-calendar-event me-1"></i> Pertemuan Ke</label>
                <select name="pertemuan" id="pertemuan" class="form-select border-0 bg-light py-2" style="border-radius: 10px;" onchange="this.form.submit()">
                    <?php for ($i = 1; $i <= 20; $i++): ?>
                    <option value="<?= $i ?>" <?= $pertemuan_ke == $i ? 'selected' : '' ?>>Pertemuan Ke-<?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold text-muted small"><i class="bi bi-calendar3 me-1"></i> Tanggal Pelaksanaan</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control border-0 bg-light py-2" style="border-radius: 10px;" value="<?= $tanggal ?>" onchange="this.form.submit()">
            </div>
            <div class="col-md-4 text-md-end mt-md-4 mt-3">
                <a href="<?= base_url('kokurikuler/rekap_absen/' . $rombel->rombel_id) ?>" class="btn btn-outline-primary btn-premium">
                    <i class="bi bi-table"></i> Lihat Rekap Absensi
                </a>
            </div>
        </form>
    </div>

    <!-- Presensi Form Table -->
    <div class="p-card table-premium shadow-sm p-4" style="border-top: 4px solid var(--p-success);">
        <form action="<?= base_url('kokurikuler/simpan_absen') ?>" method="post">
            <input type="hidden" name="rombel_id" value="<?= $rombel->rombel_id ?>">
            <input type="hidden" name="pertemuan_ke" value="<?= $pertemuan_ke ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal ?>">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1 text-dark">Pertemuan Ke-<?= $pertemuan_ke ?> (<?= date('d F Y', strtotime($tanggal)) ?>)</h5>
                    <p class="text-muted small mb-0">Klik status kehadiran untuk setiap siswa aktif.</p>
                </div>
                <button type="submit" class="btn btn-success btn-premium shadow-sm text-white" style="background-color: var(--p-success); border: none;">
                    <i class="bi bi-save2-fill"></i> Simpan Presensi
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="width: 100%;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 50px;">#</th>
                            <th style="min-width: 180px;">Nama Siswa</th>
                            <th class="text-center" style="width: 80px;">L/P</th>
                            <th style="min-width: 320px;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Status Presensi</span>
                                    <span class="set-all-link" onclick="setAllAttendance('Hadir')">
                                        <i class="bi bi-check-all"></i> Set Semua Hadir
                                    </span>
                                </div>
                            </th>
                            <th>Keterangan Tambahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($students as $s): 
                            $exist_status = isset($attendance[$s->nim]) ? $attendance[$s->nim]->status : 'Hadir';
                            $exist_ket = isset($attendance[$s->nim]) ? $attendance[$s->nim]->keterangan : '';
                        ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                            <td>
                                <span class="fw-semibold text-dark d-block"><?= htmlspecialchars($s->nama) ?></span>
                                <small class="text-muted extra-small">NIM: <?= htmlspecialchars($s->nim) ?></small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1" style="font-size: 0.65rem;">
                                    <?= strtoupper($s->jenis_kelamin ?? '') ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input radio-hadir" type="radio" name="status[<?= $s->nim ?>]" id="status_h_<?= $s->nim ?>" value="Hadir" <?= $exist_status == 'Hadir' ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold text-success small" for="status_h_<?= $s->nim ?>">Hadir</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input radio-izin" type="radio" name="status[<?= $s->nim ?>]" id="status_i_<?= $s->nim ?>" value="Izin" <?= $exist_status == 'Izin' ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold text-info small" for="status_i_<?= $s->nim ?>">Izin</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input radio-sakit" type="radio" name="status[<?= $s->nim ?>]" id="status_s_<?= $s->nim ?>" value="Sakit" <?= $exist_status == 'Sakit' ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold text-warning small" for="status_s_<?= $s->nim ?>">Sakit</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input radio-alpha" type="radio" name="status[<?= $s->nim ?>]" id="status_a_<?= $s->nim ?>" value="Alpha" <?= $exist_status == 'Alpha' ? 'checked' : '' ?>>
                                        <label class="form-check-label fw-bold text-danger small" for="status_a_<?= $s->nim ?>">Alpha</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="keterangan[<?= $s->nim ?>]" class="form-control form-control-sm" placeholder="Catatan opsional..." value="<?= htmlspecialchars($exist_ket) ?>" style="border-radius: 8px;">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-success btn-premium shadow-sm text-white" style="background-color: var(--p-success); border: none;">
                    <i class="bi bi-save2-fill"></i> Simpan Presensi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function setAllAttendance(status) {
        if (status === 'Hadir') {
            $('.radio-hadir').prop('checked', true);
        }
    }
</script>
