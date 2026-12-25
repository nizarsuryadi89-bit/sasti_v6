<style>
    .map2d-box {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        max-width: 340px;
        margin: 0 auto;
        border-radius: 18px;
        background:
            radial-gradient(circle at center, rgba(59, 130, 246, 0.08) 0%, transparent 65%),
            repeating-linear-gradient(0deg, #f1f5f9 0px, #f1f5f9 1px, transparent 1px, transparent 28px),
            repeating-linear-gradient(90deg, #f1f5f9 0px, #f1f5f9 1px, transparent 1px, transparent 28px),
            #ffffff;
        border: 2px solid #cbd5e1;
        cursor: crosshair;
        overflow: hidden;
        user-select: none;
    }
    .map2d-spawn {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #0f172a;
        color: #fff;
        font-size: 0.65rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 0 0 6px rgba(15, 23, 42, 0.14);
        pointer-events: none;
    }
    .map2d-pin {
        position: absolute;
        transform: translate(-50%, -50%);
        width: 28px;
        height: 28px;
        border-radius: 50%;
        color: #fff;
        font-size: 0.75rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.28);
        cursor: pointer;
        transition: transform 0.15s ease;
    }
    .map2d-pin:hover {
        transform: translate(-50%, -50%) scale(1.18);
    }
    .map2d-draft-pin {
        position: absolute;
        transform: translate(-50%, -50%);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 2px dashed #ef4444;
        background: rgba(239, 68, 68, 0.2);
        pointer-events: none;
        display: none;
    }
</style>

<div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1280px; margin: 0 auto;">
    <!-- Top Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="<?= base_url('game3d/guru') ?>" class="text-decoration-none small fw-semibold text-primary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Studio Misi 3D
            </a>
            <h3 class="fw-bold text-dark mb-0 mt-1"><?= htmlspecialchars($misi['judul']) ?></h3>
            <div class="small text-muted mt-1">
                Kode Misi: <span class="badge bg-dark text-white"><?= htmlspecialchars($misi['kode_misi']) ?></span>
                &bull; Mapel: <strong><?= htmlspecialchars($misi['nama_mapel'] ?: 'Multi-Mapel') ?></strong>
                &bull; Kelas: <strong><?= htmlspecialchars($misi['rombel_nama'] ?: 'Semua Kelas') ?></strong>
                &bull; Total Bobot: <strong class="text-primary"><?= (int)$total_bobot ?> poin</strong> (otomatis dinormalisasi ke skala 0–100)
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('game3d/main/' . (int)$misi['id']) ?>" class="btn btn-dark rounded-pill px-4 fw-semibold <?= empty($pos_list) ? 'disabled' : '' ?>">
                <i class="bi bi-controller me-1"></i> Pratinjau Dunia 3D
            </a>
            <a href="<?= base_url('game3d/rekap/' . (int)$misi['id']) ?>" class="btn btn-success rounded-pill px-4 fw-semibold">
                <i class="bi bi-bar-chart-fill me-1"></i> Rekap Nilai Siswa
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($this->session->flashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($this->session->flashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Kolom Kiri: Peta 2D + Daftar Pos Target -->
        <div class="col-lg-5">
            <!-- Mini Peta Dunia 3D -->
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-map-fill text-primary me-1"></i> Peta Posisi Pos di Dunia 3D</h6>
                        <span class="badge bg-light text-secondary border">Radius 28m</span>
                    </div>
                    <p class="small text-muted mb-3">Klik di mana saja pada peta di bawah untuk mengatur koordinat <strong>(X, Z)</strong> pos yang sedang Anda buat/edit.</p>
                    <div class="map2d-box" id="map2dBox" title="Klik untuk memilih titik koordinat pos di dunia 3D">
                        <div class="map2d-spawn" title="Titik Awal Siswa (0, 0)">START</div>
                        <div class="map2d-draft-pin" id="map2dDraftPin"></div>
                        <?php foreach ($pos_list as $p):
                            $leftPct = 50 + (((float)$p['pos_x'] / 30) * 46);
                            $topPct  = 50 + (((float)$p['pos_z'] / 30) * 46);
                        ?>
                            <div class="map2d-pin"
                                 style="left:<?= $leftPct ?>%; top:<?= $topPct ?>%; background:<?= htmlspecialchars($p['warna_marker'] ?: '#3b82f6') ?>;"
                                 title="Pos <?= (int)$p['urutan'] ?>: <?= htmlspecialchars($p['judul_target']) ?> (X:<?= $p['pos_x'] ?>, Z:<?= $p['pos_z'] ?>)"
                                 onclick='event.stopPropagation(); editPos(<?= htmlspecialchars(json_encode($p), ENT_QUOTES, "UTF-8") ?>)'>
                                <?= (int)$p['urutan'] ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="d-flex justify-content-between small text-muted mt-2 px-1">
                        <span>Utara (-Z)</span>
                        <span>Timur (+X)</span>
                        <span>Selatan (+Z)</span>
                    </div>
                </div>
            </div>

            <!-- Daftar Pos Target -->
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-check text-success me-1"></i> Daftar Pos Target (<?= count($pos_list) ?>)</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" onclick="resetFormPos()">
                            <i class="bi bi-plus-lg"></i> Pos Baru
                        </button>
                    </div>

                    <?php if (empty($pos_list)): ?>
                        <div class="text-center py-4 text-muted small">
                            Belum ada pos target. Tambahkan minimal 1 pos target pembelajaran di formulir sebelah kanan agar siswa dapat menjelajah dunia 3D.
                        </div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php
                            $tipe_labels = [
                                'pilihan_ganda'     => ['Pilihan Ganda', 'bg-primary-subtle text-primary'],
                                'isian_singkat'     => ['Isian Singkat', 'bg-warning-subtle text-warning-emphasis'],
                                'eksplorasi_materi' => ['Eksplorasi Materi', 'bg-info-subtle text-info-emphasis'],
                                'studi_kasus'       => ['Studi Kasus', 'bg-purple text-white'],
                            ];
                            foreach ($pos_list as $p):
                                $tl = $tipe_labels[$p['tipe_tantangan']] ?? [$p['tipe_tantangan'], 'bg-secondary-subtle text-secondary'];
                            ?>
                            <div class="border rounded-3 p-3 d-flex align-items-start gap-3">
                                <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:36px;height:36px;background:<?= htmlspecialchars($p['warna_marker'] ?: '#3b82f6') ?>;">
                                    <?= (int)$p['urutan'] ?>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="fw-bold text-dark text-truncate"><?= htmlspecialchars($p['judul_target']) ?></div>
                                    <?php if (!empty($p['kompetensi'])): ?>
                                        <div class="small text-muted text-truncate mb-1"><?= htmlspecialchars($p['kompetensi']) ?></div>
                                    <?php endif; ?>
                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                        <span class="badge rounded-pill <?= $tl[1] ?>" style="font-size:0.68rem; <?= $p['tipe_tantangan'] === 'studi_kasus' ? 'background:#8b5cf6;' : '' ?>"><?= $tl[0] ?></span>
                                        <span class="badge bg-light text-dark border" style="font-size:0.68rem;">Bobot <?= (int)$p['bobot_skor'] ?></span>
                                        <span class="badge bg-light text-secondary border" style="font-size:0.68rem;">(<?= round((float)$p['pos_x'], 1) ?>, <?= round((float)$p['pos_z'], 1) ?>)</span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-0"
                                            onclick='editPos(<?= htmlspecialchars(json_encode($p), ENT_QUOTES, "UTF-8") ?>)' title="Edit Pos">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= base_url('game3d/hapus_pos/' . (int)$misi['id'] . '/' . (int)$p['id']) ?>"
                                       class="btn btn-sm btn-outline-danger rounded-pill px-2 py-0"
                                       onclick="return confirm('Hapus pos target ini?')" title="Hapus Pos">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Form Tambah / Edit Pos Target -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-0" id="formPosTitle">Tambah Pos Target Pembelajaran</h5>
                            <small class="text-muted">Setiap pos akan muncul sebagai objek 3D bercahaya di arena simulasi.</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-light rounded-pill d-none" id="btnCancelEditPos" onclick="resetFormPos()">
                            Batal Edit
                        </button>
                    </div>

                    <form action="<?= base_url('game3d/simpan_pos/' . (int)$misi['id']) ?>" method="post" id="formPosTarget">
                        <input type="hidden" name="pos_id" id="pos_id" value="">

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Urutan Pos</label>
                                <input type="number" name="urutan" id="pos_urutan" class="form-control rounded-3" value="<?= (int)$next_urutan ?>" min="1" required>
                            </div>
                            <div class="col-md-9">
                                <label class="form-label fw-semibold">Nama Pos / Target Pembelajaran <span class="text-danger">*</span></label>
                                <input type="text" name="judul_target" id="pos_judul" class="form-control rounded-3" required
                                       placeholder="Misal: Pos 1 - Menentukan Rumus Kecepatan Rata-rata">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Indikator / Tujuan Pembelajaran (TP)</label>
                            <input type="text" name="kompetensi" id="pos_kompetensi" class="form-control rounded-3"
                                   placeholder="Misal: Siswa mampu menganalisis hubungan jarak, waktu, dan kecepatan">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Tipe Tantangan</label>
                                <select name="tipe_tantangan" id="pos_tipe" class="form-select rounded-3" onchange="toggleTipeFields()">
                                    <option value="pilihan_ganda">Pilihan Ganda (Skor Otomatis)</option>
                                    <option value="isian_singkat">Isian Singkat (Kata Kunci Otomatis)</option>
                                    <option value="eksplorasi_materi">Eksplorasi Materi + Refleksi</option>
                                    <option value="studi_kasus">Studi Kasus / Uraian (Bisa Dinilai Guru)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Bobot Skor</label>
                                <input type="number" name="bobot_skor" id="pos_bobot" class="form-control rounded-3" value="25" min="1" max="100">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Model 3D &amp; Warna</label>
                                <div class="d-flex gap-2">
                                    <select name="ikon_objek" id="pos_ikon" class="form-select rounded-3">
                                        <option value="kristal">Kristal Energi</option>
                                        <option value="terminal">Terminal Sci-Fi</option>
                                        <option value="buku">Monumen Buku</option>
                                        <option value="monumen">Pilar Emas</option>
                                        <option value="portal">Portal Cincin</option>
                                    </select>
                                    <input type="color" name="warna_marker" id="pos_warna" class="form-control form-control-color rounded-3" value="#3b82f6" title="Warna cahaya pos 3D">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Materi Ringkas / Petunjuk Eksplorasi</label>
                            <textarea name="materi_ringkas" id="pos_materi" rows="3" class="form-control rounded-3"
                                      placeholder="Tulis rangkuman materi singkat yang muncul saat siswa membuka pos ini..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pertanyaan / Instruksi Target <span class="text-danger">*</span></label>
                            <textarea name="pertanyaan" id="pos_pertanyaan" rows="2" class="form-control rounded-3" required
                                      placeholder="Tulis pertanyaan atau instruksi tantangan yang harus diselesaikan siswa..."></textarea>
                        </div>

                        <!-- Khusus Pilihan Ganda -->
                        <div id="boxPilihanGanda" class="p-3 rounded-3 bg-light border mb-3">
                            <div class="fw-semibold small text-primary mb-2"><i class="bi bi-ui-radios me-1"></i> Opsi Jawaban Pilihan Ganda</div>
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text fw-bold">A</span>
                                        <input type="text" name="opsi_a" id="pos_opsi_a" class="form-control" placeholder="Pilihan A">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text fw-bold">B</span>
                                        <input type="text" name="opsi_b" id="pos_opsi_b" class="form-control" placeholder="Pilihan B">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text fw-bold">C</span>
                                        <input type="text" name="opsi_c" id="pos_opsi_c" class="form-control" placeholder="Pilihan C">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text fw-bold">D</span>
                                        <input type="text" name="opsi_d" id="pos_opsi_d" class="form-control" placeholder="Pilihan D">
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <label class="small fw-semibold mb-0">Kunci Jawaban Benar:</label>
                                <select name="jawaban_pg" id="pos_jawaban_pg" class="form-select form-select-sm w-auto rounded-3">
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                        </div>

                        <!-- Khusus Isian Singkat -->
                        <div id="boxIsianSingkat" class="p-3 rounded-3 bg-warning bg-opacity-10 border border-warning-subtle mb-3 d-none">
                            <label class="form-label fw-semibold small text-dark mb-1">Kata Kunci Jawaban Benar (pisahkan koma jika ada beberapa variasi)</label>
                            <input type="text" name="jawaban_benar" id="pos_jawaban_isian" class="form-control rounded-3"
                                   placeholder="Contoh: fotosintesis, klorofil">
                            <div class="form-text">Pencocokan otomatis tidak peka huruf besar/kecil.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pembahasan / Umpan Balik Instan</label>
                            <textarea name="pembahasan" id="pos_pembahasan" rows="2" class="form-control rounded-3"
                                      placeholder="Ditampilkan kepada siswa segera setelah menyelesaikan pos ini..."></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label fw-semibold small">Koordinat X di Dunia 3D (-28 s/d 28)</label>
                                <input type="number" step="0.5" name="pos_x" id="pos_x" class="form-control rounded-3" value="<?= htmlspecialchars($auto_coord['x']) ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small">Koordinat Z di Dunia 3D (-28 s/d 28)</label>
                                <input type="number" step="0.5" name="pos_z" id="pos_z" class="form-control rounded-3" value="<?= htmlspecialchars($auto_coord['z']) ?>">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                                <i class="bi bi-check2-circle me-1"></i> <span id="btnSavePosText">Simpan Pos Target</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const DEFAULT_NEXT_URUTAN = <?= (int)$next_urutan ?>;
const DEFAULT_AUTO_X = <?= json_encode((float)$auto_coord['x']) ?>;
const DEFAULT_AUTO_Z = <?= json_encode((float)$auto_coord['z']) ?>;

function toggleTipeFields() {
    const tipe = document.getElementById('pos_tipe').value;
    document.getElementById('boxPilihanGanda').classList.toggle('d-none', tipe !== 'pilihan_ganda');
    document.getElementById('boxIsianSingkat').classList.toggle('d-none', tipe !== 'isian_singkat');
}

function updateDraftPin() {
    const x = parseFloat(document.getElementById('pos_x').value);
    const z = parseFloat(document.getElementById('pos_z').value);
    const pin = document.getElementById('map2dDraftPin');
    if (isNaN(x) || isNaN(z)) {
        pin.style.display = 'none';
        return;
    }
    const leftPct = 50 + ((x / 30) * 46);
    const topPct = 50 + ((z / 30) * 46);
    pin.style.left = leftPct + '%';
    pin.style.top = topPct + '%';
    pin.style.display = 'block';
}

document.getElementById('map2dBox').addEventListener('click', function(e) {
    const rect = this.getBoundingClientRect();
    const rx = ((e.clientX - rect.left) / rect.width) - 0.5;
    const rz = ((e.clientY - rect.top) / rect.height) - 0.5;
    const worldX = Math.max(-28, Math.min(28, Math.round((rx / 0.46) * 30 * 2) / 2));
    const worldZ = Math.max(-28, Math.min(28, Math.round((rz / 0.46) * 30 * 2) / 2));
    document.getElementById('pos_x').value = worldX;
    document.getElementById('pos_z').value = worldZ;
    updateDraftPin();
});

document.getElementById('pos_x').addEventListener('input', updateDraftPin);
document.getElementById('pos_z').addEventListener('input', updateDraftPin);

function editPos(p) {
    document.getElementById('formPosTitle').textContent = 'Edit Pos Target #' + p.urutan;
    document.getElementById('btnSavePosText').textContent = 'Perbarui Pos Target';
    document.getElementById('btnCancelEditPos').classList.remove('d-none');

    document.getElementById('pos_id').value = p.id || '';
    document.getElementById('pos_urutan').value = p.urutan || 1;
    document.getElementById('pos_judul').value = p.judul_target || '';
    document.getElementById('pos_kompetensi').value = p.kompetensi || '';
    document.getElementById('pos_tipe').value = p.tipe_tantangan || 'pilihan_ganda';
    document.getElementById('pos_bobot').value = p.bobot_skor || 25;
    document.getElementById('pos_ikon').value = p.ikon_objek || 'kristal';
    document.getElementById('pos_warna').value = p.warna_marker || '#3b82f6';
    document.getElementById('pos_materi').value = p.materi_ringkas || '';
    document.getElementById('pos_pertanyaan').value = p.pertanyaan || '';
    document.getElementById('pos_opsi_a').value = p.opsi_a || '';
    document.getElementById('pos_opsi_b').value = p.opsi_b || '';
    document.getElementById('pos_opsi_c').value = p.opsi_c || '';
    document.getElementById('pos_opsi_d').value = p.opsi_d || '';
    document.getElementById('pos_jawaban_pg').value = (p.jawaban_benar || 'A').toUpperCase();
    document.getElementById('pos_jawaban_isian').value = p.jawaban_benar || '';
    document.getElementById('pos_pembahasan').value = p.pembahasan || '';
    document.getElementById('pos_x').value = p.pos_x ?? 0;
    document.getElementById('pos_z').value = p.pos_z ?? 0;

    toggleTipeFields();
    updateDraftPin();
    document.getElementById('formPosTarget').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function resetFormPos() {
    document.getElementById('formPosTitle').textContent = 'Tambah Pos Target Pembelajaran';
    document.getElementById('btnSavePosText').textContent = 'Simpan Pos Target';
    document.getElementById('btnCancelEditPos').classList.add('d-none');
    document.getElementById('formPosTarget').reset();
    document.getElementById('pos_id').value = '';
    document.getElementById('pos_urutan').value = DEFAULT_NEXT_URUTAN;
    document.getElementById('pos_x').value = DEFAULT_AUTO_X;
    document.getElementById('pos_z').value = DEFAULT_AUTO_Z;
    toggleTipeFields();
    updateDraftPin();
}

toggleTipeFields();
updateDraftPin();
</script>
