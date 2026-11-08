import re

with open("application/views/kokurikuler/numerasi_modal_partial.php", "r") as f:
    content = f.read()

# Update openNumerasiModal signature and logic
old_open = """    function openNumerasiModal(nim, nama) {
        $('#numSiswaNim').text(nim);
        $('#numSiswaNama').text(nama);
        $('#numerasiTableBody').html('<tr><td colspan="6" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>');
        
        let numerasiModal = new bootstrap.Modal(document.getElementById('numerasiModal'));
        numerasiModal.show();

        // Fetch data
        $.post('<?= base_url("kokurikuler/get_hafalan_siswa") ?>', {nim: nim}, function(response) {
            let res = JSON.parse(response);
            if(res.status === 'success') {
                renderNumerasiTable(nim, res.data, res.catatan);
            }
        });
    }

    function renderNumerasiTable(nim, data, catatan) {"""

new_open = """    let currentNumNim = '';
    let currentNumMinggu = '';
    let currentNumRombelId = '<?= $rombel->rombel_id ?>';
    let numSaveTimeout = null;

    function openNumerasiModal(nim, nama, minggu, rawText) {
        currentNumNim = nim;
        currentNumMinggu = minggu;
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

    function renderNumerasiTable(nim, data, catatan) {"""

content = content.replace(old_open, new_open)

# Update saveCatatanGlobal to save JSON instead
old_save_catatan = """    function saveCatatanGlobal() {
        let nim = $('#numCatatanGlobal').attr('data-nim');
        let catatan = $('#numCatatanGlobal').val();
        $.post('<?= base_url("kokurikuler/simpan_catatan_numerasi") ?>', { nim: nim, catatan: catatan });
    }"""
new_save_catatan = """    function saveCatatanGlobal() {
        saveNumerasiAuto();
    }"""
content = content.replace(old_save_catatan, new_save_catatan)

# Replace saveNumerasi to saveNumerasiAuto and build JSON
old_save_num = """    function saveNumerasi(nim, perkalian) {
        let st = $('input[name="st_num_'+perkalian+'"]:checked').val() || '';
        let keterangan = $('#ket-num-' + perkalian).val();
        
        let bg = '';
        if(st === 'L') bg = 'bg-success bg-opacity-10';
        else if(st === 'C') bg = 'bg-warning bg-opacity-10';
        else if(st === 'B') bg = 'bg-danger bg-opacity-10';
        
        $('#row-num-' + perkalian).removeClass('bg-success bg-opacity-10 bg-warning bg-opacity-10 bg-danger bg-opacity-10');
        if(bg) $('#row-num-' + perkalian).addClass(bg);

        updateRekapGlobal();

        $.post('<?= base_url("kokurikuler/simpan_hafalan_siswa") ?>', {
            nim: nim,
            perkalian: perkalian,
            status_lancar: st,
            keterangan: keterangan
        }, function(response) {
            let res = JSON.parse(response);
            if (res.status === 'success') {
                // Update Star Button in Main View
                let filledCount = 0;
                let lancarCount = 0;
                for (let i = 2; i <= 9; i++) {
                    let val = $('input[name="st_num_'+i+'"]:checked').val();
                    if (val) {
                        filledCount++;
                        if (val === 'L') lancarCount++;
                    }
                }
                
                let starBtns = $('.btn-star-numerasi-' + nim);
                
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
                    
                    starBtns.html('<i class="bi bi-star-fill"></i>').css({'border-color': starColor, 'color': starColor, 'background-color': starBg});
                } else {
                    starBtns.html('').css({'border-color': '#cbd5e1', 'color': '', 'background-color': 'white'});
                }
            } else {
                Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan', 'error');
            }
        });
    }"""
    
new_save_num = """    function saveNumerasi(nim, perkalian) {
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
    }"""
content = content.replace(old_save_num, new_save_num)

with open("application/views/kokurikuler/numerasi_modal_partial.php", "w") as f:
    f.write(content)
