<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap');

    :root {
        --tm-primary: #4f46e5;
        --tm-primary-light: #eef2ff;
        --tm-dark: #0f172a;
        --tm-border: #e2e8f0;
    }

    .tarik-wrapper {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem 1.5rem;
        font-family: 'Inter', sans-serif;
        color: var(--tm-dark);
    }

    .outfit { font-family: 'Outfit', sans-serif !important; }

    .card-materi-item {
        transition: all 0.2s ease;
        border: 1px solid var(--tm-border);
        border-radius: 16px;
        background: #ffffff;
        cursor: pointer;
    }
    .card-materi-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        border-color: var(--tm-primary);
    }
    .card-materi-item.selected {
        background: var(--tm-primary-light);
        border-color: var(--tm-primary);
        box-shadow: 0 0 0 2px var(--tm-primary);
    }
</style>

<div class="tarik-wrapper">

    <!-- Top Bar Navigation -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= base_url('karya') ?>" class="btn btn-light rounded-circle border p-0 d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;" title="Kembali ke Galeri Karya">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold outfit text-dark mb-0">Tarik Karya dari Tugas & Materi Pembelajaran</h4>
                <p class="text-muted small mb-0">Pilih materi yang pernah diberikan untuk menginventarisasi respon terbaik siswa secara massal.</p>
            </div>
        </div>
        <a href="<?= base_url('karya') ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
            <i class="bi bi-grid-fill me-1"></i> Buka Galeri Karya
        </a>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Pilih Materi -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold outfit text-dark mb-0">
                        <i class="bi bi-journal-bookmark-fill text-primary me-2"></i> Pilih Materi / Tugas
                    </h6>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill extra-small">
                        <?= count($materi_list) ?> Materi
                    </span>
                </div>

                <div class="input-group input-group-sm mb-3">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="filterMateriList" class="form-control bg-light border-0 small" placeholder="Cari judul materi / kelas...">
                </div>

                <div style="max-height: 600px; overflow-y: auto; padding-right: 4px;" id="materiListContainer">
                    <?php if (empty($materi_list)): ?>
                        <div class="text-center py-5 text-muted small">Belum ada materi pembelajaran dengan respon siswa.</div>
                    <?php else: foreach ($materi_list as $m): 
                        $is_curr = ($selected_materi_id == $m->id);
                    ?>
                        <div class="card-materi-item p-3 mb-2 <?= $is_curr ? 'selected' : '' ?>" 
                             onclick="window.location.href='<?= base_url('karya/tarik_materi?materi_id=' . $m->id) ?>'"
                             data-title="<?= strtolower($m->judul . ' ' . $m->nama_mapel . ' ' . $m->rombel_nama) ?>">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill extra-small fw-bold">
                                    <?= htmlspecialchars($m->rombel_nama) ?>
                                </span>
                                <small class="text-muted extra-small"><?= date('d/m/Y', strtotime($m->created_at)) ?></small>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 0.88rem;"><?= htmlspecialchars($m->judul) ?></h6>
                            <small class="text-muted d-block text-truncate mb-2" style="font-size: 0.72rem;"><?= htmlspecialchars($m->nama_mapel) ?> &bull; <?= htmlspecialchars($m->guru_namalengkap) ?></small>
                            
                            <div class="d-flex align-items-center gap-1 extra-small">
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-people-fill text-muted me-1"></i><?= $m->total_respon ?> Siswa
                                </span>
                                <?php if ($m->total_file > 0): ?>
                                    <span class="badge bg-info bg-opacity-10 text-info">
                                        <i class="bi bi-paperclip me-1"></i><?= $m->total_file ?> Berkas
                                    </span>
                                <?php endif; ?>
                                <?php if ($m->total_terkurasi > 0): ?>
                                    <span class="badge bg-warning bg-opacity-15 text-dark fw-bold ms-auto">
                                        <i class="bi bi-star-fill text-warning me-1"></i><?= $m->total_terkurasi ?> Diinventarisasi
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Respon Siswa pada Materi Terpilih -->
        <div class="col-lg-8">
            <?php if (!$selected_materi): ?>
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white h-100 d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-3">
                        <i class="bi bi-hand-index-thumb display-3 text-primary opacity-50"></i>
                    </div>
                    <h5 class="fw-bold outfit text-dark mb-1">Pilih Materi di Kolom Kiri</h5>
                    <p class="text-muted small mb-0" style="max-width: 400px;">
                        Silakan klik salah satu materi pembelajaran di sebelah kiri untuk melihat daftar karya dan tugas yang telah dikumpulkan siswa.
                    </p>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                    <!-- Materi Info Banner -->
                    <div class="p-4 bg-primary text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%) !important;">
                        <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold extra-small mb-2">
                            Materi Terpilih
                        </span>
                        <h4 class="fw-bold outfit text-white mb-1"><?= htmlspecialchars($selected_materi->judul) ?></h4>
                        <p class="text-white text-opacity-80 small mb-0">
                            Pilih respon tugas siswa di bawah ini yang ingin dimasukkan ke dalam Inventaris & Galeri Karya.
                        </p>
                    </div>

                    <!-- Bulk Actions Toolbar -->
                    <div class="p-3 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="form-check mb-0">
                                <input class="form-check-input" type="checkbox" id="checkAllCandidates" style="cursor: pointer;">
                                <label class="form-check-label fw-bold small text-dark" for="checkAllCandidates" style="cursor: pointer;">
                                    Pilih Semua (<span id="selectedCount">0</span> dipilih)
                                </label>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <select id="bulkKategori" class="form-select form-select-sm rounded-pill border py-1.5 px-3 fw-bold small" style="width: 180px;">
                                <option value="proyek_tugas">Tugas Pembelajaran</option>
                                <option value="proyek_p5">Proyek P5</option>
                                <option value="seni_desain">Seni & Desain</option>
                                <option value="teknologi_coding">Teknologi & Coding</option>
                                <option value="esai_literasi">Esai & Literasi</option>
                                <option value="video_multimedia">Video & Multimedia</option>
                                <option value="karya_ilmiah">Karya Ilmiah / Riset</option>
                            </select>

                            <button type="button" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="jalankanBulkImport()" id="btnBulkImport">
                                <i class="bi bi-star-fill text-warning me-1"></i> Jadikan Karya Terpilih
                            </button>
                        </div>
                    </div>

                    <!-- Candidate List Table -->
                    <div class="table-responsive" style="max-height: 520px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted extra-small text-uppercase">
                                <tr>
                                    <th style="width: 40px;" class="ps-3">#</th>
                                    <th>Siswa</th>
                                    <th>Lampiran / Link Jawaban</th>
                                    <th class="text-center" style="width: 100px;">Nilai</th>
                                    <th class="text-end pe-3" style="width: 140px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($candidates)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted small">Belum ada respon siswa untuk materi ini.</td>
                                    </tr>
                                <?php else: foreach ($candidates as $c): 
                                    $is_already = !empty($c->karya_id);
                                    $has_file = !empty($c->file_respon);
                                    $has_link = (strpos($c->jawaban, 'http') !== false);
                                    $file_url = $has_file ? base_url('assets/materi_respon/' . rawurlencode($c->file_respon)) : null;
                                ?>
                                    <tr class="<?= $is_already ? 'table-warning table-opacity-10' : '' ?>">
                                        <td class="ps-3">
                                            <input type="checkbox" class="form-check-input candidate-check" 
                                                   value="<?= $c->id ?>" 
                                                   <?= $is_already ? 'disabled' : '' ?>
                                                   onchange="updateSelectedCount()" style="cursor: pointer;">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php 
                                                $foto_s = (!empty($c->foto_siswa) && file_exists(FCPATH . 'assets/foto_siswa/' . $c->foto_siswa))
                                                    ? base_url('assets/foto_siswa/' . $c->foto_siswa)
                                                    : base_url('assets/foto_siswa/default.jpg');
                                                ?>
                                                <img src="<?= $foto_s ?>" class="rounded-circle border" style="width: 32px; height: 32px; object-fit: cover;">
                                                <div>
                                                    <div class="fw-bold text-dark extra-small"><?= htmlspecialchars($c->nama_siswa ?? 'Siswa') ?></div>
                                                    <div class="text-muted extra-small" style="font-size: 0.65rem;">NIM: <?= $c->siswa_nim ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                <?php if ($has_file): 
                                                    $ext = strtolower(pathinfo($c->file_respon, PATHINFO_EXTENSION));
                                                ?>
                                                    <a href="<?= $file_url ?>" target="_blank" class="text-decoration-none extra-small fw-bold text-primary text-truncate" style="max-width: 250px;">
                                                        <i class="bi bi-file-earmark-check me-1"></i><?= htmlspecialchars($c->file_respon) ?>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($has_link): ?>
                                                    <span class="badge bg-info bg-opacity-10 text-info d-inline-block text-truncate" style="max-width: 200px; font-size: 0.65rem;">
                                                        <i class="bi bi-link-45deg"></i> Berisi Link Tugas
                                                    </span>
                                                <?php endif; ?>
                                                <div class="text-muted extra-small text-truncate" style="max-width: 260px;">
                                                    <?= strip_tags($c->jawaban) ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($c->skor)): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill fw-bold" style="font-size: 0.72rem;">
                                                    <?= $c->skor ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted extra-small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-3">
                                            <?php if ($is_already): ?>
                                                <span class="badge bg-warning text-dark fw-bold rounded-pill" style="font-size: 0.68rem;">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Terinventarisasi
                                                </span>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 extra-small fw-bold" onclick="kurasiSatuRespon(<?= $c->id ?>)">
                                                    + Tarik Karya
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- SCRIPT PENCARIAN & BULK IMPORT -->
<script>
// Filter list materi di kolom kiri
document.getElementById('filterMateriList')?.addEventListener('input', function(e) {
    const val = e.target.value.toLowerCase();
    document.querySelectorAll('.card-materi-item').forEach(el => {
        const title = el.getAttribute('data-title');
        el.style.display = title.includes(val) ? '' : 'none';
    });
});

// Check All
document.getElementById('checkAllCandidates')?.addEventListener('change', function() {
    const checked = this.checked;
    document.querySelectorAll('.candidate-check:not(:disabled)').forEach(cb => {
        cb.checked = checked;
    });
    updateSelectedCount();
});

function updateSelectedCount() {
    const count = document.querySelectorAll('.candidate-check:checked').length;
    const countSpan = document.getElementById('selectedCount');
    if (countSpan) countSpan.textContent = count;
}

function kurasiSatuRespon(responId) {
    const kat = document.getElementById('bulkKategori')?.value || 'proyek_tugas';
    const formData = new FormData();
    formData.append('respon_id', responId);
    formData.append('kategori', kat);

    fetch('<?= base_url("karya/ajax_simpan_dari_respon") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        alert(res.message);
        if (res.status) {
            location.reload();
        }
    });
}

function jalankanBulkImport() {
    const checkedBoxes = document.querySelectorAll('.candidate-check:checked');
    if (checkedBoxes.length === 0) {
        alert('Mohon centang minimal 1 siswa terlebih dahulu.');
        return;
    }

    const materiId = '<?= $selected_materi->id ?? 0 ?>';
    const kategori = document.getElementById('bulkKategori').value;
    const btn = document.getElementById('btnBulkImport');

    if (!confirm(`Tarik ${checkedBoxes.length} karya terpilih ke inventaris dengan kategori ${kategori.toUpperCase().replace('_', ' ')}?`)) {
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses...';

    const formData = new FormData();
    formData.append('materi_id', materiId);
    formData.append('kategori', kategori);
    checkedBoxes.forEach(cb => {
        formData.append('respon_ids[]', cb.value);
    });

    fetch('<?= base_url("karya/ajax_bulk_import") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        alert(res.message);
        if (res.status) {
            location.reload();
        } else {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-star-fill text-warning me-1"></i> Jadikan Karya Terpilih';
        }
    })
    .catch(() => {
        alert('Terjadi kesalahan koneksi.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-star-fill text-warning me-1"></i> Jadikan Karya Terpilih';
    });
}
</script>
