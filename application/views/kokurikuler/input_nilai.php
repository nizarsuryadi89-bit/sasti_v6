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

    .btn-premium {
        border-radius: 12px;
        padding: 0.6rem 1.25rem;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .table-jurnal th, .table-jurnal td {
        vertical-align: middle;
        white-space: nowrap;
    }
    .check-circle {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        cursor: pointer;
        display: inline-block;
        transition: all 0.2s;
        background-color: white;
    }
    .check-circle.filled {
        background-color: #3b82f6;
        border-color: #3b82f6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .sticky-col {
        position: sticky;
        left: 0;
        background-color: white !important;
        z-index: 10;
        width: 50px;
        min-width: 50px;
        max-width: 50px;
    }
    thead th.sticky-col {
        z-index: 30;
    }
    .sticky-col-2 {
        position: sticky;
        left: 50px;
        background-color: white !important;
        z-index: 10;
        width: 220px;
        min-width: 220px;
        max-width: 220px;
        box-shadow: 3px 0 5px rgba(0,0,0,0.04);
    }
    thead th.sticky-col-2 {
        z-index: 30;
    }

    @media (max-width: 768px) {
        .sticky-col-2 {
            width: 140px;
            min-width: 140px;
            max-width: 140px;
        }
        /* Make NIM text smaller or hidden on mobile to save space */
        .sticky-col-2 .extra-small {
            font-size: 0.65rem;
        }
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php $this->load->view('components/header', [
    'title' => 'Input Deskripsi Penilaian: ' . htmlspecialchars($rombel->rombel_nama) . ' 🚀',
    'subtitle' => '',
    'actions' => ''
]); ?>

    <!-- Penilaian Form Workspace -->
    <div class="p-card table-premium shadow-sm p-4" style="border-top: 4px solid var(--p-primary);">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h5 class="fw-bold mb-1 text-dark">Jurnal Mingguan Pembelajaran</h5>
                <p class="text-muted small mb-0">Klik bulatan untuk menandai kelulusan pada tiap minggu (Otomatis Tersimpan).</p>
            </div>
        </div>

        <div class="table-responsive" style="max-height: 600px;">
            <table class="table table-bordered table-jurnal align-middle" style="width: 100%;">
                <thead class="table-light" style="position: sticky; top: 0; z-index: 20;">
                    <tr>
                        <th rowspan="3" class="text-center sticky-col border-bottom-0" style="border-right: none;">#</th>
                        <th rowspan="3" class="sticky-col-2 border-bottom-0">Nama Siswa</th>
                        <th rowspan="3" class="text-center border-bottom-0" style="width: 80px; min-width: 80px; border-right: 2px solid #e2e8f0;">L/P</th>
                        <th colspan="40" class="text-center border-bottom-0 d-none d-md-table-cell">Minggu ke</th>
                    </tr>
                    <tr>
                        <?php for($i=1; $i<=20; $i++): ?>
                            <th colspan="2" class="text-center border-start border-end border-bottom-0 d-none d-md-table-cell" style="background-color: #f1f5f9;"><?= $i ?></th>
                        <?php endfor; ?>
                    </tr>
                    <tr>
                        <?php for($i=1; $i<=20; $i++): ?>
                            <th class="text-center d-none d-md-table-cell" style="font-size: 0.65rem; color: #4f46e5; border-top: none;">Literasi</th>
                            <th class="text-center d-none d-md-table-cell" style="font-size: 0.65rem; color: #f59e0b; border-right: 2px solid #e2e8f0; border-top: none;">Numerasi</th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($students as $s): 
                        $j_data = isset($jurnal_mingguan[$s->nim]) ? $jurnal_mingguan[$s->nim] : [];
                    ?>
                    <tr>
                        <td class="text-center fw-bold text-muted sticky-col border-end-0"><?= $no++ ?></td>
                        <td class="sticky-col-2" style="cursor: pointer;" onclick="openStudentOffcanvas('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>')">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-semibold text-primary d-block" style="text-decoration: underline; text-underline-offset: 3px;"><?= htmlspecialchars($s->nama) ?></span>
                                    <small class="text-muted extra-small">NIM: <?= htmlspecialchars($s->nim) ?></small>
                                </div>
                                <i class="bi bi-chevron-right text-muted d-md-none"></i>
                            </div>
                        </td>
                        <td class="text-center bg-white" style="border-right: 2px solid #e2e8f0;">
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-1" style="font-size: 0.65rem;">
                                <?= strtoupper($s->jenis_kelamin ?? '') ?>
                            </span>
                        </td>
                        <?php for($i=1; $i<=20; $i++): 
                            $lit_text = isset($j_data[$i]) ? $j_data[$i]->literasi : '';
                            $num_text = isset($j_data[$i]) ? $j_data[$i]->numerasi : '';
                            
                            $lit_class = !empty($lit_text) ? 'filled' : '';
                            $num_class = !empty($num_text) ? 'filled' : '';
                        ?>
                            <td class="text-center d-none d-md-table-cell">
                                <?php 
                                    $lit_diag = json_decode($lit_text, true);
                                    $is_lit_filled = !empty($lit_diag['kelancaran']) && !empty($lit_diag['pemahaman']) && !empty($lit_diag['menyalin']);
                                    $lit_star_color = '#cbd5e1';
                                    $lit_star_bg = 'white';
                                    $lit_star_icon = '';
                                    if ($is_lit_filled) {
                                        $lit_skor = isset($lit_diag['skor_akhir']) ? (float)$lit_diag['skor_akhir'] : 0;
                                        if ($lit_skor >= 85) {
                                            $lit_star_color = '#10b981';
                                            $lit_star_bg = '#d1fae5';
                                        } else if ($lit_skor >= 70) {
                                            $lit_star_color = '#f59e0b';
                                            $lit_star_bg = '#fffbeb';
                                        } else {
                                            $lit_star_color = '#ef4444';
                                            $lit_star_bg = '#fee2e2';
                                        }
                                        $lit_star_icon = '<i class="bi bi-star-fill"></i>';
                                    }
                                ?>
                                    <div id="btn-literasi-<?= $s->nim ?>-<?= $i ?>" data-minggu="<?= $i ?>" class="check-circle btn-star-literasi-<?= $s->nim ?> <?= $is_lit_filled ? 'filled' : '' ?> d-inline-flex align-items-center justify-content-center" 
                                         data-text="<?= htmlspecialchars($lit_text) ?>" 
                                         style="border-color: <?= $lit_star_color ?>; color: <?= $lit_star_color ?>; background-color: <?= $lit_star_bg ?>;"
                                         onclick="openLiterasiModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>', <?= $i ?>)">
                                         <?= $lit_star_icon ?>
                                    </div>
                            </td>
                            <td class="text-center d-none d-md-table-cell" style="border-right: 2px solid #e2e8f0;">
                                <?php 
                                        $num_diag = json_decode($num_text, true);
                                        $is_num_filled = false;
                                        $num_star_color = '#cbd5e1';
                                        $num_star_bg = 'white';
                                        $num_star_icon = '';
                                        
                                        if (!empty($num_diag['perkalian'])) {
                                            $fCount = 0;
                                            $lCount = 0;
                                            foreach($num_diag['perkalian'] as $p) {
                                                if (!empty($p['val'])) {
                                                    $fCount++;
                                                    if ($p['val'] == 'L') $lCount++;
                                                }
                                            }
                                            if ($fCount >= 8) {
                                                $is_num_filled = true;
                                                if ($lCount >= 7) {
                                                    $num_star_color = '#10b981';
                                                    $num_star_bg = '#d1fae5';
                                                } else if ($lCount >= 4) {
                                                    $num_star_color = '#f59e0b';
                                                    $num_star_bg = '#fffbeb';
                                                } else {
                                                    $num_star_color = '#ef4444';
                                                    $num_star_bg = '#fee2e2';
                                                }
                                                $num_star_icon = '<i class="bi bi-star-fill"></i>';
                                            }
                                        }
                                ?>
                                    <div id="btn-numerasi-<?= $s->nim ?>-<?= $i ?>" data-minggu="<?= $i ?>" class="check-circle btn-star-numerasi-<?= $s->nim ?> <?= $is_num_filled ? 'filled' : '' ?> d-inline-flex align-items-center justify-content-center" 
                                         data-text="<?= htmlspecialchars($num_text) ?>" 
                                         style="border-color: <?= $num_star_color ?>; color: <?= $num_star_color ?>; background-color: <?= $num_star_bg ?>;"
                                         onclick="openNumerasiModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>', <?= $i ?>)">
                                         <?= $num_star_icon ?>
                                    </div>
                            </td>
                        <?php endfor; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function openJurnalModal(nim, nama, minggu, type) {
        let btn = $('#btn-' + type + '-' + nim + '-' + minggu);
        let rawText = btn.attr('data-text') || '';
        
        if (type === 'literasi') {
            openLiterasiModal(nim, nama, minggu, rawText);
        } else if (type === 'numerasi') {
            openNumerasiModal(nim, nama, minggu, rawText);
        }
    }

    
    function calcNum() {
        let lancarCount = 0;
        let filledCount = 0;
        for (let i = 2; i <= 9; i++) {
            let val = $('input[name="num_'+i+'"]:checked').val();
            if (val) filledCount++;
            if (val === 'L') lancarCount++;
        }
        
        let rekap = '';
        if (filledCount === 8) {
            if (lancarCount >= 7) rekap = 'Tuntas (Minimal 7 Lancar)';
            else if (lancarCount >= 4) rekap = 'Perlu Penguatan';
            else rekap = 'Perlu Pendampingan';
        }
        $('#numRekapHasil').val(rekap);
    }



    function saveJurnalModal() {
        let nim = $('#jurnalModalNim').val();
        let minggu = $('#jurnalModalMinggu').val();
        let type = $('#jurnalModalType').val();
        let rombel_id = '<?= $rombel->rombel_id ?>';
        let btn = $('#btn-' + type + '-' + nim + '-' + minggu);
        
        let text = '';
        if (type === 'literasi' && (minggu == 1 || minggu == 2)) {
            let diagData = {
                paragraf: $('#diagParagraf').val(),
                kelancaran: $('#diagKelancaran').val(),
                pemahaman: $('#diagPemahaman').val(),
                menyalin: $('#diagMenyalin').val(),
                skor_akhir: $('#diagSkorAkhir').val(),
                penguji: $('#diagPenguji').val()
            };
            if(diagData.kelancaran || diagData.pemahaman || diagData.menyalin) {
                text = JSON.stringify(diagData);
            }
        } else if (type === 'numerasi' && (minggu == 1 || minggu == 2)) {
            let numData = { perkalian: {}, catatan: $('#numCatatanGuru').val(), rekap: $('#numRekapHasil').val() };
            let hasData = false;
            for (let i = 2; i <= 9; i++) {
                let val = $('input[name="num_'+i+'"]:checked').val();
                let ket = $('#ket_num_'+i).val();
                if (val || ket) hasData = true;
                numData.perkalian[i] = { val: val, ket: ket };
            }
            if (hasData) {
                text = JSON.stringify(numData);
            }
        } else {
            text = $('#jurnalModalText').val();
        }
        
        let saveBtn = $('#btnSaveJurnalModal');
        let oldBtnText = saveBtn.html();
        saveBtn.html('<span class="spinner-border spinner-border-sm"></span> Menyimpan...').prop('disabled', true);
        
        $.post('<?= base_url("kokurikuler/ajax_simpan_jurnal_mingguan") ?>', {
            nim: nim,
            rombel_id: rombel_id,
            minggu_ke: minggu,
            type: type,
            value: text
        }, function(response) {
            saveBtn.html(oldBtnText).prop('disabled', false);
            let res = JSON.parse(response);
            if (res.status === 'success') {
                btn.attr('data-text', text);
                
                let oc_btn = $('#oc-btn-' + type + '-' + nim + '-' + minggu);
                
                if (text.trim() !== '') {
                    btn.addClass('filled').html('<i class="bi bi-check text-white fw-bold"></i>');
                    if(oc_btn.length) oc_btn.addClass('filled').html('<i class="bi bi-check text-white fw-bold"></i>');
                } else {
                    btn.removeClass('filled').html('');
                    if(oc_btn.length) oc_btn.removeClass('filled').html('');
                }
                
                // Update JS Object so next time offcanvas opens it uses latest data
                if (typeof jurnalData !== 'undefined') {
                    if (!jurnalData[nim]) jurnalData[nim] = {};
                    if (!jurnalData[nim][minggu]) jurnalData[nim][minggu] = {};
                    jurnalData[nim][minggu][type] = text;
                }

                bootstrap.Modal.getInstance(document.getElementById('jurnalModal')).hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Tersimpan!',
                    text: 'Jurnal berhasil disimpan.',
                    timer: 1500,
                    showConfirmButton: false,
                    background: '#ffffff',
                    customClass: { popup: 'rounded-4' }
                });
            } else {
                Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan data.', 'error');
            }
        });
    }
</script>

<!-- Jurnal Modal -->
<div class="modal fade" id="jurnalModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white;">
                <h5 class="modal-title fw-bold" id="jurnalModalLabel">Input Jurnal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <span class="text-muted small">Siswa:</span>
                    <strong id="jurnalModalSiswa" class="d-block fs-5"></strong>
                </div>
                
                <div id="jurnalStandardForm">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Jurnal</label>
                        <textarea id="jurnalModalText" class="form-control" rows="5" placeholder="Ketik laporan jurnal di sini..."></textarea>
                    </div>
                </div>

                
                <div id="jurnalNumerasiForm" style="display: none;">
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle text-center text-nowrap" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Perkalian</th>
                                    <th>Lancar<br>(✓)</th>
                                    <th>Cukup<br>(✓)</th>
                                    <th>Belum<br>(✓)</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php for ($i = 2; $i <= 9; $i++): ?>
                                <tr>
                                    <td><?= $i - 1 ?></td>
                                    <td class="text-start">Perkalian <?= $i ?></td>
                                    <td><input class="form-check-input num-check" type="radio" name="num_<?= $i ?>" value="L" onchange="calcNum()"></td>
                                    <td><input class="form-check-input num-check" type="radio" name="num_<?= $i ?>" value="C" onchange="calcNum()"></td>
                                    <td><input class="form-check-input num-check" type="radio" name="num_<?= $i ?>" value="B" onchange="calcNum()"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="ket_num_<?= $i ?>"></td>
                                </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Rekap Hasil</label>
                        <input type="text" id="numRekapHasil" class="form-control bg-light" readonly>
                        <small class="text-muted" style="font-size: 0.75rem;">Tuntas jika minimal 7 dari 8 perkalian kategori Lancar.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Catatan Guru</label>
                        <textarea id="numCatatanGuru" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <input type="hidden" id="jurnalModalNim">
                <input type="hidden" id="jurnalModalMinggu">
                <input type="hidden" id="jurnalModalType">
            </div>
            <div class="modal-footer bg-light border-0" style="border-radius: 0 0 20px 20px;">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btnSaveJurnalModal" class="btn btn-primary rounded-pill px-4" onclick="saveJurnalModal()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('kokurikuler/numerasi_modal_partial'); ?>
<?php $this->load->view('kokurikuler/literasi_modal_partial'); ?>

<!-- Student Offcanvas -->
<div class="offcanvas offcanvas-bottom rounded-top-4" tabindex="-1" id="studentOffcanvas" style="height: 85vh;">
    <div class="offcanvas-header bg-light border-bottom">
        <div>
            <h5 class="offcanvas-title fw-bold text-dark mb-1" id="offcanvasSiswaNama">Nama Siswa</h5>
            <small class="text-muted" id="offcanvasSiswaNim">NIM</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0" id="offcanvasJurnalBody" style="background-color: #f8fafc;">
        <!-- Filled by JS -->
    </div>
</div>

<script>
    const jurnalData = <?= json_encode($jurnal_mingguan) ?>;
    const hafalanStatus = <?= json_encode($hafalan_status) ?>;

    function openStudentOffcanvas(nim, nama) {
        $('#offcanvasSiswaNama').text(nama);
        $('#offcanvasSiswaNim').text('NIM: ' + nim);
        
        let html = '';
        let studentJurnal = jurnalData[nim] || {};
        
        for (let i = 1; i <= 20; i++) {
            let lit_text = (studentJurnal[i] && studentJurnal[i].literasi) ? studentJurnal[i].literasi : '';
            let num_text = (studentJurnal[i] && studentJurnal[i].numerasi) ? studentJurnal[i].numerasi : '';
            
            let lit_class = lit_text ? 'filled' : '';
            let num_class = num_text ? 'filled' : '';
            
            let safeNama = nama.replace(/'/g, "\\'");
            
            let lit_btn = '';
            let is_lit_filled = false;
            let lit_star_color = '#cbd5e1';
            let lit_star_bg = 'white';
            let lit_star_icon = '';
            try {
                if(lit_text && lit_text.startsWith('{')) {
                    let litData = JSON.parse(lit_text);
                    if (litData.kelancaran && litData.pemahaman && litData.menyalin) {
                        is_lit_filled = true;
                        let skor = parseFloat(litData.skor_akhir) || 0;
                        if (skor >= 85) {
                            lit_star_color = '#10b981';
                            lit_star_bg = '#d1fae5';
                        } else if (skor >= 70) {
                            lit_star_color = '#f59e0b';
                            lit_star_bg = '#fffbeb';
                        } else {
                            lit_star_color = '#ef4444';
                            lit_star_bg = '#fee2e2';
                        }
                        lit_star_icon = '<i class="bi bi-star-fill"></i>';
                    }
                }
            } catch(e) {}
            
            if (is_lit_filled) {
                lit_btn = `<div id="oc-btn-literasi-${nim}-${i}" class="check-circle btn-star-literasi-${nim} filled d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: ${lit_star_color}; color: ${lit_star_color}; background-color: ${lit_star_bg};" onclick="openLiterasiModal('${nim}', '${safeNama}', ${i})">${lit_star_icon}</div>`;
            } else {
                lit_btn = `<div id="oc-btn-literasi-${nim}-${i}" class="check-circle btn-star-literasi-${nim} d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: #cbd5e1; background-color: white;" onclick="openLiterasiModal('${nim}', '${safeNama}', ${i})"></div>`;
            }
            
            let num_btn = '';
            let is_num_filled = false;
            let num_star_color = '#cbd5e1';
            let num_star_bg = 'white';
            let num_star_icon = '';
            try {
                if(num_text && num_text.startsWith('{')) {
                    let numData = JSON.parse(num_text);
                    if (numData.perkalian) {
                        let fCount = 0, lCount = 0;
                        for (let p in numData.perkalian) {
                            if (numData.perkalian[p].val) {
                                fCount++;
                                if(numData.perkalian[p].val === 'L') lCount++;
                            }
                        }
                        if (fCount >= 8) {
                            is_num_filled = true;
                            if (lCount >= 7) {
                                num_star_color = '#10b981';
                                num_star_bg = '#d1fae5';
                            } else if (lCount >= 4) {
                                num_star_color = '#f59e0b';
                                num_star_bg = '#fffbeb';
                            } else {
                                num_star_color = '#ef4444';
                                num_star_bg = '#fee2e2';
                            }
                            num_star_icon = '<i class="bi bi-star-fill"></i>';
                        }
                    }
                }
            } catch(e) {}
            
            if (is_num_filled) {
                num_btn = `<div id="oc-btn-numerasi-${nim}-${i}" class="check-circle btn-star-numerasi-${nim} filled d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: ${num_star_color}; color: ${num_star_color}; background-color: ${num_star_bg};" onclick="openNumerasiModal('${nim}', '${safeNama}', ${i})">${num_star_icon}</div>`;
            } else {
                num_btn = `<div id="oc-btn-numerasi-${nim}-${i}" class="check-circle btn-star-numerasi-${nim} d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: #cbd5e1; background-color: white;" onclick="openNumerasiModal('${nim}', '${safeNama}', ${i})"></div>`;
            }
            
            html += `
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-white">
                <div>
                    <strong class="text-dark d-block mb-1">Minggu ${i}</strong>
                </div>
                <div class="d-flex gap-4">
                    <div class="text-center">
                        <small class="d-block text-muted mb-2" style="font-size: 0.7rem; font-weight: 600;">LITERASI</small>
                        ${lit_btn}
                    </div>
                    <div class="text-center">
                        <small class="d-block text-muted mb-2" style="font-size: 0.7rem; font-weight: 600;">NUMERASI</small>
                        ${num_btn}
                    </div>
                </div>
            </div>`;
        }
        $('#offcanvasJurnalBody').html(html);
        
        let offcanvas = new bootstrap.Offcanvas(document.getElementById('studentOffcanvas'));
        offcanvas.show();
    }
</script>
