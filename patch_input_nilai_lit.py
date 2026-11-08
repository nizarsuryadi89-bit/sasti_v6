import re

with open("application/views/kokurikuler/input_nilai.php", "r") as f:
    content = f.read()

# 1. Remove jurnalDiagnosticForm
content = re.sub(r'<div id="jurnalDiagnosticForm" style="display: none;">.*?</div>\s*<input type="hidden" id="jurnalModalNim">', '<input type="hidden" id="jurnalModalNim">', content, flags=re.DOTALL)

# 2. Add include for literasi_modal_partial.php
content = content.replace("<?php $this->load->view('kokurikuler/numerasi_modal_partial'); ?>", "<?php $this->load->view('kokurikuler/numerasi_modal_partial'); ?>\n<?php $this->load->view('kokurikuler/literasi_modal_partial'); ?>")

# 3. Update openJurnalModal to forward literasi to openLiterasiModal
old_open_jurnal = """    function openJurnalModal(nim, nama, minggu, type) {
        let typeLabel = type === 'literasi' ? 'Literasi' : 'Numerasi';
        $('#jurnalModalSiswa').text(nama + ' - Minggu ' + minggu + ' (' + typeLabel + ')');
        $('#jurnalModalNim').val(nim);
        $('#jurnalModalMinggu').val(minggu);
        $('#jurnalModalType').val(type);
        
        let btn = $('#btn-' + type + '-' + nim + '-' + minggu);
        let rawText = btn.attr('data-text') || '';
        
        if (type === 'literasi' && (minggu == 1 || minggu == 2)) {
            $('#jurnalStandardForm').hide();
            $('#jurnalNumerasiForm').hide();
            $('#jurnalDiagnosticForm').show();
            
            let diagData = { paragraf: 'P1', kelancaran: '', pemahaman: '', menyalin: '', skor_akhir: '', penguji: '' };
            try {
                if(rawText && rawText.startsWith('{')) {
                    diagData = JSON.parse(rawText);
                }
            } catch(e) {}
            
            $('#diagParagraf').val(diagData.paragraf || 'P1');
            $('#diagKelancaran').val(diagData.kelancaran || '');
            $('#diagPemahaman').val(diagData.pemahaman || '');
            $('#diagMenyalin').val(diagData.menyalin || '');
            $('#diagSkorAkhir').val(diagData.skor_akhir || '');
            $('#diagPenguji').val(diagData.penguji || "<?= addslashes(htmlspecialchars($this->session->userdata('nama') ?: 'Guru')) ?>");
        } else if (type === 'numerasi' && (minggu == 1 || minggu == 2)) {"""

new_open_jurnal = """    function openJurnalModal(nim, nama, minggu, type) {
        let btn = $('#btn-' + type + '-' + nim + '-' + minggu);
        let rawText = btn.attr('data-text') || '';
        
        // Custom Modal for Literasi
        if (type === 'literasi' && (minggu == 1 || minggu == 2)) {
            openLiterasiModal(nim, nama, minggu, rawText);
            return;
        }

        let typeLabel = type === 'literasi' ? 'Literasi' : 'Numerasi';
        $('#jurnalModalSiswa').text(nama + ' - Minggu ' + minggu + ' (' + typeLabel + ')');
        $('#jurnalModalNim').val(nim);
        $('#jurnalModalMinggu').val(minggu);
        $('#jurnalModalType').val(type);
        
        if (type === 'numerasi' && (minggu == 1 || minggu == 2)) {"""
        
content = content.replace(old_open_jurnal, new_open_jurnal)

# 4. Remove `calculateDiag()` and `saveJurnalModal` logic related to literasi (lines 337-375)
old_calc_diag = """    function calculateDiag() {
        let kelancaran = parseFloat($('#diagKelancaran').val()) || 0;
        let pemahaman = parseFloat($('#diagPemahaman').val()) || 0;
        let menyalin = parseFloat($('#diagMenyalin').val()) || 0;
        
        let skor = (0.3 * kelancaran) + (0.5 * pemahaman) + (0.2 * menyalin);
        $('#diagSkorAkhir').val(skor > 0 ? (Number.isInteger(skor) ? skor : skor.toFixed(2)) : '');
    }"""
content = content.replace(old_calc_diag, "")

old_save_jurnal = """        let text = '';
        if (type === 'literasi' && (minggu == 1 || minggu == 2)) {
            let diagData = {
                paragraf: $('#diagParagraf').val(),
                kelancaran: $('#diagKelancaran').val(),
                pemahaman: $('#diagPemahaman').val(),
                menyalin: $('#diagMenyalin').val(),
                skor_akhir: $('#diagSkorAkhir').val(),
                penguji: $('#diagPenguji').val()
            };
            text = JSON.stringify(diagData);
        } else if (type === 'numerasi' && (minggu == 1 || minggu == 2)) {"""
new_save_jurnal = """        let text = '';
        if (type === 'numerasi' && (minggu == 1 || minggu == 2)) {"""
content = content.replace(old_save_jurnal, new_save_jurnal)

# 5. Change the buttons in the table
# For literasi, change the button to a star button for week 1 and 2 in PHP and JS rendering.

with open("application/views/kokurikuler/input_nilai.php", "w") as f:
    f.write(content)
