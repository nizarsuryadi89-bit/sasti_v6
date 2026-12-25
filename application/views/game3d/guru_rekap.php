<div class="container-fluid px-3 px-md-4 py-4" style="max-width: 1280px; margin: 0 auto;">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="<?= base_url('game3d/guru') ?>" class="text-decoration-none small fw-semibold text-primary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Studio Misi 3D
            </a>
            <h3 class="fw-bold text-dark mb-0 mt-1">Rekap &amp; Penilaian: <?= htmlspecialchars($misi['judul']) ?></h3>
            <div class="small text-muted mt-1">
                Mapel: <strong><?= htmlspecialchars($misi['nama_mapel'] ?: 'Multi-Mapel') ?></strong>
                &bull; Kelas: <strong><?= htmlspecialchars($misi['rombel_nama'] ?: 'Semua Kelas') ?></strong>
                &bull; KKM: <strong><?= (int)$misi['kkm'] ?></strong>
                &bull; Total Pos Target: <strong><?= count($pos_list) ?></strong>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('game3d/kelola_pos/' . (int)$misi['id']) ?>" class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
                <i class="bi bi-geo-alt me-1"></i> Kelola Pos
            </a>
            <a href="<?= base_url('game3d/export_csv/' . (int)$misi['id']) ?>" class="btn btn-outline-success rounded-pill px-3 fw-semibold">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel (CSV)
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

    <!-- Ringkasan & Panel Sinkron Nilai Mapel -->
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="row g-2 h-100">
                <div class="col-6">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                        <div class="small text-muted">Total Siswa</div>
                        <div class="fs-3 fw-bold text-dark"><?= (int)$summary['total_siswa'] ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                        <div class="small text-muted">Selesai Misi</div>
                        <div class="fs-3 fw-bold text-primary"><?= (int)$summary['sudah_selesai'] ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                        <div class="small text-muted">Tuntas (&ge; <?= (int)$misi['kkm'] ?>)</div>
                        <div class="fs-3 fw-bold text-success"><?= (int)$summary['tuntas'] ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                        <div class="small text-muted">Rata-rata Nilai</div>
                        <div class="fs-3 fw-bold text-warning-emphasis"><?= number_format((float)$summary['rata_nilai'], 1) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100" style="border-left: 4px solid #10b981 !important;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-1">
                        <i class="bi bi-cloud-upload-fill text-success me-1"></i> Sinkronkan Nilai 3D ke Daftar Nilai Mapel Guru
                    </h6>
                    <p class="small text-muted mb-3">
                        Kirim <strong>Nilai Akhir</strong> seluruh siswa yang telah menyelesaikan simulasi 3D langsung ke tabel Nilai Mapel SASTI (<code>tbl_nilai_mapel</code>).
                    </p>
                    <form action="<?= base_url('game3d/sinkron_nilai/' . (int)$misi['id']) ?>" method="post" class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Jadwal Mapel Tujuan</label>
                            <select name="jadwal_id" class="form-select form-select-sm rounded-3" required>
                                <option value="">-- Pilih Jadwal Kelas &amp; Mapel --</option>
                                <?php foreach ($jadwal_list as $j): ?>
                                    <option value="<?= (int)$j->id ?>" <?= ((int)$misi['jadwal_id'] === (int)$j->id) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars(($j->rombel_nama ?? '-') . ' — ' . ($j->nama_mapel ?? '-')) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">Kolom Nilai</label>
                            <select name="target_slot_nilai" class="form-select form-select-sm rounded-3">
                                <?php foreach ($slot_options as $sk => $sv): ?>
                                    <option value="<?= htmlspecialchars($sk) ?>" <?= ($misi['target_slot_nilai'] === $sk) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($sv) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success btn-sm w-100 rounded-pill fw-semibold py-2"
                                    onclick="return confirm('Sinkronkan seluruh nilai akhir siswa pada misi ini ke Nilai Mapel?')">
                                <i class="bi bi-arrow-repeat me-1"></i> Sinkronkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Rekap Siswa -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="card-header bg-white border-bottom p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="fw-bold mb-0"><i class="bi bi-table text-primary me-1"></i> Daftar Nilai Siswa</h6>
            <input type="text" id="filterSiswaInput" class="form-control form-control-sm rounded-pill px-3" style="max-width: 260px;" placeholder="Cari nama atau NIS/NIM...">
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tabelRekap3D">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Siswa</th>
                        <th>Progres Target</th>
                        <th>Durasi</th>
                        <th>Skor Otomatis</th>
                        <th>Nilai Akhir</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi Guru</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rekap)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada siswa yang mengikuti misi 3D ini. Bagikan kode misi <strong><?= htmlspecialchars($misi['kode_misi']) ?></strong> kepada siswa!
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($rekap as $r):
                            $dur_min = floor(((int)$r['durasi_detik']) / 60);
                            $dur_sec = ((int)$r['durasi_detik']) % 60;
                        ?>
                        <tr class="rekap-row" data-search="<?= htmlspecialchars(strtolower($r['nama'] . ' ' . $r['nim'])) ?>">
                            <td class="ps-3 text-muted small"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($r['nama']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($r['nim']) ?> &bull; <?= htmlspecialchars($r['rombel_nama']) ?></div>
                            </td>
                            <td>
                                <?php if ($r['status'] === 'belum'): ?>
                                    <span class="badge bg-light text-secondary border rounded-pill">Belum Mulai</span>
                                <?php else:
                                    $pct = $r['total_target'] > 0 ? round(($r['target_selesai'] / $r['total_target']) * 100) : 0;
                                ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:8px; min-width:80px;">
                                            <div class="progress-bar <?= $pct >= 100 ? 'bg-success' : 'bg-primary' ?>" style="width:<?= $pct ?>%"></div>
                                        </div>
                                        <span class="small fw-semibold"><?= (int)$r['target_selesai'] ?>/<?= (int)$r['total_target'] ?></span>
                                    </div>
                                    <div class="text-muted" style="font-size:0.7rem;">Percobaan: <?= (int)$r['percobaan'] ?>x</div>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted">
                                <?= $r['durasi_detik'] > 0 ? sprintf('%02d:%02d', $dur_min, $dur_sec) : '-' ?>
                            </td>
                            <td class="fw-semibold">
                                <?= $r['skor_otomatis'] !== null ? number_format((float)$r['skor_otomatis'], 1) : '-' ?>
                            </td>
                            <td>
                                <?php if ($r['nilai_akhir'] !== null): ?>
                                    <span class="fs-6 fw-bold <?= $r['is_tuntas'] ? 'text-success' : 'text-danger' ?>" id="nilaiAkhir_<?= (int)$r['sesi_id'] ?>">
                                        <?= number_format((float)$r['nilai_akhir'], 1) ?>
                                    </span>
                                    <?php if ($r['nilai_guru'] !== null): ?>
                                        <span class="badge bg-info-subtle text-info-emphasis ms-1" style="font-size:0.65rem;">Koreksi Guru</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r['status'] === 'selesai'): ?>
                                    <span class="badge rounded-pill <?= $r['is_tuntas'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>" id="statusTuntas_<?= (int)$r['sesi_id'] ?>">
                                        <?= $r['is_tuntas'] ? 'Tuntas' : 'Belum Tuntas' ?>
                                    </span>
                                    <?php if ($r['synced_to_nilai']): ?>
                                        <div class="text-success mt-1" style="font-size:0.68rem;"><i class="bi bi-check2-all"></i> Tersinkron</div>
                                    <?php endif; ?>
                                <?php elseif ($r['status'] === 'berjalan'): ?>
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Sedang Eksplorasi</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Belum</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-3">
                                <?php if (!empty($r['sesi_id'])): ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold"
                                            onclick="lihatDetailSesi(<?= (int)$r['sesi_id'] ?>)">
                                        <i class="bi bi-eye me-1"></i> Periksa &amp; Nilai
                                    </button>
                                <?php else: ?>
                                    <span class="small text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Periksa Jawaban & Penilaian Guru -->
<div class="modal fade" id="modalDetailSesi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-bold" id="detailNamaSiswa">Detail Jawaban Siswa</h5>
                    <small class="text-muted" id="detailMetaSiswa"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="detailJawabanList" class="mb-4"></div>

                <div class="p-3 rounded-4 bg-light border">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-pencil-square text-primary me-1"></i> Penyesuaian Nilai &amp; Catatan Guru</h6>
                    <input type="hidden" id="edit_sesi_id">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nilai Akhir Guru (0–100)</label>
                            <input type="number" step="0.5" min="0" max="100" id="edit_nilai_guru" class="form-control rounded-3" placeholder="Kosongkan = pakai skor otomatis">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Catatan / Umpan Balik Guru</label>
                            <input type="text" id="edit_catatan_guru" class="form-control rounded-3" placeholder="Misal: Analisis studi kasus sangat baik!">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" onclick="simpanNilaiGuru()">
                    <i class="bi bi-save me-1"></i> Simpan Nilai Guru
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('filterSiswaInput').addEventListener('input', function() {
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('.rekap-row').forEach(tr => {
        tr.style.display = tr.dataset.search.includes(q) ? '' : 'none';
    });
});

function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

async function lihatDetailSesi(sesiId) {
    const listEl = document.getElementById('detailJawabanList');
    listEl.innerHTML = '<div class="text-center py-4 text-muted">Memuat detail jawaban...</div>';
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailSesi'));
    modal.show();

    try {
        const res = await fetch('<?= base_url('game3d/ajax_detail_sesi/') ?>' + sesiId);
        const json = await res.json();
        if (!json.ok) {
            listEl.innerHTML = '<div class="alert alert-danger">' + escapeHtml(json.message) + '</div>';
            return;
        }
        const { sesi, items } = json.data;
        document.getElementById('detailNamaSiswa').textContent = sesi.siswa_nama + ' (' + sesi.siswa_nim + ')';
        document.getElementById('detailMetaSiswa').textContent = 'Skor Otomatis: ' + sesi.skor_otomatis + ' • Target Selesai: ' + sesi.target_selesai + '/' + sesi.total_target;
        document.getElementById('edit_sesi_id').value = sesi.id;
        document.getElementById('edit_nilai_guru').value = sesi.nilai_guru !== null ? sesi.nilai_guru : '';
        document.getElementById('edit_catatan_guru').value = sesi.catatan_guru || '';

        let html = '<div class="d-flex flex-column gap-2">';
        items.forEach(it => {
            const badge = it.jawaban_siswa === null
                ? '<span class="badge bg-secondary-subtle text-secondary">Belum Dijawab</span>'
                : (it.is_benar ? '<span class="badge bg-success-subtle text-success">Tuntas (+' + it.skor_diperoleh + '/' + it.bobot_skor + ')</span>'
                               : '<span class="badge bg-danger-subtle text-danger">Kurang Tepat (0/' + it.bobot_skor + ')</span>');
            html += `
                <div class="border rounded-3 p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div class="fw-bold text-dark">Pos ${it.urutan}: ${escapeHtml(it.judul_target)}</div>
                        ${badge}
                    </div>
                    <div class="small text-muted mb-2">${escapeHtml(it.pertanyaan)}</div>
                    <div class="small bg-light p-2 rounded-2">
                        <strong>Jawaban Siswa:</strong> ${it.jawaban_siswa !== null ? escapeHtml(it.jawaban_siswa) : '<em class="text-muted">Belum diisi</em>'}
                        ${it.jawaban_benar ? '<div class="text-success mt-1"><strong>Kunci:</strong> ' + escapeHtml(it.jawaban_benar) + '</div>' : ''}
                    </div>
                </div>`;
        });
        html += '</div>';
        listEl.innerHTML = html;
    } catch (err) {
        listEl.innerHTML = '<div class="alert alert-danger">Gagal memuat data.</div>';
    }
}

async function simpanNilaiGuru() {
    const sesiId = document.getElementById('edit_sesi_id').value;
    const nilaiGuru = document.getElementById('edit_nilai_guru').value;
    const catatan = document.getElementById('edit_catatan_guru').value;

    const fd = new FormData();
    fd.append('sesi_id', sesiId);
    fd.append('nilai_guru', nilaiGuru);
    fd.append('catatan_guru', catatan);

    try {
        const res = await fetch('<?= base_url('game3d/ajax_simpan_nilai_guru') ?>', { method: 'POST', body: fd });
        const json = await res.json();
        if (!json.ok) {
            alert(json.message || 'Gagal menyimpan nilai.');
            return;
        }
        const elNilai = document.getElementById('nilaiAkhir_' + sesiId);
        if (elNilai) {
            elNilai.textContent = Number(json.nilai_akhir).toFixed(1);
            elNilai.className = 'fs-6 fw-bold ' + (json.is_tuntas ? 'text-success' : 'text-danger');
        }
        const elStatus = document.getElementById('statusTuntas_' + sesiId);
        if (elStatus) {
            elStatus.textContent = json.is_tuntas ? 'Tuntas' : 'Belum Tuntas';
            elStatus.className = 'badge rounded-pill ' + (json.is_tuntas ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger');
        }
        bootstrap.Modal.getInstance(document.getElementById('modalDetailSesi')).hide();
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'success', title: 'Tersimpan!', text: json.message, timer: 1600, showConfirmButton: false });
        }
    } catch (err) {
        alert('Terjadi kesalahan jaringan.');
    }
}
</script>
