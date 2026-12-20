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

    .p-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: var(--card-shadow);
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .btn-action-quiz {
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.7rem;
        padding: 0.6rem;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
    }
</style>

<div class="pengguna-body">

    <?php
    $header_actions = '
    <button class="btn btn-warning text-dark rounded-pill fw-bold shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahKuis" style="font-size:0.8rem;">
        <i class="bi bi-plus-lg me-1"></i>Buat Quiz Baru
    </button>
    ';

    $this->load->view('components/header', [
        'title' => 'Manajemen Quiz Ko-Kurikuler',
        'subtitle' => 'Buat quiz serentak untuk seluruh kelas di angkatan aktif.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="p-card mt-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" width="44">No</th>
                        <th>Detail Quiz</th>
                        <th class="text-center">Soal & Tampil</th>
                        <th class="text-center">Peserta</th>
                        <th class="text-center">Pengaturan</th>
                        <th class="text-center" width="210">Waktu Pelaksanaan</th>
                        <th class="text-end pe-4" width="300">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($quizzes)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-lightning-charge display-4 text-muted opacity-25 mb-3 d-block"></i>
                                <h6 class="text-muted fw-bold">Belum ada quiz yang dibuat</h6>
                                <p class="text-muted small mb-0">Klik Buat Quiz Baru untuk memulai ujian Ko-Kurikuler.</p>
                            </td>
                        </tr>
                    <?php else:
                        $no = 1;
                        foreach ($quizzes as $k):
                            $now = date('Y-m-d H:i:s');
                            if ($now < $k->waktu_mulai) {
                                $status_label = '<span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1"><i class="bi bi-calendar-event me-1"></i>Mendatang</span>';
                            } elseif ($now > $k->waktu_selesai) {
                                $status_label = '<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1"><i class="bi bi-stop-circle me-1"></i>Berakhir</span>';
                            } else {
                                $status_label = '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1"><i class="bi bi-play-circle me-1"></i>Sedang Berjalan</span>';
                            }
                            
                            $kelas_count = empty($k->koku_rombel) ? 0 : count(explode(',', $k->koku_rombel));
                    ?>
                            <tr>
                                <td class="ps-4 text-muted fw-bold"><?= $no++ ?></td>
                                <td>
                                    <div class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">
                                        <?= htmlspecialchars($k->judul) ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge bg-dark rounded-pill" style="font-size: 0.65rem;"><?= htmlspecialchars($k->koku_kategori) ?></span>
                                        <?= $status_label ?>
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.75rem;">
                                        <i class="bi bi-person me-1"></i>Oleh: <?= htmlspecialchars($k->pembuat ?? 'Administrator') ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $rand_soal = !isset($k->random_soal) || (int) $k->random_soal === 1;
                                    $limit_n = !empty($k->limit_soal) ? (int) $k->limit_soal : 0;
                                    $total_soal = isset($k->total_soal) ? (int) $k->total_soal : 0;
                                    ?>
                                    <div class="fw-bold text-dark mb-1" style="font-size: 1.1rem;" title="Total Soal dalam Bank Kuis">
                                        <?= $total_soal ?> <span class="fs-6 text-muted fw-normal">Soal</span>
                                    </div>
                                    <div class="small mb-1" style="font-size: 0.75rem;">
                                        Tampil: 
                                        <?php if ($limit_n > 0): ?>
                                            <span class="text-warning fw-bold"><?= $limit_n ?></span>
                                        <?php else: ?>
                                            <span class="text-success fw-bold">Semua</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($rand_soal): ?>
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-2 py-1" style="font-size: 0.65rem;" title="Urutan & pilihan soal berbeda tiap siswa">
                                            <i class="bi bi-shuffle"></i> Acak
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="mb-1" title="Jumlah Kelas yang Ditugaskan">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1">
                                            <i class="bi bi-buildings me-1"></i> <?= $kelas_count ?> Kelas
                                        </span>
                                    </div>
                                    <div title="Siswa yang Sudah Mengerjakan">
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1">
                                            <i class="bi bi-people me-1"></i> <?= $k->total_peserta ?? 0 ?> Siswa
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="fw-bold text-warning mb-1" style="font-size:1.1rem;" title="Durasi Pengerjaan">
                                        <i class="bi bi-stopwatch"></i> <?= $k->durasi_menit ?>\'
                                    </div>
                                    <?php $show_nilai = !isset($k->tampilkan_nilai) || (int) $k->tampilkan_nilai === 1; ?>
                                    <div class="mb-1">
                                        <?php if ($show_nilai): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1" style="font-size: 0.65rem;" title="Nilai Ditampilkan ke Siswa">
                                                <i class="bi bi-eye me-1"></i>Nilai Tampil
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1" style="font-size: 0.65rem;" title="Nilai Disembunyikan dari Siswa">
                                                <i class="bi bi-eye-slash me-1"></i>Nilai Sembunyi
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($k->token)): ?>
                                        <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill px-2 py-1" style="font-size: 0.65rem; border: 1px dashed #333;" title="Token Ujian">
                                            <i class="bi bi-key me-1"></i> <?= htmlspecialchars($k->token) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="small fw-semibold text-dark"><i class="bi bi-play-fill text-success"></i> <?= date('d M Y, H:i', strtotime($k->waktu_mulai)) ?></div>
                                    <div class="small text-danger"><i class="bi bi-stop-fill"></i> <?= date('d M Y, H:i', strtotime($k->waktu_selesai)) ?></div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-1 flex-wrap">
                                        <?php if ($now < $k->waktu_mulai): ?>
                                            <a href="<?= base_url('kokurikuler/ubah_status_kuis/' . $k->id . '/mulai') ?>" class="btn btn-sm btn-primary text-white rounded-pill fw-bold px-2 py-1 btn-action-quiz" style="font-size: 0.65rem;" onclick="return confirm('Mulai ujian ini sekarang? Waktu mulai akan diubah ke saat ini.')" title="Mulai Sekarang">
                                                <i class="bi bi-play-circle-fill"></i> Mulai
                                            </a>
                                        <?php elseif ($now >= $k->waktu_mulai && $now <= $k->waktu_selesai): ?>
                                            <a href="<?= base_url('kokurikuler/ubah_status_kuis/' . $k->id . '/selesai') ?>" class="btn btn-sm btn-warning text-dark rounded-pill fw-bold px-2 py-1 btn-action-quiz" style="font-size: 0.65rem;" onclick="return confirm('Akhiri ujian ini sekarang? Waktu selesai akan diubah ke saat ini.')" title="Akhiri Sekarang">
                                                <i class="bi bi-stop-circle-fill"></i> Akhiri
                                            </a>
                                        <?php elseif ($now > $k->waktu_selesai): ?>
                                            <a href="<?= base_url('kokurikuler/ubah_status_kuis/' . $k->id . '/mulai') ?>" class="btn btn-sm btn-primary text-white rounded-pill fw-bold px-2 py-1 btn-action-quiz" style="font-size: 0.65rem;" onclick="return confirm('Mulai ujian ini kembali sekarang? Waktu mulai akan diubah ke saat ini.')" title="Buka Kembali (Mulai Sekarang)">
                                                <i class="bi bi-arrow-clockwise"></i> Mulai Ulang
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('kokurikuler/preview_kuis/' . $k->id) ?>" target="_blank" class="btn btn-sm btn-info text-white rounded-pill fw-bold px-2 py-1 btn-action-quiz" style="font-size: 0.65rem;" title="Preview Tampilan Siswa (Tab Baru)">
                                            <i class="bi bi-eye"></i> Preview
                                        </a>
                                        <a href="<?= base_url('akademik/lihat_hasil_kuis/' . $k->id) ?>" class="btn btn-sm btn-success text-white rounded-pill fw-bold px-2 py-1 btn-action-quiz" style="font-size: 0.65rem;" title="Cek Hasil & Reset Siswa">
                                            <i class="bi bi-clipboard-data"></i> Hasil
                                        </a>
                                        <a href="<?= base_url('kokurikuler/detail_kuis/' . $k->id) ?>" class="btn btn-sm btn-dark rounded-pill fw-bold px-2 py-1 btn-action-quiz" style="font-size: 0.65rem;" title="Kelola Bank Soal">
                                            <i class="bi bi-journal-plus"></i> Soal
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-2 py-1 btn-action-quiz edit-kuis-btn" style="font-size: 0.65rem;"
                                            data-id="<?= $k->id ?>"
                                            data-judul="<?= htmlspecialchars($k->judul, ENT_QUOTES) ?>"
                                            data-kategori="<?= htmlspecialchars($k->koku_kategori, ENT_QUOTES) ?>"
                                            data-durasi="<?= $k->durasi_menit ?>"
                                            data-limit-soal="<?= !empty($k->limit_soal) ? (int) $k->limit_soal : '' ?>"
                                            data-random-soal="<?= !isset($k->random_soal) || (int) $k->random_soal === 1 ? '1' : '0' ?>"
                                            data-random-opsi="<?= !empty($k->random_opsi) ? '1' : '0' ?>"
                                            data-mulai="<?= date('Y-m-d\TH:i', strtotime($k->waktu_mulai)) ?>"
                                            data-selesai="<?= date('Y-m-d\TH:i', strtotime($k->waktu_selesai)) ?>"
                                            data-token="<?= htmlspecialchars($k->token ?? '', ENT_QUOTES) ?>"
                                            data-rombel="<?= htmlspecialchars($k->koku_rombel ?? '', ENT_QUOTES) ?>"
                                            data-tampilkan-nilai="<?= !isset($k->tampilkan_nilai) || (int) $k->tampilkan_nilai === 1 ? '1' : '0' ?>" 
                                            data-require-izin="<?= !isset($k->require_guru_izin) || (int) $k->require_guru_izin === 1 ? '1' : '0' ?>" title="Edit Pengaturan Kuis">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <?php
                                        $peserta_aktif_count = (int) ($k->total_peserta ?? 0);
                                        $data_siswa_count = $peserta_aktif_count
                                            + (int) ($k->total_arsip ?? 0)
                                            + (int) ($k->total_remedial ?? 0);
                                        $has_student_data = $data_siswa_count > 0;
                                        $delete_title = $has_student_data
                                            ? 'Tidak dapat dihapus: sudah ada data pengerjaan siswa'
                                            : 'Hapus Kuis';
                                        ?>
                                        <a href="<?= base_url('kokurikuler/delete_quiz/' . $k->id) ?>"
                                            class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2 py-1 btn-action-quiz js-delete-koku-quiz<?= $has_student_data ? ' opacity-75' : '' ?>"
                                            style="font-size: 0.65rem;"
                                            data-has-data="<?= $has_student_data ? '1' : '0' ?>"
                                            data-peserta="<?= $peserta_aktif_count > 0 ? $peserta_aktif_count : $data_siswa_count ?>"
                                            data-judul="<?= htmlspecialchars($k->judul, ENT_QUOTES) ?>"
                                            title="<?= $delete_title ?>">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Kuis -->
<div class="modal fade" id="modalTambahKuis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <form action="<?= base_url('kokurikuler/simpan_quiz') ?>" method="post">
                <input type="hidden" name="id" id="form-kuis-id">
                <div class="modal-header border-0 p-4 bg-warning text-dark" style="border-radius: 24px 24px 0 0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-50 rounded-3 p-2 me-3">
                            <i class="bi bi-lightning-charge-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Buat / Edit Quiz Ko-Kurikuler</h5>
                            <small class="opacity-75">Ujian serentak 1 angkatan</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- Kolom Kiri: Informasi Kuis & Pengaturan Soal -->
                        <div class="col-md-6 border-end-md">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kategori Quiz</label>
                                <select name="koku_kategori" id="form-kuis-kategori" class="form-select border-0 bg-light py-2 rounded-3" required>
                                    <option value="Numerasi">Numerasi</option>
                                    <option value="Literasi">Literasi</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Judul Quiz</label>
                                <input type="text" name="judul" id="form-kuis-judul" class="form-control border-0 bg-light py-2 rounded-3" required placeholder="Contoh: Ujian Numerasi Akhir Semester">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Durasi (Mnt)</label>
                                    <input type="number" name="durasi_menit" id="form-kuis-durasi" class="form-control border-0 bg-light py-2 rounded-3" required value="45">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Soal Tampil</label>
                                    <input type="number" name="limit_soal" id="form-kuis-limit-soal" class="form-control border-0 bg-light py-2 rounded-3" min="1" placeholder="Semua">
                                    <small class="text-muted d-block mt-1" style="font-size: 0.65rem;">Kosongkan = tampilkan semua.</small>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="form-check form-switch bg-light p-2 px-3 rounded-3">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" name="random_soal" value="1" id="form-kuis-random-soal" checked>
                                    <label class="form-check-label fw-semibold text-dark small" for="form-kuis-random-soal">
                                        Acak soal per siswa
                                    </label>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="form-check form-switch bg-light p-2 px-3 rounded-3">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" name="random_opsi" value="1" id="form-kuis-random-opsi">
                                    <label class="form-check-label fw-semibold text-dark small" for="form-kuis-random-opsi">
                                        Acak pilihan jawaban (A–E)
                                    </label>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="form-check form-switch bg-light p-2 px-3 rounded-3">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" name="tampilkan_nilai" value="1" id="form-kuis-tampilkan-nilai" checked>
                                    <label class="form-check-label fw-semibold text-dark small" for="form-kuis-tampilkan-nilai">
                                        <i class="bi bi-eye me-1"></i>Tampilkan nilai ke siswa
                                    </label>
                                </div>
                            </div>
                            <div class="mb-0">
                                <div class="form-check form-switch bg-light p-2 px-3 rounded-3">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" name="require_guru_izin" value="1" id="form-kuis-require-izin">
                                    <label class="form-check-label fw-semibold text-dark small" for="form-kuis-require-izin">
                                        <i class="bi bi-shield-lock me-1 text-warning"></i>Butuh Izin Guru (Jika Dibanned)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Jadwal, Token & Kelas Rombel -->
                        <div class="col-md-6">
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Waktu Mulai</label>
                                    <input type="datetime-local" name="waktu_mulai" id="form-kuis-mulai" class="form-control border-0 bg-light py-2 rounded-3" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small text-muted text-uppercase">Waktu Berakhir</label>
                                    <input type="datetime-local" name="waktu_selesai" id="form-kuis-selesai" class="form-control border-0 bg-light py-2 rounded-3" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted text-uppercase">Token Kuis (Opsional)</label>
                                <input type="text" name="token" id="form-kuis-token" class="form-control border-0 bg-light py-2 rounded-3" placeholder="Masukkan token jika diperlukan">
                            </div>
                            <div class="mb-0">
                                <label class="form-label fw-bold small text-muted text-uppercase">Kelas yang Diizinkan</label>
                                <select name="koku_rombel[]" id="form-kuis-rombel" class="form-select border-0 bg-light py-2 rounded-3" multiple style="height: 145px;" required>
                                    <?php foreach ($rombel_list as $r): ?>
                                        <option value="<?= $r->rombel_id ?>"><?= htmlspecialchars($r->rombel_nama) ?> - Kelas <?= $r->kelas ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">Tahan Ctrl / Cmd untuk memilih beberapa kelas.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light d-flex justify-content-end gap-2" style="border-radius: 0 0 24px 24px;">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-save2-fill me-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const editBtns = document.querySelectorAll('.edit-kuis-btn');
        const modalEl = document.getElementById('modalTambahKuis');
        const modal = new bootstrap.Modal(modalEl);

        editBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                document.getElementById('form-kuis-id').value = this.getAttribute('data-id');
                document.getElementById('form-kuis-judul').value = this.getAttribute('data-judul');
                document.getElementById('form-kuis-kategori').value = this.getAttribute('data-kategori');
                document.getElementById('form-kuis-durasi').value = this.getAttribute('data-durasi');
                document.getElementById('form-kuis-limit-soal').value = this.getAttribute('data-limit-soal') || '';
                document.getElementById('form-kuis-random-soal').checked = this.getAttribute('data-random-soal') !== '0';
                document.getElementById('form-kuis-random-opsi').checked = this.getAttribute('data-random-opsi') === '1';
                document.getElementById('form-kuis-tampilkan-nilai').checked = this.getAttribute('data-tampilkan-nilai') !== '0';
                document.getElementById('form-kuis-require-izin').checked = this.getAttribute('data-require-izin') !== '0';
                document.getElementById('form-kuis-mulai').value = this.getAttribute('data-mulai');
                document.getElementById('form-kuis-selesai').value = this.getAttribute('data-selesai');
                document.getElementById('form-kuis-token').value = this.getAttribute('data-token') || '';
                
                // Set multiple select
                const kokuRombelStr = this.getAttribute('data-rombel') || '';
                const selectedRombels = kokuRombelStr.split(',');
                const rombelSelect = document.getElementById('form-kuis-rombel');
                for (let i = 0; i < rombelSelect.options.length; i++) {
                    rombelSelect.options[i].selected = selectedRombels.includes(rombelSelect.options[i].value);
                }

                modal.show();
            });
        });
        
        modalEl.addEventListener('hidden.bs.modal', function () {
            document.getElementById('form-kuis-id').value = '';
            document.getElementById('form-kuis-judul').value = '';
            document.getElementById('form-kuis-kategori').value = 'Numerasi';
            document.getElementById('form-kuis-durasi').value = '45';
            document.getElementById('form-kuis-limit-soal').value = '';
            document.getElementById('form-kuis-random-soal').checked = true;
            document.getElementById('form-kuis-random-opsi').checked = false;
            document.getElementById('form-kuis-tampilkan-nilai').checked = true;
            document.getElementById('form-kuis-require-izin').checked = false;
            document.getElementById('form-kuis-mulai').value = '';
            document.getElementById('form-kuis-selesai').value = '';
            document.getElementById('form-kuis-token').value = '';
            
            const rombelSelect = document.getElementById('form-kuis-rombel');
            for (let i = 0; i < rombelSelect.options.length; i++) {
                rombelSelect.options[i].selected = false;
            }
        });

        document.querySelectorAll('.js-delete-koku-quiz').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const hasData = link.dataset.hasData === '1';
                const peserta = parseInt(link.dataset.peserta || '0', 10);
                const judul = link.dataset.judul || 'kuis ini';
                const targetUrl = link.getAttribute('href');

                if (hasData) {
                    const msg = 'Kuis "' + judul + '" tidak dapat dihapus karena sudah terdapat isi data pengerjaan/hasil kuis siswa' + (peserta > 0 ? ' (' + peserta + ' data siswa).' : '.');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kuis Tidak Dapat Dihapus',
                            text: msg,
                            confirmButtonColor: '#ef4444',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        alert(msg);
                    }
                    return;
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hapus Kuis?',
                        text: 'Hapus kuis "' + judul + '" secara permanen?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            window.location.href = targetUrl;
                        }
                    });
                } else if (confirm('Hapus kuis ini secara permanen?')) {
                    window.location.href = targetUrl;
                }
            });
        });
    });
</script>
