import re

with open("application/views/kokurikuler/input_nilai.php", "r") as f:
    content = f.read()

# Update the lit_btn in openStudentOffcanvas JS
old_lit_btn = """            let lit_btn = `<div id="oc-btn-literasi-${nim}-${i}" class="check-circle ${lit_class}" onclick="openJurnalModal('${nim}', '${safeNama}', ${i}, 'literasi')">${lit_text ? '<i class="bi bi-check text-white fw-bold"></i>' : ''}</div>`;"""

new_lit_btn = """            let lit_btn = '';
            if (i == 1 || i == 2) {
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
                    lit_btn = `<div id="oc-btn-literasi-${nim}-${i}" class="check-circle btn-star-literasi-${nim} filled d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: ${lit_star_color}; color: ${lit_star_color}; background-color: ${lit_star_bg};" onclick="openLiterasiModal('${nim}', '${safeNama}', ${i}, '${lit_text.replace(/'/g, "\\\\'")}')">${lit_star_icon}</div>`;
                } else {
                    lit_btn = `<div id="oc-btn-literasi-${nim}-${i}" class="check-circle btn-star-literasi-${nim} d-inline-flex align-items-center justify-content-center" data-minggu="${i}" style="border-color: #cbd5e1; background-color: white;" onclick="openLiterasiModal('${nim}', '${safeNama}', ${i}, '')"></div>`;
                }
            } else {
                lit_btn = `<div id="oc-btn-literasi-${nim}-${i}" class="check-circle ${lit_class}" onclick="openJurnalModal('${nim}', '${safeNama}', ${i}, 'literasi')">${lit_text ? '<i class="bi bi-check text-white fw-bold"></i>' : ''}</div>`;
            }"""

content = content.replace(old_lit_btn, new_lit_btn)

with open("application/views/kokurikuler/input_nilai.php", "w") as f:
    f.write(content)
