<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

    :root {
        --p-primary: #4f46e5;
        --p-primary-soft: #eef2ff;
        --p-success: #10b981;
        --p-success-soft: #ecfdf5;
        --p-info: #0ea5e9;
        --p-info-soft: #f0f9ff;
        --p-dark: #0f172a;
        --p-gray: #64748b;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
    }

    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--p-dark);
    }

    .premium-header {
        background: white;
        border-radius: 28px;
        padding: 2rem;
        margin-bottom: 2.5rem;
        box-shadow: var(--card-shadow);
        border: 1px solid rgba(0,0,0,0.05);
    }

    .p-card {
        background: white;
        border-radius: 24px;
        border: none;
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .badge-soft {
        padding: 0.5rem 1rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .badge-soft-primary { background: var(--p-primary-soft); color: var(--p-primary); }
    .badge-soft-info { background: var(--p-info-soft); color: var(--p-info); }

    .table thead th {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1rem;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--p-gray);
        font-weight: 700;
    }

    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .student-avatar {
        width: 42px;
        height: 42px;
        background: var(--p-primary-soft);
        color: var(--p-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .btn-save-score {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .score-input {
        width: 80px;
        border-radius: 10px;
        font-weight: 700;
        text-align: center;
        border: 2px solid #f1f5f9;
        padding: 0.4rem;
        transition: 0.3s;
    }

    .score-input:focus {
        border-color: var(--p-primary);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        outline: none;
    }

    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
        .premium-header { padding: 1.5rem; text-align: center; }
    }

    .student-avatar-large {
        width: 72px;
        height: 72px;
        border-radius: 16px;
        font-size: 1.5rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .student-avatar-large:hover {
        transform: scale(1.06);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
</style>

<div class="pengguna-body">

    <!-- ===== COMPACT TOP BAR ===== -->
    <div class="bg-white border-bottom px-4 py-2 d-flex flex-wrap align-items-center gap-3" style="border-radius:16px 16px 0 0; box-shadow:0 2px 8px rgba(0,0,0,0.04); margin-bottom:0;">

        <!-- Back + Title -->
        <a href="<?= base_url('akademik/materi/' . $materi->jadwal_id) ?>" class="btn btn-sm btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center flex-shrink-0" style="width:32px;height:32px;" title="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div class="flex-shrink-0">
            <div class="fw-bold text-dark" style="font-size:0.92rem; line-height:1.2;"><?= htmlspecialchars($materi->judul) ?></div>
            <div class="text-muted" style="font-size:0.72rem;"><?= $info['mapel'] ?> &middot; <?= $info['rombel'] ?></div>
        </div>

        <!-- Soal Toggle -->
        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 flex-shrink-0" onclick="toggleSoal()" id="btnSoal" title="Lihat deskripsi materi/soal" style="font-size:0.78rem;">
            <i class="bi bi-eye me-1"></i>Lihat Soal
        </button>

        <!-- Divider -->
        <div class="vr d-none d-md-block" style="opacity:0.2;"></div>

        <!-- Stats chip -->
        <?php
            $graded = 0;
            foreach($respon as $r_tmp) if($r_tmp->skor > 0) $graded++;
        ?>
        <div class="d-flex align-items-center gap-1 flex-shrink-0">
            <span class="badge rounded-pill bg-success bg-opacity-10 text-success fw-bold" style="font-size:0.78rem;">
                <i class="bi bi-check-all me-1"></i><?= $graded ?>/<?= count($respon) ?> Dinilai
            </span>
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-bold" style="font-size:0.78rem;">
                <i class="bi bi-chat-left-text me-1"></i><?= count($respon) ?> Respon
            </span>
        </div>

        <!-- Divider -->
        <div class="vr d-none d-md-block" style="opacity:0.2;"></div>

        <!-- Group toggle switch -->
        <div class="form-check form-switch mb-0 d-flex align-items-center gap-2 flex-shrink-0" style="font-size:0.78rem;">
            <input class="form-check-input mt-0" type="checkbox" role="switch" id="switch_kelompok" style="cursor:pointer;">
            <label class="form-check-label fw-semibold text-dark mb-0" for="switch_kelompok" style="cursor:pointer; white-space:nowrap;">
                <i class="bi bi-people-fill text-primary me-1"></i>Nilai ke Kelompok
            </label>
        </div>

        <!-- Bulk score -->
        <?php if (!empty($respon)): ?>
        <div class="input-group input-group-sm flex-shrink-0" style="width:190px;">
            <span class="input-group-text border-primary text-primary" style="font-size:0.75rem;"><i class="bi bi-lightning-charge-fill text-warning"></i></span>
            <input type="number" id="bulk_score" class="form-control fw-bold text-center border-primary" placeholder="Nilai semua" min="0" max="100" style="font-size:0.82rem;">
            <button class="btn btn-primary fw-bold" type="button" id="btn_bulk_skor" onclick="bulkSaveSkor()" style="font-size:0.78rem;">Terapkan</button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold flex-shrink-0" data-bs-toggle="modal" data-bs-target="#transferNilaiModal" style="font-size:0.78rem;">
            <i class="bi bi-box-arrow-in-right me-1"></i>Konversi
        </button>
        <?php endif; ?>

        <a href="<?= base_url('karya') ?>" target="_blank" class="btn btn-sm btn-outline-warning rounded-pill fw-bold flex-shrink-0 ms-auto" style="font-size:0.78rem;">
            <i class="bi bi-collection-fill me-1"></i>Galeri Karya
        </a>

    </div>

    <!-- Soal collapsible (hidden by default) -->
    <div id="soalPanel" class="bg-primary bg-opacity-10 border border-primary border-opacity-10 px-4 py-3 mb-3" style="display:none; border-radius:0 0 12px 12px; font-size:0.88rem; line-height:1.8;">
        <div class="text-dark"><?= stripslashes(htmlspecialchars_decode($materi->deskripsi)) ?></div>
    </div>

    <?php if (!isset($soalPanelToggled)): ?><div style="height:12px;"></div><?php endif; ?>


    <!-- Main Content Table -->
    <div class="p-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Siswa</th>
                        <th>Jawaban / Rangkuman Belajar</th>
                        <th class="text-center" width="160">Nilai Apresiasi</th>
                        <th class="text-end pe-4">Waktu Respon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($respon)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="opacity-25 mb-3"><i class="bi bi-person-x display-4"></i></div>
                                <h6 class="text-muted fw-bold">Belum ada respon dari siswa kelas ini.</h6>
                            </td>
                        </tr>
                    <?php else: foreach ($respon as $r): ?>
                        <tr>
                            <td class="ps-4" style="width: 160px; min-width: 160px;">
                                <div class="d-flex flex-column align-items-center text-center gap-2">
                                    <?php 
                                        $foto_path = FCPATH . 'assets/foto_siswa/' . $r->foto;
                                    ?>
                                    <?php if (!empty($r->foto) && file_exists($foto_path)): ?>
                                        <img src="<?= base_url('assets/foto_siswa/' . $r->foto) ?>" 
                                             class="student-avatar student-avatar-large" 
                                             style="object-fit: cover; border: 2px solid #e2e8f0; padding: 0; cursor: zoom-in;"
                                             onclick="zoomStudentFoto('<?= base_url('assets/foto_siswa/' . $r->foto) ?>', '<?= htmlspecialchars($r->nama, ENT_QUOTES) ?>')"
                                             title="Klik untuk memperbesar foto">
                                    <?php else: ?>
                                        <div class="student-avatar student-avatar-large">
                                            <?= strtoupper(substr($r->nama, 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                         <div class="fw-bold text-dark mb-1" style="font-size: 0.82rem; line-height: 1.3;">
                                             <?= htmlspecialchars($r->nama) ?>
                                         </div>
                                         <?php if (!empty($r->nama_kelompok)): ?>
                                             <div class="mb-1">
                                                 <span class="badge badge-soft badge-soft-info py-1 px-2 fw-bold" style="font-size: 0.65rem;">
                                                     <i class="bi bi-people-fill me-1"></i> <?= htmlspecialchars($r->nama_kelompok) ?>
                                                 </span>
                                             </div>
                                         <?php endif; ?>
                                         <div class="text-muted" style="font-size: 0.72rem;">NIM: <?= $r->siswa_nim ?></div>
                                     </div>
                                </div>
                            </td>
                            <td>
                                <div class="response-container mb-2">

                                    <!-- Teks Jawaban -->
                                    <div class="position-relative mb-1">
                                        <div class="response-content text-dark p-3 bg-light rounded-4" 
                                             id="content_<?= $r->id ?>" 
                                             style="max-height: 160px; overflow: hidden; font-size: 0.88rem; line-height: 1.7; transition: max-height 0.4s ease; white-space: pre-wrap; word-break: break-word;">
                                            <?php 
                                                $escaped_jawaban = htmlspecialchars($r->jawaban);
                                                $clickable_jawaban = preg_replace('/(https?:\/\/[^\s<>]+)/i', '<a href="$1" target="_blank" class="text-primary fw-semibold" style="text-decoration: underline;">$1</a>', $escaped_jawaban);
                                                echo nl2br($clickable_jawaban);
                                            ?>
                                        </div>
                                        <!-- Fade gradient overlay -->
                                        <div id="fade_<?= $r->id ?>" 
                                             style="position:absolute; bottom:0; left:0; right:0; height:60px; background:linear-gradient(transparent, #f1f5f9); border-radius:0 0 1rem 1rem; pointer-events:none;"></div>
                                    </div>

                                    <!-- Toggle Button -->
                                    <button class="btn btn-link btn-sm text-primary fw-bold p-0 mb-3 d-none" 
                                            id="btn_toggle_<?= $r->id ?>" 
                                            onclick="toggleResponse(<?= $r->id ?>)">
                                        <i class="bi bi-chevron-down me-1"></i> Baca Selengkapnya
                                    </button>

                                    <?php if (!empty($r->file_respon)): 
                                        $file_ext = strtolower(pathinfo($r->file_respon, PATHINFO_EXTENSION));
                                        $preview_url = base_url('assets/materi_respon/' . rawurlencode($r->file_respon));
                                    ?>
                                        <div class="mt-2 p-3 bg-white border rounded-4 shadow-sm mb-3">
                                            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                                                <div>
                                                    <div class="small fw-bold text-dark">Lampiran Siswa</div>
                                                    <div class="small text-muted"><?= htmlspecialchars($r->file_respon) ?></div>
                                                </div>
                                                <a href="<?= $preview_url ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">Buka / Unduh</a>
                                            </div>

                                            <?php if (in_array($file_ext, ['jpg', 'jpeg', 'png'])): ?>
                                                <img src="<?= $preview_url ?>" alt="Lampiran siswa" class="img-fluid rounded-3 border" style="max-height:260px; object-fit:contain; background:#f8fafc;">
                                            <?php elseif ($file_ext === 'pdf'): ?>
                                                <iframe src="<?= $preview_url ?>#toolbar=0" class="w-100 rounded-3 border" style="min-height:320px;" title="Preview PDF respon siswa"></iframe>
                                            <?php else: ?>
                                                <div class="small text-muted bg-light rounded-3 p-3 mb-0">Tipe file <strong><?= strtoupper($file_ext ?: '-') ?></strong> tidak bisa dipreview langsung di browser. Gunakan tombol buka/unduh.</div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="p-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-4">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <div>
                                                <div class="small fw-bold text-dark">Feedback Guru</div>
                                                <div class="small text-muted">Tulis motivasi, koreksi, atau arahan untuk siswa.</div>
                                            </div>
                                            <span class="badge bg-warning bg-opacity-20 text-warning-emphasis rounded-pill">Catatan</span>
                                        </div>
                                        <textarea id="feedback_<?= $r->id ?>" class="form-control form-control-sm border-0 shadow-none" rows="3" placeholder="Masukkan feedback untuk siswa..." style="resize: vertical; background: rgba(255,255,255,0.9);"><?= htmlspecialchars($r->feedback ?? '') ?></textarea>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button type="button" class="btn btn-sm btn-warning rounded-pill fw-bold px-3" onclick="saveFeedback(<?= $r->id ?>, this)">
                                                <i class="bi bi-chat-square-text me-1"></i> Simpan Feedback
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1 justify-content-center" style="max-width: 280px; margin: 0 auto;">
                                    <?php 
                                        $options = [0, 70, 75, 80, 85, 90, 95, 100];
                                        // Ensure existing custom score is unique and shown
                                        if ($r->skor && !in_array($r->skor, $options)) $options[] = (int)$r->skor;
                                        sort($options);
                                        foreach ($options as $op): 
                                    ?>
                                        <button type="button" 
                                                class="btn btn-sm rounded-pill px-2 py-1 fw-bold btn-score-pill <?= $r->skor == $op ? 'btn-primary' : 'btn-outline-primary' ?>" 
                                                onclick="quickSaveSkor(<?= $r->id ?>, <?= $op ?>, this)"
                                                style="font-size: 0.75rem; min-width: 42px; border-width: 2px;">
                                            <?= $op ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                                <input type="hidden" id="skor_<?= $r->id ?>" value="<?= $r->skor ?>">

                                <!-- Tombol Kurasi Karya Siswa -->
                                <div class="mt-2 text-center">
                                    <?php $is_karya = in_array((int)$r->id, $curated_respon_ids ?? []); ?>
                                    <button type="button" 
                                            id="btn_karya_<?= $r->id ?>"
                                            class="btn btn-sm rounded-pill px-2.5 py-1 fw-bold <?= $is_karya ? 'btn-warning text-dark shadow-sm' : 'btn-outline-warning' ?>" 
                                            onclick="bukaModalKurasi(<?= $r->id ?>, '<?= htmlspecialchars(addslashes($r->nama), ENT_QUOTES) ?>', '<?= htmlspecialchars(addslashes($materi->judul), ENT_QUOTES) ?>', <?= $is_karya ? 'true' : 'false' ?>)"
                                            style="font-size: 0.7rem;"
                                            title="<?= $is_karya ? 'Karya sudah tersimpan di inventaris (klik untuk kelola/batal)' : 'Simpan tugas ini ke inventaris karya siswa' ?>">
                                        <i class="bi bi-star-fill me-1"></i> <?= $is_karya ? 'Terinventarisir' : 'Jadikan Karya' ?>
                                    </button>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="small fw-bold text-dark mb-1">
                                    <?= date('d M Y', strtotime($r->created_at)) ?>
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-clock me-1"></i> <?= date('H:i', strtotime($r->created_at)) ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Zoom Foto Siswa -->
<div class="modal fade" id="modalZoomFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 340px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark" id="zoomStudentName" style="font-size:0.85rem;">Foto Siswa</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size:0.75rem;"></button>
            </div>
            <div class="modal-body p-0 text-center bg-dark">
                <img id="zoomStudentImg" src="" class="img-fluid w-100" style="object-fit: contain; max-height: 420px; display: block;">
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('load', () => {
    document.querySelectorAll('.response-content').forEach(el => {
        const id = el.id.split('_')[1];
        const btn  = document.getElementById('btn_toggle_' + id);
        const fade = document.getElementById('fade_' + id);

        if (el.scrollHeight > 160) {
            // Content overflows — show toggle button
            if (btn)  btn.classList.remove('d-none');
        } else {
            // Content fits — remove fade & unlock height
            if (fade) fade.style.display = 'none';
            el.style.maxHeight = 'none';
            el.style.overflow  = 'visible';
        }
    });
});

function toggleSoal() {
    const panel = document.getElementById('soalPanel');
    const btn   = document.getElementById('btnSoal');
    if (!panel) return;
    const visible = panel.style.display !== 'none';
    panel.style.display = visible ? 'none' : 'block';
    btn.innerHTML = visible
        ? '<i class="bi bi-eye me-1"></i>Lihat Soal'
        : '<i class="bi bi-eye-slash me-1"></i>Tutup Soal';
}

function toggleResponse(id) {
    const el   = document.getElementById('content_' + id);
    const btn  = document.getElementById('btn_toggle_' + id);
    const fade = document.getElementById('fade_' + id);

    if (el.classList.contains('expanded')) {
        el.style.maxHeight = '160px';
        el.classList.remove('expanded');
        btn.innerHTML = '<i class="bi bi-chevron-down me-1"></i> Baca Selengkapnya';
        if (fade) fade.style.display = '';
    } else {
        el.style.maxHeight = el.scrollHeight + 'px';
        el.classList.add('expanded');
        btn.innerHTML = '<i class="bi bi-chevron-up me-1"></i> Sembunyikan';
        if (fade) fade.style.display = 'none';
    }
}

function quickSaveSkor(responId, skor, btn) {
    const container = btn.parentElement;
    const allBtns = container.querySelectorAll('.btn-score-pill');
    const originalClasses = Array.from(allBtns).map(b => b.className);
    const originalText = btn.innerHTML;

    // UI Feedback: Start
    allBtns.forEach(b => {
        b.classList.remove('btn-primary');
        b.classList.add('btn-outline-primary');
        b.disabled = true;
    });
    btn.classList.remove('btn-outline-primary');
    btn.classList.add('btn-primary');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width: 10px; height: 10px;"></span>';

    const switchKelompok = document.getElementById('switch_kelompok');
    const applyToGroup = switchKelompok && switchKelompok.checked ? 1 : 0;

    const formData = new FormData();
    formData.append('respon_id', responId);
    formData.append('skor', skor);
    formData.append('apply_to_group', applyToGroup);

    fetch('<?= base_url("akademik/update_skor_materi") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if(res.status) {
            btn.innerHTML = skor;
            btn.classList.replace('btn-primary', 'btn-success');
            
            if (applyToGroup) {
                setTimeout(() => {
                    location.reload();
                }, 800);
            } else {
                setTimeout(() => {
                    btn.classList.replace('btn-success', 'btn-primary');
                    allBtns.forEach(b => b.disabled = false);
                }, 1000);
                
                // Update hidden input just in case
                const input = document.getElementById('skor_' + responId);
                if(input) input.value = skor;
            }
        } else {
            alert(res.message);
            allBtns.forEach((b, i) => {
                b.className = originalClasses[i];
                b.disabled = false;
            });
            btn.innerHTML = originalText;
        }
    })
    .catch(() => {
        allBtns.forEach((b, i) => {
            b.className = originalClasses[i];
            b.disabled = false;
        });
        btn.innerHTML = originalText;
    });
}

function saveFeedback(responId, btn) {
    const textarea = document.getElementById('feedback_' + responId);
    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

    const switchKelompok = document.getElementById('switch_kelompok');
    const applyToGroup = switchKelompok && switchKelompok.checked ? 1 : 0;

    const formData = new FormData();
    formData.append('respon_id', responId);
    formData.append('feedback', textarea.value);
    formData.append('apply_to_group', applyToGroup);

    fetch('<?= base_url("akademik/update_skor_materi") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        if (res.status) {
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Tersimpan';
            btn.classList.remove('btn-warning');
            btn.classList.add('btn-success');
            
            if (applyToGroup) {
                setTimeout(() => {
                    location.reload();
                }, 800);
            } else {
                setTimeout(() => {
                    btn.innerHTML = 'Simpan Feedback';
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-warning');
                    btn.disabled = false;
                }, 1500);
            }
        } else {
            alert(res.message);
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    })
    .catch(() => {
        alert('Gagal menyimpan feedback. Silakan coba lagi.');
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

function bulkSaveSkor() {
    const skorVal = document.getElementById('bulk_score').value;
    const skor = parseInt(skorVal);
    
    if(skorVal === '' || isNaN(skor) || skor < 0 || skor > 100) {
        alert("Mohon masukkan nilai yang Benar (0 - 100)!");
        return;
    }
    
    // Konfirmasi kepada Guru
    if(!confirm(`Anda yakin ingin memberikan Apresiasi Nilai sebesar ${skor} kepada SEMUA siswa yang telah merespon?`)) {
        return;
    }

    // Ambil semua ID respon dari input hidden
    const responIds = [];
    document.querySelectorAll('input[id^="skor_"]').forEach(input => {
        const id = input.id.split('_')[1];
        if (id) responIds.push(id);
    });

    if(responIds.length === 0) {
        alert("Belum ada data respon siswa untuk dinilai.");
        return;
    }

    // UI Feedback: Button Loading State
    let btn = document.getElementById('btn_bulk_skor');
    let originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> PROSES...';
    btn.disabled = true;

    // AJAX Call untuk setiap ID secara bersamaan (Concurrently)
    const requests = responIds.map(id => {
        const formData = new FormData();
        formData.append('respon_id', id);
        formData.append('skor', skor);
        
        return fetch('<?= base_url("akademik/update_skor_materi") ?>', {
            method: 'POST',
            body: formData
        }).then(r => r.json());
    });

    // Handle semua request
    Promise.all(requests)
        .then(results => {
            alert(`Berhasil! Nilai apresiasi ${skor} telah sukses diterapkan kepada semua respon siswa.`);
            location.reload(); // Refresh halaman agar tampilan dan statistik ter-update
        })
        .catch(() => {
            alert("Oops... Terjadi gangguan pada koneksi saat menyimpan nilai massal. Silakan coba lagi.");
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
}

function zoomStudentFoto(imgSrc, studentName) {
    document.getElementById('zoomStudentImg').src = imgSrc;
    document.getElementById('zoomStudentName').textContent = studentName;
    const zoomModal = new bootstrap.Modal(document.getElementById('modalZoomFoto'));
    zoomModal.show();
}

</script>

<?php if (!empty($respon)): ?>
<!-- Modal Konversi Nilai ke Nilai Utama -->
<div class="modal fade" id="transferNilaiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header bg-primary bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-box-arrow-in-right me-2"></i> Konversi ke Nilai Utama</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('akademik/transfer_nilai_materi') ?>" method="POST">
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-4">Anda dapat mentransfer seluruh perolehan nilai siswa pada Materi ini secara otomatis ke buku <strong class="text-dark">Rekap Nilai Siswa</strong> tanpa perlu input ulang manual.</p>
                    
                    <input type="hidden" name="materi_id" value="<?= $materi->id ?>">
                    
                    <div class="mb-3">
                        <label class="fw-bold mb-2 text-dark small text-uppercase">Pilih Kolom Tujuan</label>
                        <select name="kolom_tujuan" class="form-select form-select-lg fw-bold border-2" required>
                            <option value="">-- Tentukan Tujuan Evaluasi --</option>
                            <optgroup label="Kelompok Tugas">
                                <option value="tugas1">Tugas / Latihan 1 (T1)</option>
                                <option value="tugas2">Tugas / Latihan 2 (T2)</option>
                                <option value="tugas3">Tugas / Latihan 3 (T3)</option>
                                <option value="tugas4">Tugas / Latihan 4 (T4)</option>
                            </optgroup>
                            <optgroup label="Ulangan Harian">
                                <option value="uh1">Ulangan Harian 1 (H1)</option>
                                <option value="uh2">Ulangan Harian 2 (H2)</option>
                            </optgroup>
                            <optgroup label="Ujian Semester">
                                <option value="uts">Ujian Tengah Semester (UTS)</option>
                                <option value="uas">Ujian Akhir Semester (UAS)</option>
                            </optgroup>
                        </select>
                    </div>
                    
                    <div class="alert alert-warning border-0 small mb-0 rounded-4 mt-4">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> <span class="fw-bold text-dark">Data ditimpa</span><br>
                        Apabila ada nilai sebelumnya pada kolom yang dipilih, nilainya akan berubah mengikuti skor materi ini.
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="this.innerHTML='<span class=\'spinner-border spinner-border-sm\'></span> Loading...';">Mulai Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Kurasi Karya Siswa -->
<div class="modal fade" id="modalKurasiKarya" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 bg-warning text-dark p-4 pb-3">
                <h5 class="modal-title fw-bold outfit mb-0"><i class="bi bi-star-fill me-2"></i> Inventarisir Karya Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKurasiKarya">
                <input type="hidden" name="respon_id" id="kurasi_respon_id">
                <div class="modal-body p-4 bg-light">
                    <div class="p-3 bg-white rounded-4 border mb-3">
                        <small class="text-muted extra-small d-block fw-bold text-uppercase">Siswa Pembuat Karya</small>
                        <h6 class="fw-bold text-dark mb-0" id="kurasi_nama_siswa">Nama Siswa</h6>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Kategori Karya</label>
                        <select name="kategori" id="kurasi_kategori" class="form-select rounded-3 py-2 px-3 border bg-white small fw-bold" required>
                            <option value="proyek_tugas">Tugas Pembelajaran</option>
                            <option value="proyek_p5">Proyek P5</option>
                            <option value="seni_desain">Seni & Desain</option>
                            <option value="teknologi_coding">Teknologi & Coding</option>
                            <option value="esai_literasi">Esai & Literasi</option>
                            <option value="video_multimedia">Video & Multimedia</option>
                            <option value="karya_ilmiah">Karya Ilmiah / Riset</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-dark">Judul Karya (Opsional)</label>
                        <input type="text" name="judul_karya" id="kurasi_judul" class="form-control rounded-3 py-2 px-3 bg-white small" placeholder="Default: Judul materi">
                    </div>

                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="kurasi_featured">
                        <label class="form-check-label small fw-semibold text-dark" for="kurasi_featured">
                            Tandai sebagai Karya Pilihan Utama (Featured) ⭐
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light p-3 px-4 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-danger rounded-pill px-3 fw-bold btn-sm" id="btnHapusKurasi" onclick="hapusDariKurasi()" style="display:none;">
                        <i class="bi bi-trash me-1"></i> Batalkan / Hapus
                    </button>
                    <div class="d-flex gap-2 ms-auto">
                        <button type="button" class="btn btn-light rounded-pill px-3 fw-bold" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm" id="btnSimpanKurasi">
                            Simpan Karya
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentKurasiResponId = 0;
let modalKurasiInstance = null;

function bukaModalKurasi(responId, namaSiswa, judulMateri, isAlready) {
    currentKurasiResponId = responId;
    document.getElementById('kurasi_respon_id').value = responId;
    document.getElementById('kurasi_nama_siswa').textContent = namaSiswa;
    document.getElementById('kurasi_judul').value = judulMateri;
    
    const btnHapus = document.getElementById('btnHapusKurasi');
    const btnSimpan = document.getElementById('btnSimpanKurasi');
    
    if (isAlready) {
        btnHapus.style.display = 'block';
        btnSimpan.textContent = 'Perbarui Karya';
    } else {
        btnHapus.style.display = 'none';
        btnSimpan.textContent = 'Simpan Karya';
    }

    const modalEl = document.getElementById('modalKurasiKarya');
    modalKurasiInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
    modalKurasiInstance.show();
}

document.getElementById('formKurasiKarya')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSimpanKurasi');
    const origText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

    const formData = new FormData(this);
    if (document.getElementById('kurasi_featured').checked) {
        formData.append('status', 'featured');
    }

    fetch('<?= base_url("karya/ajax_simpan_dari_respon") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        alert(res.message);
        if (res.status) {
            const btnRow = document.getElementById('btn_karya_' + currentKurasiResponId);
            if (btnRow) {
                btnRow.className = 'btn btn-sm rounded-pill px-2.5 py-1 fw-bold btn-warning text-dark shadow-sm';
                btnRow.innerHTML = '<i class="bi bi-star-fill me-1"></i> Terinventarisir';
            }
            modalKurasiInstance.hide();
        }
        btn.disabled = false;
        btn.innerHTML = origText;
    })
    .catch(() => {
        alert('Terjadi kesalahan koneksi.');
        btn.disabled = false;
        btn.innerHTML = origText;
    });
});

function hapusDariKurasi() {
    if (!confirm('Yakin ingin membatalkan dan menghapus karya ini dari galeri inventaris?')) {
        return;
    }

    const formData = new FormData();
    formData.append('respon_id', currentKurasiResponId);

    fetch('<?= base_url("karya/ajax_toggle_karya") ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(res => {
        alert(res.message);
        if (res.status) {
            const btnRow = document.getElementById('btn_karya_' + currentKurasiResponId);
            if (btnRow) {
                btnRow.className = 'btn btn-sm rounded-pill px-2.5 py-1 fw-bold btn-outline-warning';
                btnRow.innerHTML = '<i class="bi bi-star-fill me-1"></i> Jadikan Karya';
            }
            modalKurasiInstance.hide();
        }
    });
}
</script>
