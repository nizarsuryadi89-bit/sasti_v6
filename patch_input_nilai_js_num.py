import re

with open("application/views/kokurikuler/input_nilai.php", "r") as f:
    content = f.read()

# Replace the num_btn rendering in JS
old_num_js = """        let isHafalanTuntas = false;
        let starColor = '#cbd5e1';
        let starBg = 'white';
        let starIcon = '';
        
        if (hafalanStatus[nim] !== undefined && hafalanStatus[nim].filled >= 8) {
            isHafalanTuntas = true;
            let lCount = parseInt(hafalanStatus[nim].lancar);
            if (lCount >= 7) {
                // Hijau (Tuntas)
                starColor = '#10b981';
                starBg = '#d1fae5';
            } else if (lCount >= 4) {
                // Kuning/Orange (Perlu Penguatan)
                starColor = '#f59e0b';
                starBg = '#fffbeb';
            } else {
                // Merah (Perlu Pendampingan)
                starColor = '#ef4444';
                starBg = '#fee2e2';
            }
            starIcon = '<i class="bi bi-star-fill"></i>';
        }
        
        let studentJurnal = jurnalData[nim] || {};
        
        for (let i = 1; i <= 20; i++) {
            let lit_text = (studentJurnal[i] && studentJurnal[i].literasi) ? studentJurnal[i].literasi : '';
            let num_text = (studentJurnal[i] && studentJurnal[i].numerasi) ? studentJurnal[i].numerasi : '';"""

new_num_js = """        let studentJurnal = jurnalData[nim] || {};
        
        for (let i = 1; i <= 20; i++) {
            let lit_text = (studentJurnal[i] && studentJurnal[i].literasi) ? studentJurnal[i].literasi : '';
            let num_text = (studentJurnal[i] && studentJurnal[i].numerasi) ? studentJurnal[i].numerasi : '';"""

content = content.replace(old_num_js, new_num_js)

old_num_btn = """            let num_btn = '';
            if (i == 1 || i == 2) {
                if (isHafalanTuntas) {
                    num_btn = `<div class="check-circle btn-star-numerasi-${nim} d-inline-flex align-items-center justify-content-center" style="border-color: ${starColor}; color: ${starColor}; background-color: ${starBg};" onclick="openNumerasiModal('${nim}', '${safeNama}')">${starIcon}</div>`;
                } else {
                    num_btn = `<div class="check-circle btn-star-numerasi-${nim} d-inline-flex align-items-center justify-content-center" style="border-color: #cbd5e1; background-color: white;" onclick="openNumerasiModal('${nim}', '${safeNama}')"></div>`;
                }
            } else {
                num_btn = `<div id="oc-btn-numerasi-${nim}-${i}" class="check-circle ${num_class}" onclick="openJurnalModal('${nim}', '${safeNama}', ${i}, 'numerasi')">${num_text ? '<i class="bi bi-check text-white fw-bold"></i>' : ''}</div>`;
            }"""

new_num_btn = """            let num_btn = '';
            if (i == 1 || i == 2) {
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
                    num_btn = `<div id="oc-btn-numerasi-${nim}-${i}" class="check-circle btn-star-numerasi-${nim} filled d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: ${num_star_color}; color: ${num_star_color}; background-color: ${num_star_bg};" onclick="openNumerasiModal('${nim}', '${safeNama}', ${i}, '${num_text.replace(/'/g, "\\\\'")}')">${num_star_icon}</div>`;
                } else {
                    num_btn = `<div id="oc-btn-numerasi-${nim}-${i}" class="check-circle btn-star-numerasi-${nim} d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: #cbd5e1; background-color: white;" onclick="openNumerasiModal('${nim}', '${safeNama}', ${i}, '')"></div>`;
                }
            } else {
                num_btn = `<div id="oc-btn-numerasi-${nim}-${i}" class="check-circle ${num_class}" onclick="openJurnalModal('${nim}', '${safeNama}', ${i}, 'numerasi')">${num_text ? '<i class="bi bi-check text-white fw-bold"></i>' : ''}</div>`;
            }"""

content = content.replace(old_num_btn, new_num_btn)

# Remove saveJurnalModal entirely for numerasi as it uses auto-save. Wait!
# Did I remove it before? The user complained I removed it. No, they just said "jangan input minggu 1 dan minggu 2 bersamaan".
# I'll just leave saveJurnalModal for standard type only.

with open("application/views/kokurikuler/input_nilai.php", "w") as f:
    f.write(content)
