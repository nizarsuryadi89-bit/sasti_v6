<style>
@media (max-width: 768px) {
    .table-modern th, .table-modern td {
        font-size: 0.75rem !important;
        padding: 0.5rem 0.25rem !important;
    }
    .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0.1em;
    }
    .badge {
        font-size: 0.65rem !important;
        width: 24px !important;
        padding: 0.35em 0.4em !important;
    }
    .form-control-sm {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    .gap-3 {
        gap: 0.5rem !important;
    }
}
</style>

<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<?php $semester_selected = isset($semester_selected) ? $semester_selected : ($info['semester'] ?? 'Ganjil'); ?>
<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    $sem_actions = '<div class="btn-group btn-group-sm shadow-sm rounded-pill overflow-hidden">
        <a href="' . base_url('akademik/proses_absen/' . $info['id'] . '?semester=Ganjil') . '" class="btn ' . ($semester_selected === 'Ganjil' ? 'btn-warning text-dark fw-bold' : 'btn-outline-light') . ' px-3">Ganjil</a>
        <a href="' . base_url('akademik/proses_absen/' . $info['id'] . '?semester=Genap') . '" class="btn ' . ($semester_selected === 'Genap' ? 'btn-success text-white fw-bold' : 'btn-outline-light') . ' px-3">Genap</a>
    </div>';
    $this->load->view('components/header', [
        'title' => 'Proses Absensi (Semester ' . htmlspecialchars($semester_selected) . '): ' . $info['mapel'],
        'subtitle' => '<i class="bi bi-people me-1"></i> ' . $info['rombel'] . ' &nbsp;|&nbsp; <i class="bi bi-calendar-event me-1"></i> ' . $info['hari'] . ', ' . $info['jam'] . ' &nbsp;|&nbsp; ' . date('d F Y', strtotime($info['tanggal'])) . ' &nbsp;|&nbsp; Guru: ' . $info['guru'],
        'actions' => $sem_actions
    ]);
    ?>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="<?= base_url('akademik/simpan_proses_absen') ?>" method="post" id="formAbsen">
                        <input type="hidden" name="jadwal_id" value="<?= $info['id'] ?>">
                        <input type="hidden" name="mapel_id" value="<?= $info['mapel_id'] ?>">
                        <input type="hidden" name="rombel_id" value="<?= $info['rombel_id'] ?>">
                        <input type="hidden" name="semester" value="<?= htmlspecialchars($semester_selected) ?>">
                        <!-- Tanggal is now visible below -->

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold small">Pertemuan Ke-</label>
                                <input type="number" name="pertemuan_ke" id="input_pertemuan" class="form-control"
                                    required min="1"
                                    value="<?= isset($info['next_meeting']) ? $info['next_meeting'] : 1 ?>">
                                <small class="text-muted" style="font-size: 0.75rem;">*Ganti untuk edit</small>
                            </div>
                            <script>
                                document.getElementById('input_pertemuan').addEventListener('change', function () {
                                    let val = this.value;
                                    let currentUrl = new URL(window.location.href);
                                    currentUrl.searchParams.set('p', val);
                                    window.location.href = currentUrl.toString();
                                });
                            </script>
                            <div class="col-md-9">
                                <label class="form-label fw-bold small">Tanggal KBM</label>
                                <input type="date" name="tanggal" class="form-control" required
                                    value="<?= isset($info['tanggal']) ? $info['tanggal'] : date('Y-m-d') ?>">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle table-modern">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">NIS/NIM</th>
                                        <th width="30%">Nama Siswa</th>
                                        <th width="10%" class="text-center">Kelengkapan</th>
                                        <th width="30%" class="text-center">
                                            Kehadiran
                                            <button type="button" class="btn btn-sm btn-outline-success ms-2 py-0"
                                                onclick="setAllHadir()">
                                                <small>Semua Hadir</small>
                                            </button>
                                        </th>
                                        <th width="15%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($students as $s): ?>
                                        <tr>
                                            <td>
                                                <?= $no++ ?>
                                            </td>
                                            <td>
                                                <?= $s->nim ?>
                                            </td>
                                            <td class="fw-medium nama-siswa-row">
                                                <div class="d-flex align-items-center">
                                                    <?php 
                                                    $foto_file = isset($s->foto) && $s->foto ? $s->foto : 'default.jpg';
                                                    $foto_url = file_exists(FCPATH . 'assets/foto_siswa/' . $foto_file) ? base_url('assets/foto_siswa/' . $foto_file) : base_url('assets/foto_siswa/default.png');
                                                    ?>
                                                    <img src="<?= $foto_url ?>" alt="Foto" class="rounded-circle me-3 border border-2 border-white shadow-sm" style="width: 40px; height: 40px; object-fit: cover; cursor: pointer;" onclick="showPhotoModal('<?= $foto_url ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>')">
                                                    <div class="student-name">
                                                        <?= htmlspecialchars($s->nama) ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-3">
                                                    <!-- Hadir -->
                                                    <div class="form-check">
                                                        <input class="form-check-input radio-hadir radio-status" type="radio"
                                                            name="status[<?= $s->nim ?>]" id="h_<?= $s->nim ?>"
                                                            value="Hadir" <?= ($s->status_absen == 'Hadir' || $s->status_absen == null) ? 'checked' : '' ?>>
                                                        <label class="form-check-label badge bg-success text-white"
                                                            for="h_<?= $s->nim ?>"
                                                            style="cursor: pointer; width: 30px;">H</label>
                                                    </div>
                                                    <!-- Sakit -->
                                                    <div class="form-check">
                                                        <input class="form-check-input radio-status" type="radio"
                                                            name="status[<?= $s->nim ?>]" id="s_<?= $s->nim ?>"
                                                            value="Sakit" <?= ($s->status_absen == 'Sakit') ? 'checked' : '' ?>>
                                                        <label class="form-check-label badge bg-info text-white"
                                                            for="s_<?= $s->nim ?>"
                                                            style="cursor: pointer; width: 30px;">S</label>
                                                    </div>
                                                    <!-- Izin -->
                                                    <div class="form-check">
                                                        <input class="form-check-input radio-status" type="radio"
                                                            name="status[<?= $s->nim ?>]" id="i_<?= $s->nim ?>" value="Izin"
                                                            <?= ($s->status_absen == 'Izin') ? 'checked' : '' ?>>
                                                        <label class="form-check-label badge bg-warning text-white"
                                                            for="i_<?= $s->nim ?>"
                                                            style="cursor: pointer; width: 30px;">I</label>
                                                    </div>
                                                    <!-- Alpha -->
                                                    <div class="form-check">
                                                        <input class="form-check-input radio-status" type="radio"
                                                            name="status[<?= $s->nim ?>]" id="a_<?= $s->nim ?>"
                                                            value="Alpha" <?= ($s->status_absen == 'Alpha') ? 'checked' : '' ?>>
                                                        <label class="form-check-label badge bg-danger text-white"
                                                            for="a_<?= $s->nim ?>"
                                                            style="cursor: pointer; width: 30px;">A</label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="keterangan[<?= $s->nim ?>]" value="<?= $s->keterangan ?>"
                                                    placeholder="Ket.">
                                            </td>
                                            <td class="text-center">
                                                <?php if (isset($recorded_kelengkapan) && in_array($s->nim, $recorded_kelengkapan)): ?>
                                                    <button type="button" class="btn btn-sm btn-danger text-white py-0 px-2 rounded-pill"
                                                        onclick="openKelengkapanModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>')"
                                                        id="btn-kelengkapan-<?= $s->nim ?>"
                                                        title="Cek Kelengkapan">
                                                        <i class="bi bi-check2-circle"></i> <small>Dicatat</small>
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"
                                                        onclick="openKelengkapanModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>')"
                                                        id="btn-kelengkapan-<?= $s->nim ?>"
                                                        title="Cek Kelengkapan">
                                                        <i class="bi bi-search"></i> <small>Cek</small>
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end mt-4">
                             <a href="<?= base_url('akademik') ?>" class="btn btn-secondary me-2">Batal</a>
                            <button type="button" class="btn btn-primary" onclick="bukaModalJurnal()">
                                Lanjut ke Jurnal & Simpan <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function bukaModalJurnal() {
        let tbody = document.querySelector('tbody');
        let rows = tbody.querySelectorAll('tr');
        let absentList = document.getElementById('listSiswaTidakHadir');
        absentList.innerHTML = '';
        let absentCount = 0;

        rows.forEach(row => {
            let radios = row.querySelectorAll('.radio-status');
            let studentName = row.querySelector('.student-name').innerText.trim();
            let selectedStatus = 'Hadir';
            
            radios.forEach(r => {
                if(r.checked) {
                    selectedStatus = r.value;
                }
            });

            if(selectedStatus !== 'Hadir') {
                absentCount++;
                let badgeClass = 'bg-danger';
                if(selectedStatus === 'Sakit') badgeClass = 'bg-info';
                if(selectedStatus === 'Izin') badgeClass = 'bg-warning text-dark';
                
                absentList.innerHTML += `
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-transparent border-bottom">
                        ${studentName}
                        <span class="badge ${badgeClass} rounded-pill">${selectedStatus}</span>
                    </li>
                `;
            }
        });

        if(absentCount === 0) {
            absentList.innerHTML = `<li class="list-group-item text-center text-success fw-bold border-0"><i class="bi bi-check-circle me-2"></i> Semua Siswa Hadir</li>`;
        }

        let modal = new bootstrap.Modal(document.getElementById('modalJurnalAbsensi'));
        modal.show();
    }

    function submitFormAbsensi() {
        let materi = document.getElementById('input_jurnal_materi').value;
        if(materi.trim() === '') {
            alert('Jurnal Kegiatan / Materi wajib diisi!');
            return;
        }
        
        let hiddenInput = document.getElementById('hidden_materi');
        if(!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'materi';
            hiddenInput.id = 'hidden_materi';
            document.getElementById('formAbsen').appendChild(hiddenInput);
        }
        hiddenInput.value = materi;
        
        let btn = document.getElementById('btnSubmitAkhir');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
        btn.disabled = true;

        document.getElementById('formAbsen').submit();
    }

    function setAllHadir() {
        const radios = document.querySelectorAll('.radio-hadir');
        radios.forEach(radio => {
            radio.checked = true;
        });
    }

    // Modal Foto Zoom Logic
    function showPhotoModal(imgSrc, namaSiswa) {
        document.getElementById('zoomFotoSiswa').src = imgSrc;
        document.getElementById('zoomNamaSiswa').innerText = namaSiswa;
        let photoModal = new bootstrap.Modal(document.getElementById('modalFotoZoom'));
        photoModal.show();
    }

    // Modal Kelengkapan Logic
    function openKelengkapanModal(nim, nama) {
        $('#k_siswa_nama').text(nama);
        $('#k_siswa_nim').val(nim);
        
        // Reset checkboxes
        $('.k_checkbox').prop('checked', false);
        
        let modal = new bootstrap.Modal(document.getElementById('modalKelengkapan'));
        modal.show();
    }

    function simpanKelengkapan() {
        let nim = $('#k_siswa_nim').val();
        let tanggal = $('input[name="tanggal"]').val();
        
        let pelanggaran_ids = [];
        $('.k_checkbox:checked').each(function() {
            pelanggaran_ids.push($(this).val());
        });
        
        if (pelanggaran_ids.length === 0) {
            alert('Pilih minimal satu item yang tidak lengkap.');
            return;
        }

        let btnSubmit = $('#btnSimpanKelengkapan');
        let ogText = btnSubmit.html();
        btnSubmit.html('<span class="spinner-border spinner-border-sm"></span> Menyimpan...').prop('disabled', true);

        $.post('<?= base_url("akademik/ajax_simpan_pelanggaran_absen") ?>', {
            nim: nim,
            tanggal: tanggal,
            pelanggaran_ids: pelanggaran_ids
        }, function(response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
                // Ubah tombol di tabel jadi merah tanda sudah dicatat
                let rowBtn = $('#btn-kelengkapan-' + nim);
                rowBtn.removeClass('btn-outline-danger').addClass('btn-danger text-white').html('<i class="bi bi-check2-circle"></i> <small>Dicatat</small>');
                
                bootstrap.Modal.getInstance(document.getElementById('modalKelengkapan')).hide();
            } else {
                alert(res.message);
            }
        }).fail(function() {
            alert('Terjadi kesalahan koneksi.');
        }).always(function() {
            btnSubmit.html(ogText).prop('disabled', false);
        });
    }
</script>

<!-- Modal Kelengkapan -->
<div class="modal fade" id="modalKelengkapan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 16px;">
            <div class="modal-header bg-danger text-white" style="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                <h5 class="modal-title fw-bold"><i class="bi bi-clipboard-x me-2"></i>Cek Kelengkapan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="mb-3 text-center">
                    <span class="text-muted small">Siswa:</span><br>
                    <strong class="fs-5 text-dark" id="k_siswa_nama">Nama Siswa</strong>
                    <input type="hidden" id="k_siswa_nim">
                </div>
                <div class="bg-white p-3 rounded shadow-sm border border-danger border-opacity-25">
                    <p class="small text-danger fw-bold mb-2">Tandai kelengkapan yang TIDAK ADA / MELANGGAR:</p>
                    <div class="row">
                        <?php if(isset($list_pelanggaran) && !empty($list_pelanggaran)): ?>
                            <?php foreach($list_pelanggaran as $p): ?>
                                <div class="col-12 mb-2">
                                    <div class="form-check custom-checkbox">
                                        <input class="form-check-input k_checkbox" type="checkbox" value="<?= $p->pelanggaran_id ?>" id="p_<?= $p->pelanggaran_id ?>">
                                        <label class="form-check-label text-dark small" for="p_<?= $p->pelanggaran_id ?>">
                                            <?= $p->pelanggaran_nama ?>
                                        </label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12 text-muted small text-center py-2">
                                Data pelanggaran tidak ditemukan.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger rounded-pill px-4" id="btnSimpanKelengkapan" onclick="simpanKelengkapan()">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Zoom Foto -->
<div class="modal fade" id="modalFotoZoom" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow" style="border-radius: 16px; overflow: hidden; background: transparent;">
            <div class="modal-header border-0 bg-dark text-white py-2" style="border-radius: 16px 16px 0 0;">
                <h6 class="modal-title fw-bold mb-0 text-truncate" id="zoomNamaSiswa">Foto Siswa</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 text-center bg-white" style="border-radius: 0 0 16px 16px;">
                <img id="zoomFotoSiswa" src="" class="img-fluid" style="width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</div>

<!-- Modal Jurnal & Rekap Kehadiran -->
<div class="modal fade" id="modalJurnalAbsensi" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold"><i class="bi bi-journal-text me-2"></i>Jurnal & Rekap Kehadiran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light p-4">
                <div class="row">
                    <div class="col-md-5 mb-4 mb-md-0">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                            <div class="card-header bg-white border-bottom fw-bold text-danger">
                                <i class="bi bi-people me-2"></i>Siswa Tidak Hadir
                            </div>
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush" id="listSiswaTidakHadir" style="max-height: 250px; overflow-y: auto;">
                                    <!-- Populated by JS -->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
                            <div class="card-body">
                                <label class="form-label fw-bold text-primary mb-3">
                                    <i class="bi bi-pencil-square me-2"></i>Jurnal Kegiatan / Materi yang diajarkan
                                </label>
                                <textarea form="formAbsen" name="materi" id="input_jurnal_materi" class="form-control bg-light" rows="7" required placeholder="Contoh:&#10;1. Mengabsen siswa&#10;2. Menjelaskan Bab 2 tentang Ekosistem&#10;3. Memberikan tugas kelompok..."><?= isset($info['materi_today']) ? $info['materi_today'] : '' ?></textarea>
                                <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Data jurnal akan tersimpan bersamaan dengan data absensi kelas.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold" id="btnSubmitAkhir" onclick="submitFormAbsensi()">
                    <i class="bi bi-cloud-arrow-up me-2"></i>Simpan Permanen
                </button>
            </div>
        </div>
    </div>
</div>