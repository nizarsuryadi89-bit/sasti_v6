<!-- Literasi Diagnostik Modal -->
<div class="modal fade" id="literasiModal" tabindex="-1" aria-labelledby="literasiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border-bottom: 4px solid #3b82f6;">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="literasiModalLabel">
                    <i class="bi bi-book text-primary"></i> INSTRUMEN DIAGNOSTIK LITERASI
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light" style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 20px 20px;">
                <div class="bg-white p-3 rounded-4 shadow-sm mb-4 border border-light-subtle d-flex justify-content-between">
                    <div>
                        <span class="text-muted small">Nama Siswa:</span><br>
                        <strong id="litSiswaNama" class="fs-5 text-dark">Nama Siswa</strong>
                    </div>
                    <div class="text-end">
                        <span class="text-muted small">NIM:</span><br>
                        <strong id="litSiswaNim" class="text-dark">12345</strong>
                    </div>
                </div>

                <div class="bg-white p-4 rounded-4 shadow-sm border border-light-subtle">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Paragraf Dibaca</label>
                            <select id="litParagraf" class="form-select form-select-lg bg-light" onchange="saveLiterasiAuto()">
                                <option value="P1">P1</option>
                                <option value="P2">P2</option>
                                <option value="P3">P3</option>
                                <option value="P4">P4</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kelancaran Membaca (Fluency)</label>
                            <select id="litKelancaran" class="form-select form-select-lg bg-light" onchange="saveLiterasiAuto()">
                                <option value="">-- Pilih --</option>
                                <option value="100">Sangat Lancar (100)</option>
                                <option value="85">Cukup Lancar (85)</option>
                                <option value="60">Perlu Bimbingan (60)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pemahaman Tertulis (0-100)</label>
                            <input type="number" id="litPemahaman" class="form-control form-control-lg bg-light" placeholder="Masukkan nilai (0-100)..." min="0" max="100" onkeyup="saveLiterasiAuto()" onchange="saveLiterasiAuto()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Menyalin (60-100)</label>
                            <select id="litMenyalin" class="form-select form-select-lg bg-light" onchange="saveLiterasiAuto()">
                                <option value="">-- Pilih --</option>
                                <option value="100">Sangat Baik (100)</option>
                                <option value="90">Baik (90)</option>
                                <option value="80">Cukup Baik (80)</option>
                                <option value="70">Perlu Bimbingan (70)</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row g-4 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small"><i class="bi bi-person-badge text-success"></i> Fasilitator / Penguji</label>
                            <input type="text" id="litPenguji" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small"><i class="bi bi-calculator text-primary"></i> SKOR AKHIR DIAGNOSTIK</label>
                            <input type="text" id="litSkorAkhir" class="form-control form-control-lg bg-light text-primary fw-bold" readonly>
                            <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">*Rumus: 30% Kelancaran + 50% Pemahaman + 20% Menyalin</small>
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
    let currentLitNim = '';
    let currentLitMinggu = '';
    let currentLitRombelId = '<?= $rombel->rombel_id ?>';
    let saveTimeout = null;

    function openLiterasiModal(nim, nama, minggu) {
        currentLitNim = nim;
        currentLitMinggu = minggu;
        
        let rawText = $('#btn-literasi-' + nim + '-' + minggu).attr('data-text') || '';
        
        $('#litSiswaNim').text(nim);
        $('#litSiswaNama').text(nama);
        
        let diagData = { paragraf: 'P1', kelancaran: '', pemahaman: '', menyalin: '', skor_akhir: '', penguji: '' };
        try {
            if(rawText && rawText.startsWith('{')) {
                diagData = JSON.parse(rawText);
            }
        } catch(e) {}
        
        $('#litParagraf').val(diagData.paragraf || 'P1');
        $('#litKelancaran').val(diagData.kelancaran || '');
        $('#litPemahaman').val(diagData.pemahaman || '');
        $('#litMenyalin').val(diagData.menyalin || '');
        $('#litSkorAkhir').val(diagData.skor_akhir || '');
        $('#litPenguji').val(diagData.penguji || "<?= addslashes(htmlspecialchars($this->session->userdata('nama') ?: 'Guru')) ?>");

        let literasiModal = new bootstrap.Modal(document.getElementById('literasiModal'));
        literasiModal.show();
    }

    function calculateLitDiag() {
        let kelancaran = parseFloat($('#litKelancaran').val()) || 0;
        let pemahaman = parseFloat($('#litPemahaman').val()) || 0;
        let menyalin = parseFloat($('#litMenyalin').val()) || 0;
        
        let skor = (0.3 * kelancaran) + (0.5 * pemahaman) + (0.2 * menyalin);
        let finalSkor = skor > 0 ? (Number.isInteger(skor) ? skor : skor.toFixed(2)) : '';
        $('#litSkorAkhir').val(finalSkor);
        return finalSkor;
    }

    function saveLiterasiAuto() {
        calculateLitDiag();
        
        // Debounce save to prevent spamming server on typing
        if (saveTimeout) clearTimeout(saveTimeout);
        saveTimeout = setTimeout(() => {
            let diagData = {
                paragraf: $('#litParagraf').val(),
                kelancaran: $('#litKelancaran').val(),
                pemahaman: $('#litPemahaman').val(),
                menyalin: $('#litMenyalin').val(),
                skor_akhir: $('#litSkorAkhir').val(),
                penguji: $('#litPenguji').val()
            };
            
            let jsonString = JSON.stringify(diagData);
            
            $.post('<?= base_url("kokurikuler/ajax_simpan_jurnal_mingguan") ?>', {
                nim: currentLitNim,
                rombel_id: currentLitRombelId,
                minggu_ke: currentLitMinggu,
                type: 'literasi',
                value: jsonString
            }, function(response) {
                let res = JSON.parse(response);
                if (res.status === 'success') {
                    // Update main UI button
                    let oc_btn = $('#oc-btn-literasi-' + currentLitNim + '-' + currentLitMinggu);
                    let btn = $('#btn-literasi-' + currentLitNim + '-' + currentLitMinggu);
                    
                    // Literasi now uses star button too? Let's just color the circle or star.
                    // If it is a star button in main view:
                    let isFilled = $('#litKelancaran').val() !== '' && $('#litPemahaman').val() !== '' && $('#litMenyalin').val() !== '';
                    let skor = parseFloat($('#litSkorAkhir').val()) || 0;
                    
                    if (btn.hasClass('btn-star-literasi-' + currentLitNim)) {
                        let starBtns = $('.btn-star-literasi-' + currentLitNim + '[data-minggu="'+currentLitMinggu+'"]');
                        if (isFilled) {
                            let starColor = '#10b981';
                            let starBg = '#d1fae5';
                            if (skor >= 85) {
                                starColor = '#10b981'; // Hijau Sangat Baik
                                starBg = '#d1fae5';
                            } else if (skor >= 70) {
                                starColor = '#f59e0b'; // Kuning Baik
                                starBg = '#fffbeb';
                            } else {
                                starColor = '#ef4444'; // Merah Perlu Bimbingan
                                starBg = '#fee2e2';
                            }
                            starBtns.html('<i class="bi bi-star-fill"></i>').css({'border-color': starColor, 'color': starColor, 'background-color': starBg}).addClass('filled');
                        } else {
                            starBtns.html('').css({'border-color': '#cbd5e1', 'color': '', 'background-color': 'white'}).removeClass('filled');
                        }
                    } else {
                        // Regular circle button fallback
                        if (isFilled) {
                            btn.addClass('filled').html('<i class="bi bi-check text-white fw-bold"></i>');
                            if(oc_btn.length) oc_btn.addClass('filled').html('<i class="bi bi-check text-white fw-bold"></i>');
                        } else {
                            btn.removeClass('filled').html('');
                            if(oc_btn.length) oc_btn.removeClass('filled').html('');
                        }
                    }
                    
                    btn.attr('data-text', jsonString);
                    
                    // Update JS Object
                    if (typeof jurnalData !== 'undefined') {
                        if (!jurnalData[currentLitNim]) jurnalData[currentLitNim] = {};
                        if (!jurnalData[currentLitNim][currentLitMinggu]) jurnalData[currentLitNim][currentLitMinggu] = {};
                        jurnalData[currentLitNim][currentLitMinggu]['literasi'] = jsonString;
                    }
                }
            });
        }, 500); // 500ms debounce
    }
</script>
