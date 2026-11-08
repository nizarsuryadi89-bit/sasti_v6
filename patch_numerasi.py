import re

with open("application/views/kokurikuler/input_nilai.php", "r") as f:
    content = f.read()

# 1. Add jurnalNumerasiForm HTML
numerasi_html = """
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
"""

content = content.replace('<div id="jurnalDiagnosticForm" style="display: none;">', numerasi_html + '\n                <div id="jurnalDiagnosticForm" style="display: none;">')

# 2. Add calcNum JS function
calc_num_js = """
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
"""
content = content.replace('function calculateDiag() {', calc_num_js + '\n    function calculateDiag() {')

# 3. Modify openJurnalModal JS
open_modal_old = """        if (type === 'literasi' && (minggu == 1 || minggu == 2)) {
            $('#jurnalStandardForm').hide();
            $('#jurnalDiagnosticForm').show();"""

open_modal_new = """        if (type === 'literasi' && (minggu == 1 || minggu == 2)) {
            $('#jurnalStandardForm').hide();
            $('#jurnalNumerasiForm').hide();
            $('#jurnalDiagnosticForm').show();"""

content = content.replace(open_modal_old, open_modal_new)

diag_init_old = """            $('#diagSkorAkhir').val(diagData.skor_akhir || '');
            $('#diagPenguji').val(diagData.penguji || "<?= addslashes(htmlspecialchars($this->session->userdata('nama') ?: 'Guru')) ?>");
        } else {
            $('#jurnalDiagnosticForm').hide();
            $('#jurnalStandardForm').show();
            $('#jurnalModalText').val(rawText);
        }"""

diag_init_new = """            $('#diagSkorAkhir').val(diagData.skor_akhir || '');
            $('#diagPenguji').val(diagData.penguji || "<?= addslashes(htmlspecialchars($this->session->userdata('nama') ?: 'Guru')) ?>");
        } else if (type === 'numerasi' && (minggu == 1 || minggu == 2)) {
            $('#jurnalStandardForm').hide();
            $('#jurnalDiagnosticForm').hide();
            $('#jurnalNumerasiForm').show();
            
            let numData = { perkalian: {}, catatan: '' };
            try {
                if(rawText && rawText.startsWith('{')) {
                    numData = JSON.parse(rawText);
                }
            } catch(e) {}
            
            for (let i = 2; i <= 9; i++) {
                let val = (numData.perkalian && numData.perkalian[i]) ? numData.perkalian[i].val : '';
                let ket = (numData.perkalian && numData.perkalian[i]) ? numData.perkalian[i].ket : '';
                
                $('input[name="num_'+i+'"]').prop('checked', false);
                if (val) {
                    $('input[name="num_'+i+'"][value="'+val+'"]').prop('checked', true);
                }
                $('#ket_num_'+i).val(ket);
            }
            $('#numCatatanGuru').val(numData.catatan || '');
            calcNum();
        } else {
            $('#jurnalDiagnosticForm').hide();
            $('#jurnalNumerasiForm').hide();
            $('#jurnalStandardForm').show();
            $('#jurnalModalText').val(rawText);
        }"""

content = content.replace(diag_init_old, diag_init_new)


# 4. Modify saveJurnalModal JS
save_old = """            if(diagData.kelancaran || diagData.pemahaman || diagData.menyalin) {
                text = JSON.stringify(diagData);
            }
        } else {
            text = $('#jurnalModalText').val();
        }"""

save_new = """            if(diagData.kelancaran || diagData.pemahaman || diagData.menyalin) {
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
        }"""
content = content.replace(save_old, save_new)

with open("application/views/kokurikuler/input_nilai.php", "w") as f:
    f.write(content)

print("Patched!")
