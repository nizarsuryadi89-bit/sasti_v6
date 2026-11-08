import re

with open("application/views/kokurikuler/input_nilai.php", "r") as f:
    content = f.read()

# Replace the PHP block for Numerasi button (lines 235 to 275 approximately)
old_num_block = """                                <?php 
                                    if ($i == 1 || $i == 2):
                                        $is_hafalan_tuntas = false;
                                        $star_color = '#cbd5e1';
                                        $star_bg = 'white';
                                        $star_icon = '';
                                        
                                        if (isset($hafalan_status[$s->nim]) && is_array($hafalan_status[$s->nim]) && $hafalan_status[$s->nim]['filled'] >= 8) {
                                            $is_hafalan_tuntas = true;
                                            $lCount = (int)$hafalan_status[$s->nim]['lancar'];
                                            if ($lCount >= 7) {
                                                $star_color = '#10b981';
                                                $star_bg = '#d1fae5';
                                            } else if ($lCount >= 4) {
                                                $star_color = '#f59e0b';
                                                $star_bg = '#fffbeb';
                                            } else {
                                                $star_color = '#ef4444';
                                                $star_bg = '#fee2e2';
                                            }
                                            $star_icon = '<i class="bi bi-star-fill"></i>';
                                        }
                                        
                                        if ($is_hafalan_tuntas): 
                                ?>
                                    <div class="check-circle btn-star-numerasi-<?= $s->nim ?> d-inline-flex align-items-center justify-content-center" style="border-color: <?= $star_color ?>; color: <?= $star_color ?>; background-color: <?= $star_bg ?>;" 
                                         onclick="openNumerasiModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>')" title="Monitoring Hafalan Numerasi Selesai">
                                         <?= $star_icon ?>
                                    </div>
                                <?php else: ?>
                                    <div class="check-circle btn-star-numerasi-<?= $s->nim ?> d-inline-flex align-items-center justify-content-center" style="border-color: <?= $star_color ?>; background-color: <?= $star_bg ?>;" 
                                         onclick="openNumerasiModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>')" title="Monitoring Hafalan Numerasi (Belum Selesai)">
                                    </div>
                                <?php 
                                        endif;
                                    else: 
                                ?>
                                    <div id="btn-numerasi-<?= $s->nim ?>-<?= $i ?>" class="check-circle <?= $num_class ?>" 
                                         data-text="<?= htmlspecialchars($num_text) ?>" 
                                         onclick="openJurnalModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>', <?= $i ?>, 'numerasi')">
                                         <?= !empty($num_text) ? '<i class="bi bi-check text-white fw-bold"></i>' : '' ?>
                                    </div>
                                <?php endif; ?>"""

new_num_block = """                                <?php 
                                    if ($i == 1 || $i == 2):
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
                                         onclick="openNumerasiModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>', <?= $i ?>, '<?= htmlspecialchars(addslashes($num_text)) ?>')">
                                         <?= $num_star_icon ?>
                                    </div>
                                <?php else: ?>
                                    <div id="btn-numerasi-<?= $s->nim ?>-<?= $i ?>" class="check-circle <?= $num_class ?>" 
                                         data-text="<?= htmlspecialchars($num_text) ?>" 
                                         onclick="openJurnalModal('<?= $s->nim ?>', '<?= htmlspecialchars(addslashes($s->nama)) ?>', <?= $i ?>, 'numerasi')">
                                         <?= !empty($num_text) ? '<i class="bi bi-check text-white fw-bold"></i>' : '' ?>
                                    </div>
                                <?php endif; ?>"""

content = content.replace(old_num_block, new_num_block)
with open("application/views/kokurikuler/input_nilai.php", "w") as f:
    f.write(content)
