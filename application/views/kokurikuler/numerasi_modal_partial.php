<!-- Numerasi Hafalan Modal -->
<div class="modal fade" id="numerasiModal" tabindex="-1" aria-labelledby="numerasiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border-bottom: 4px solid #f59e0b;">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="numerasiModalLabel">
                    <i class="bi bi-lightbulb text-warning"></i> INSTRUMEN MONITORING HAFALAN
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light" style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 20px 20px;">
                <div class="bg-white p-3 rounded-4 shadow-sm mb-4 border border-light-subtle d-flex justify-content-between">
                    <div>
                        <span class="text-muted small">Nama Siswa:</span><br>
                        <strong id="numSiswaNama" class="fs-5 text-dark">Nama Siswa</strong>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small">NIM:</span><br>
                        <strong id="numSiswaNim" class="text-dark">12345</strong>
                    </div>
                </div>

                <div class="table-responsive bg-white rounded-4 shadow-sm border border-light-subtle">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background: #1e293b; color: white;">
                            <tr>
                                <th class="text-center py-3" style="width: 50px;">No.</th>
                                <th class="py-3">Perkalian</th>
                                <th class="text-center py-3" style="width: 80px;">Lancar<br>(✓)</th>
                                <th class="text-center py-3" style="width: 80px;">Cukup<br>(✓)</th>
                                <th class="text-center py-3" style="width: 80px;">Belum<br>(✓)</th>
                                <th class="py-3">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody id="numerasiTableBody">
                            <!-- Rows will be injected here via JS -->
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 bg-white p-3 rounded-4 shadow-sm border border-light-subtle">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-bold text-dark small"><i class="bi bi-bar-chart-fill text-primary"></i> REKAP HASIL</label>
                            <input type="text" id="numRekapGlobal" class="form-control bg-light text-primary fw-bold" readonly>
                            <small class="text-muted" style="font-size: 0.75rem;">*Tuntas: Min. 7 Lancar | Penguatan: 4-6 Lancar</small>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label fw-bold text-dark small"><i class="bi bi-pencil-square text-success"></i> CATATAN GURU</label>
                            <textarea id="numCatatanGlobal" class="form-control" rows="2" placeholder="Tulis catatan..." onchange="saveCatatanGlobal()"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentNumNim = '';
    let currentNumMinggu = '';
    let currentNumRombelId = '<?= $rombel->rombel_id ?>';
    let numSaveTimeout = null;

    function openNumerasiModal(nim, nama, minggu) {
        currentNumNim = nim;
        currentNumMinggu = minggu;
        let rawText = $('#btn-numerasi-' + nim + '-' + minggu).attr('data-text') || '';
        $('#numSiswaNim').text(nim);
        $('#numSiswaNama').text(nama);
        $('#numerasiTableBody').html('<tr><td colspan="6" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>');
        
        let numerasiModal = new bootstrap.Modal(document.getElementById('numerasiModal'));
        numerasiModal.show();
        
        let numData = { perkalian: {}, catatan: '', rekap: '' };
        try {
            if(rawText && rawText.startsWith('{')) {
                numData = JSON.parse(rawText);
            }
        } catch(e) {}

        renderNumerasiTable(nim, numData.perkalian || {}, numData.catatan || '');
    }

    function renderNumerasiTable(nim, data, catatan) {
        let html = '';
        $('#numCatatanGlobal').val(catatan || '');
        // Attach nim to global scope for the textarea
        $('#numCatatanGlobal').attr('data-nim', nim);
        
        for (let i = 2; i <= 9; i++) {
            let rowData = data[i] || {};
            let st = rowData.status_lancar || '';
            let ket = rowData.keterangan || '';
            
            let isL = st === 'L' ? 'checked' : '';
            let isC = st === 'C' ? 'checked' : '';
            let isB = st === 'B' ? 'checked' : '';
            let bgClass = isL ? 'bg-success bg-opacity-10' : (isC ? 'bg-warning bg-opacity-10' : (isB ? 'bg-danger bg-opacity-10' : ''));

            html += `
                <tr class="${bgClass}" id="row-num-${i}">
                    <td class="text-center fw-bold text-muted">${i - 1}</td>
                    <td>
                        <strong class="text-dark">Perkalian ${i}</strong><br>
                        <small class="text-muted">(${i} x 1 s.d. ${i} x 10)</small>
                    </td>
                    <td class="text-center">
                        <input class="form-check-input num-radio" type="radio" name="st_num_${i}" value="L" ${isL} 
                            style="width: 20px; height: 20px; cursor: pointer;" onchange="saveNumerasi('${nim}', ${i})">
                    </td>
                    <td class="text-center">
                        <input class="form-check-input num-radio" type="radio" name="st_num_${i}" value="C" ${isC} 
                            style="width: 20px; height: 20px; cursor: pointer;" onchange="saveNumerasi('${nim}', ${i})">
                    </td>
                    <td class="text-center">
                        <input class="form-check-input num-radio" type="radio" name="st_num_${i}" value="B" ${isB} 
                            style="width: 20px; height: 20px; cursor: pointer;" onchange="saveNumerasi('${nim}', ${i})">
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <input type="text" class="form-control form-control-sm rounded-pill" id="ket-num-${i}" value="${ket}" 
                                placeholder="Keterangan..." onchange="saveNumerasi('${nim}', ${i})">
                            <button type="button" class="btn btn-sm btn-light rounded-circle text-danger shadow-sm border" title="Bersihkan baris ini" onclick="clearNumerasiRow('${nim}', ${i})" style="width: 28px; height: 28px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }
        $('#numerasiTableBody').html(html);
        updateRekapGlobal();
    }
    
    function updateRekapGlobal() {
        let lancar = 0, filled = 0;
        for(let i=2; i<=9; i++) {
            let v = $('input[name="st_num_'+i+'"]:checked').val();
            if(v) filled++;
            if(v === 'L') lancar++;
        }
        let rekap = '';
        if(filled === 8) {
            if(lancar >= 7) rekap = 'TUNTAS';
            else if(lancar >= 4) rekap = 'PERLU PENGUATAN';
            else rekap = 'PERLU PENDAMPINGAN';
        }
        $('#numRekapGlobal').val(rekap);
    }
    
    function saveCatatanGlobal() {
        saveNumerasiAuto();
    }

    function saveNumerasi(nim, perkalian) {
        let st = $('input[name="st_num_'+perkalian+'"]:checked').val() || '';
        
        let bg = '';
        if(st === 'L') bg = 'bg-success bg-opacity-10';
        else if(st === 'C') bg = 'bg-warning bg-opacity-10';
        else if(st === 'B') bg = 'bg-danger bg-opacity-10';
        
        $('#row-num-' + perkalian).removeClass('bg-success bg-opacity-10 bg-warning bg-opacity-10 bg-danger bg-opacity-10');
        if(bg) $('#row-num-' + perkalian).addClass(bg);

        updateRekapGlobal();
        saveNumerasiAuto();
    }
    
    function clearNumerasiRow(nim, perkalian) {
        // Uncheck all radio buttons for this row
        $('input[name="st_num_'+perkalian+'"]').prop('checked', false);
        // Clear input keterangan
        $('#ket-num-'+perkalian).val('');
        // Trigger save
        saveNumerasi(nim, perkalian);
    }
    
    function saveNumerasiAuto() {
        if (numSaveTimeout) clearTimeout(numSaveTimeout);
        numSaveTimeout = setTimeout(() => {
            let numData = { perkalian: {}, catatan: $('#numCatatanGlobal').val(), rekap: $('#numRekapGlobal').val() };
            let hasData = false;
            let filledCount = 0;
            let lancarCount = 0;
            
            for (let i = 2; i <= 9; i++) {
                let val = $('input[name="st_num_'+i+'"]:checked').val() || '';
                let ket = $('#ket-num-'+i).val() || '';
                if (val || ket) hasData = true;
                if (val) {
                    filledCount++;
                    if (val === 'L') lancarCount++;
                }
                numData.perkalian[i] = { val: val, ket: ket, status_lancar: val, keterangan: ket }; // Keep both keys for backward compatibility
            }
            
            let jsonString = hasData ? JSON.stringify(numData) : '';
            
            $.post('<?= base_url("kokurikuler/ajax_simpan_jurnal_mingguan") ?>', {
                nim: currentNumNim,
                rombel_id: currentNumRombelId,
                minggu_ke: currentNumMinggu,
                type: 'numerasi',
                value: jsonString
            }, function(response) {
                let res = JSON.parse(response);
                if (res.status === 'success') {
                    let oc_btn = $('#oc-btn-numerasi-' + currentNumNim + '-' + currentNumMinggu);
                    let btn = $('#btn-numerasi-' + currentNumNim + '-' + currentNumMinggu);
                    
                    if (btn.hasClass('btn-star-numerasi-' + currentNumNim)) {
                        let starBtns = $('.btn-star-numerasi-' + currentNumNim + '[data-minggu="'+currentNumMinggu+'"]');
                        if (filledCount >= 8) {
                            let starColor = '#10b981';
                            let starBg = '#d1fae5';
                            if (lancarCount >= 7) {
                                starColor = '#10b981';
                                starBg = '#d1fae5';
                            } else if (lancarCount >= 4) {
                                starColor = '#f59e0b';
                                starBg = '#fffbeb';
                            } else {
                                starColor = '#ef4444';
                                starBg = '#fee2e2';
                            }
                            starBtns.html('<i class="bi bi-star-fill"></i>').css({'border-color': starColor, 'color': starColor, 'background-color': starBg}).addClass('filled');
                        } else {
                            starBtns.html('').css({'border-color': '#cbd5e1', 'color': '', 'background-color': 'white'}).removeClass('filled');
                        }
                    }
                    
                    btn.attr('data-text', jsonString);
                    
                    if (typeof jurnalData !== 'undefined') {
                        if (!jurnalData[currentNumNim]) jurnalData[currentNumNim] = {};
                        if (!jurnalData[currentNumNim][currentNumMinggu]) jurnalData[currentNumNim][currentNumMinggu] = {};
                        jurnalData[currentNumNim][currentNumMinggu]['numerasi'] = jsonString;
                    }
                }
            });
        }, 500);
    }
</script>
