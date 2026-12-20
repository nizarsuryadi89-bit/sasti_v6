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
        transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-pill-hasil {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        gap: 1.25rem;
    }

    .stat-icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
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
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        text-align: center;
    }


    .skor-pill {
        min-width: 64px;
        height: 38px;
        padding: 0 12px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.15rem;
        letter-spacing: -0.01em;
        white-space: nowrap;
        margin: 0 auto;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    .nav-tabs-premium { border: none; margin-bottom: 2rem; gap: 1rem; }
    .nav-tabs-premium .nav-link { 
        border: none; border-radius: 15px; padding: 1rem 2rem; 
        font-weight: 700; color: #64748b; transition: 0.3s;
        background: #f1f5f9;
    }
    .nav-tabs-premium .nav-link.active { background: var(--p-info); color: white; box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3); }

    .analysis-row { padding: 1.5rem; border-radius: 15px; background: #fcfdfe; margin-bottom: 1rem; border: 1px solid #f1f5f9; }
    .difficulty-bar { height: 8px; border-radius: 4px; background: #e2e8f0; overflow: hidden; margin-top: 10px; }
    .difficulty-fill { height: 100%; border-radius: 4px; transition: 1s cubic-bezier(0.16, 1, 0.3, 1); }

    /* Detail Per Soal Styles */
    .detail-soal-card {
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        padding: 1.25rem;
        margin-bottom: 0.75rem;
        transition: 0.2s;
        background: #fff;
    }
    .detail-soal-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
    .detail-soal-card.benar { border-left: 4px solid var(--p-success); }
    .detail-soal-card.salah { border-left: 4px solid var(--p-danger); }
    .detail-soal-card.kosong { border-left: 4px solid #cbd5e1; }
    .detail-soal-card.parsial { border-left: 4px solid var(--p-warning); }
    .point-badge {
        width: 48px; height: 48px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1rem; flex-shrink: 0;
    }
    .point-badge.earned { background: rgba(16,185,129,0.1); color: var(--p-success); }
    .point-badge.lost { background: rgba(239,68,68,0.1); color: var(--p-danger); }
    .point-badge.partial { background: rgba(245,158,11,0.1); color: var(--p-warning); }
    .point-badge.empty { background: #f1f5f9; color: #94a3b8; }
    .modal-detail-body { max-height: 75vh; overflow-y: auto; }
    .summary-ring {
        width: 100px; height: 100px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.75rem;
        border: 5px solid;
        margin: 0 auto 0.75rem;
    }
    .matrix-cell {
        width: 38px; height: 38px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.75rem; margin: 2px;
        transition: 0.2s; cursor: default;
    }
    .matrix-cell.m-benar { background: rgba(16,185,129,0.15); color: var(--p-success); }
    .matrix-cell.m-salah { background: rgba(239,68,68,0.15); color: var(--p-danger); }
    .matrix-cell.m-kosong { background: #f1f5f9; color: #94a3b8; }
    .matrix-cell.m-parsial { background: rgba(245,158,11,0.15); color: var(--p-warning); }
    .ceklis-breakdown { font-size: 0.78rem; padding: 0.75rem; border-radius: 10px; background: #fffbeb; border: 1px solid #fde68a; }

    @media (max-width: 768px) {
        .pengguna-body { padding: 1rem; }
    }
</style>

<?php
    $total_peserta = count($hasil);
    $diskualifikasi_count = 0;
    if (!empty($hasil)) {
        foreach ($hasil as $row) {
            if (isset($row->status) && strtolower((string) $row->status) === 'diskualifikasi') {
                $diskualifikasi_count++;
            }
        }
    }

    // Analisis Butir Soal Logic
    $analisis_soal = [];
    foreach ($soal as $s) {
        $benar_count = 0;
        $total_jawab = 0;
        $opsi_stats = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];
        
        foreach ($hasil as $h) {
            $jawaban_per_siswa = json_decode((string) ($h->jawaban_json ?? '[]'), true) ?? [];
            $selected_ids = json_decode((string) ($h->soal_terpilih ?? ''), true);
            if (is_array($selected_ids) && !empty($selected_ids)) {
                $selected_ids = array_map('intval', $selected_ids);
                if (!in_array((int) $s->id, $selected_ids, true)) continue;
            }
            
            $total_jawab++;
            $user_ans = $jawaban_per_siswa[$s->id] ?? null;
            if ($user_ans === null) continue;
            
            // Check Correct
            if ($s->tipe_soal == 'pilihan_ganda') {
                if ($user_ans == $s->jawaban_benar) $benar_count++;
                if (isset($opsi_stats[$user_ans])) $opsi_stats[$user_ans]++;
            } elseif ($s->tipe_soal == 'ceklis') {
                if (is_array($user_ans)) {
                    sort($user_ans);
                    if (implode(',', $user_ans) == $s->jawaban_benar) $benar_count++;
                    foreach($user_ans as $ua) if (isset($opsi_stats[$ua])) $opsi_stats[$ua]++;
                }
            } elseif ($s->tipe_soal == 'isian' || $s->tipe_soal == '') {
                if (is_string($user_ans)) {
                    $clean_u = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $user_ans)))));
                    $clean_k = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $s->jawaban_benar)))));
                    
                    $is_benar = false;
                    if ($clean_u === $clean_k) {
                        $is_benar = true;
                    } else {
                        $pemisah = strpos($clean_k, '/') !== false ? '/' : (strpos($clean_k, '|') !== false ? '|' : '');
                        if ($pemisah) {
                            $kunci_arr = explode($pemisah, $clean_k);
                            foreach ($kunci_arr as $k) {
                                if (trim($k) === $clean_u) {
                                    $is_benar = true;
                                    break;
                                }
                            }
                        }
                    }
                    if ($is_benar) $benar_count++;
                }
            }
        }
        
        $analisis_soal[$s->id] = [
            'pertanyaan' => $s->pertanyaan,
            'benar' => $benar_count,
            'total' => $total_jawab,
            'persen' => $total_jawab > 0 ? ($benar_count / $total_jawab) * 100 : 0,
            'opsi' => $opsi_stats
        ];
    }

    // === Detail Point Per Soal Per Siswa ===
    $detail_per_siswa = [];
    foreach ($hasil as $h) {
        $jawaban_siswa = json_decode((string) ($h->jawaban_json ?? '[]'), true) ?? [];
        $selected_ids = json_decode((string) ($h->soal_terpilih ?? ''), true);
        $soal_siswa = $soal;
        if (is_array($selected_ids) && !empty($selected_ids)) {
            $selected_ids = array_map('intval', $selected_ids);
            $soal_siswa = array_values(array_filter($soal, function ($s) use ($selected_ids) {
                return in_array((int) $s->id, $selected_ids, true);
            }));
        }

        $total_bobot = 0;
        foreach ($soal_siswa as $s) {
            $total_bobot += isset($s->bobot) ? floatval($s->bobot) : 1;
        }

        $detail = [];
        $total_point_earned = 0;
        foreach ($soal_siswa as $s) {
            $bobot = isset($s->bobot) ? floatval($s->bobot) : 1;
            $user_ans = null;
            $is_benar = false;
            $point = 0;

            if ($jawaban_siswa && isset($jawaban_siswa[$s->id])) {
                $user_ans = $jawaban_siswa[$s->id];
            }

            // Evaluate correctness
            $is_partial = false;
            $ceklis_info = null;

            if ($user_ans !== null) {
                if ($s->tipe_soal == 'pilihan_ganda' || $s->tipe_soal == 'benar_salah') {
                    $is_benar = (strtoupper(trim((string) $user_ans)) === strtoupper(trim((string) $s->jawaban_benar)));
                    if ($is_benar) $point = $bobot;
                } elseif ($s->tipe_soal == 'ceklis') {
                    // === PARTIAL SCORING CEKLIS DENGAN PENALTI ===
                    // Formula: point_per_ceklis = bobot / jumlah_kunci_benar
                    // point = (ceklis_benar × ppc) - (ceklis_salah × ppc)
                    // Minimum point = 0
                    if (is_array($user_ans)) {
                        // Bersihkan spasi dan pastikan huruf besar (A, B, C)
                        $kunci_arr = array_map('trim', explode(',', strtoupper($s->jawaban_benar)));
                        $kunci_arr = array_filter($kunci_arr); // buang elemen kosong
                        $jumlah_kunci = count($kunci_arr);
                        $point_per_ceklis = $jumlah_kunci > 0 ? $bobot / $jumlah_kunci : 0;

                        $ceklis_benar = 0;
                        $ceklis_salah = 0;
                        foreach ($user_ans as $ua) {
                            if (in_array(strtoupper(trim($ua)), $kunci_arr)) {
                                $ceklis_benar++;
                            } else {
                                $ceklis_salah++;
                            }
                        }

                        $raw_point = ($ceklis_benar - $ceklis_salah) * $point_per_ceklis;
                        $point = max(0, round($raw_point, 2));

                        // Status: full benar, parsial, atau salah
                        if ($ceklis_benar == $jumlah_kunci && $ceklis_salah == 0) {
                            $is_benar = true;  // Sempurna
                        } elseif ($point > 0) {
                            $is_partial = true; // Dapat sebagian point
                        }
                        // else: point = 0, tetap salah

                        $ceklis_info = [
                            'kunci'       => $kunci_arr,
                            'jumlah_kunci'=> $jumlah_kunci,
                            'ppc'         => round($point_per_ceklis, 2),
                            'benar'       => $ceklis_benar,
                            'salah'       => $ceklis_salah,
                            'raw'         => round($raw_point, 2),
                        ];
                    }
                } elseif ($s->tipe_soal == 'isian' || $s->tipe_soal == '') {
                    if (is_string($user_ans)) {
                        $clean_user = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $user_ans)))));
                        $clean_kunci = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $s->jawaban_benar)))));
                        
                        $is_benar = false;
                        if ($clean_user === $clean_kunci) {
                            $is_benar = true;
                        } else {
                            $pemisah = strpos($clean_kunci, '/') !== false ? '/' : (strpos($clean_kunci, '|') !== false ? '|' : '');
                            if ($pemisah) {
                                $kunci_arr = explode($pemisah, $clean_kunci);
                                foreach ($kunci_arr as $k) {
                                    if (trim($k) === $clean_user) {
                                        $is_benar = true;
                                        break;
                                    }
                                }
                            }
                        }
                        
                        if ($is_benar) $point = $bobot;
                    }
                } elseif ($s->tipe_soal == 'matching') {
                    $match_data = json_decode((string) ($s->matching_data ?? '[]'), true) ?? [];
                    if (isset($match_data['pairs'])) {
                        $is_match = true;
                        $matching_info = [];
                        foreach ($match_data['pairs'] as $idx => $p) {
                            $u_ans = $user_ans[$idx] ?? '';
                            $matching_info[] = [
                                'left' => $p['left'],
                                'right' => $p['right'],
                                'user' => $u_ans,
                                'is_correct' => ($u_ans == $p['right'])
                            ];
                            if ($u_ans != $p['right']) { $is_match = false; }
                        }
                        if ($is_match) {
                            $is_benar = true;
                            $point = $bobot;
                        }
                    }
                } elseif ($s->tipe_soal == 'essai') {
                    // Essai: manual check not possible here, mark as pending
                    $is_benar = false;
                }
            }

            $total_point_earned += $point;

            $detail[] = [
                'soal_id'   => $s->id,
                'no'        => 0, // will be set below
                'tipe'      => $s->tipe_soal,
                // Hapus tag img (terutama base64) agar tidak memenuhi memory PHP dan browser saat di-loop untuk setiap siswa
                'pertanyaan'=> preg_replace('/<img[^>]*>/i', ' <span class="badge bg-secondary small"><i class="bi bi-image"></i> Gambar Disembunyikan</span> ', $s->pertanyaan),
                'jawaban_siswa' => $user_ans,
                'jawaban_benar' => $s->jawaban_benar,
                'is_benar'  => $is_benar,
                'is_partial'=> $is_partial,
                'bobot'     => $bobot,
                'point'     => $point,
                'ceklis_info' => $ceklis_info,
                'matching_info' => $matching_info ?? null,
            ];
        }
        // set nomor soal
        foreach ($detail as $idx => &$d) { $d['no'] = $idx + 1; }
        unset($d);

        // === SYNC SKOR KE DATABASE ===
        // Hitung ulang skor aktual berdasarkan soal yang ada sekarang (dinamis)
        $skor_sebenarnya = ($total_bobot > 0) ? round(($total_point_earned / $total_bobot) * 100, 2) : 0;
        
        // Jika skor di database berbeda dengan skor aktual, otomatis update!
        // Pastikan total_bobot > 0 agar skor tidak tertimpa 0 jika daftar soal tidak termuat.
        if ($total_bobot > 0 && abs((float)$h->skor - $skor_sebenarnya) > 0.01) {
            $CI =& get_instance();
            $CI->db->where('id', $h->id)->update('tbl_kuis_hasil', ['skor' => $skor_sebenarnya]);
            $h->skor = $skor_sebenarnya; // update untuk tampilan view
        }

        $detail_per_siswa[$h->siswa_nim] = [
            'nama'   => $h->nama_siswa,
            'nim'    => $h->siswa_nim,
            'skor'   => $h->skor,
            'status' => $h->status ?? '',
            'detail' => $detail,
            'total_point' => $total_point_earned,
            'total_bobot' => $total_bobot,
            'jumlah_benar' => count(array_filter($detail, function($d) { return $d['is_benar']; })),
            'jumlah_parsial' => count(array_filter($detail, function($d) { return !empty($d['is_partial']); })),
            'jumlah_salah' => count(array_filter($detail, function($d) { return !$d['is_benar'] && empty($d['is_partial']) && $d['jawaban_siswa'] !== null; })),
            'jumlah_kosong'=> count(array_filter($detail, function($d) { return $d['jawaban_siswa'] === null; })),
        ];
    }

    usort($hasil, function ($a, $b) {
        return (float) $b->skor <=> (float) $a->skor;
    });

    // === STATISTIK KETUNTASAN & EVALUASI GURU ===
    $kkm = isset($kuis->kkm) && $kuis->kkm > 0 ? (float)$kuis->kkm : 75;
    $siswa_tuntas = [];
    $siswa_remidi = [];
    $skor_list = [];
    $tier_sangat_baik = 0; // 85 - 100
    $tier_baik = 0;        // 75 - 84.99
    $tier_cukup = 0;       // 60 - 74.99
    $tier_kurang = 0;      // < 60
    $selesai_count = 0;
    $proses_count = 0;

    foreach ($hasil as $h) {
        $skor_val = (float)$h->skor;
        $skor_list[] = $skor_val;
        
        if (empty($h->waktu_selesai) || $h->waktu_selesai == '0000-00-00 00:00:00' || ($h->status ?? '') == 'proses') {
            $proses_count++;
        } else {
            $selesai_count++;
        }

        if ($skor_val >= 85) {
            $tier_sangat_baik++;
        } elseif ($skor_val >= 75) {
            $tier_baik++;
        } elseif ($skor_val >= 60) {
            $tier_cukup++;
        } else {
            $tier_kurang++;
        }

        if ($skor_val >= $kkm) {
            $siswa_tuntas[] = $h;
        } else {
            $siswa_remidi[] = $h;
        }
    }

    $count_tuntas = count($siswa_tuntas);
    $count_remidi = count($siswa_remidi);
    $persen_ketuntasan = $total_peserta > 0 ? round(($count_tuntas / $total_peserta) * 100, 1) : 0;
    $avg = $total_peserta > 0 ? round(array_sum($skor_list) / $total_peserta, 1) : 0;
    $max = !empty($skor_list) ? max($skor_list) : 0;
    $min = !empty($skor_list) ? min($skor_list) : 0;
    $rentang_nilai = round($max - $min, 1);
    $daya_serap = $avg; // skala 0-100

    // Susun Soal Kritis (Diurutkan dari tingkat kesalahan tertinggi / persen benar terendah)
    $soal_kritis = [];
    foreach ($soal as $idx => $s) {
        $a = $analisis_soal[$s->id] ?? null;
        if ($a) {
            $soal_kritis[] = [
                'id' => $s->id,
                'no' => $idx + 1,
                'pertanyaan' => $s->pertanyaan,
                'tipe' => $s->tipe_soal,
                'kunci' => $s->jawaban_benar,
                'benar' => $a['benar'],
                'total' => $a['total'],
                'persen' => round($a['persen'], 1),
                'opsi' => $a['opsi']
            ];
        }
    }
    usort($soal_kritis, function($a, $b) {
        return $a['persen'] <=> $b['persen'];
    });

    // Keputusan Pedagogis Guru berdasarkan Standar Ketuntasan Klasikal
    if ($persen_ketuntasan < 50) {
        $status_klasikal = 'Belum Tuntas Klasikal (< 50%)';
        $status_color = 'danger';
        $status_badge_bg = 'bg-danger text-white';
        $rekomendasi_guru_judul = 'Pembelajaran Remedial Klasikal (Re-teaching)';
        $rekomendasi_guru_desc = 'Ketuntasan belajar klasikal belum tercapai karena <strong>' . $count_remidi . ' dari ' . $total_peserta . ' siswa (' . (100 - $persen_ketuntasan) . '%)</strong> memperoleh nilai di bawah KKM ' . $kkm . '. Guru <strong>tidak disarankan langsung menguji ulang</strong>, melainkan wajib melakukan <strong>pembelajaran ulang secara klasikal</strong> di kelas, khususnya membedah konsep pada butir-butir soal tersulit sebelum memberikan kuis remedial.';
        $rekomendasi_guru_icon = 'bi-exclamation-triangle-fill';
        $rekomendasi_siswa_utama = 'Seluruh siswa yang belum tuntas wajib mencatat materi dan butir soal yang salah, menyimak penjelasan ulang guru di kelas, lalu mengerjakan kuis remedial sesuai jadwal.';
    } elseif ($persen_ketuntasan < 85) {
        $status_klasikal = 'Ketuntasan Menengah (50% - 84%)';
        $status_color = 'warning';
        $status_badge_bg = 'bg-warning text-dark';
        $rekomendasi_guru_judul = 'Bimbingan Kelompok Terarah & Tutor Sebaya';
        $rekomendasi_guru_desc = 'Sebagian siswa telah tuntas (' . $count_tuntas . ' siswa), namun ketuntasan klasikal belum mencapai target standar (85%). Guru direkomendasikan membentuk <strong>kelompok belajar terarah</strong> bagi ' . $count_remidi . ' siswa yang belum tuntas dengan memberdayakan ' . $count_tuntas . ' siswa yang tuntas sebagai <strong>Tutor Sebaya</strong>, kemudian memberikan remedial terfokus.';
        $rekomendasi_guru_icon = 'bi-people-fill';
        $rekomendasi_siswa_utama = 'Siswa belum tuntas mengikuti bimbingan kelompok & tutor sebaya. Siswa yang telah tuntas bertugas mendampingi rekannya serta mengerjakan pengayaan.';
    } else {
        $status_klasikal = 'Tuntas Klasikal (≥ 85%)';
        $status_color = 'success';
        $status_badge_bg = 'bg-success text-white';
        $rekomendasi_guru_judul = 'Tuntas Klasikal — Lanjut Materi & Pengayaan';
        $rekomendasi_guru_desc = 'Ketuntasan klasikal kelas telah tercapai dengan sukses (<strong>' . $persen_ketuntasan . '% tuntas</strong>). Guru dapat <strong>melanjutkan ke materi / KD berikutnya</strong>. Bagi ' . $count_remidi . ' siswa yang belum tuntas cukup diberikan program remedial mandiri terfokus.';
        $rekomendasi_guru_icon = 'bi-check-circle-fill';
        $rekomendasi_siswa_utama = 'Siswa tuntas diberikan materi tantangan pengayaan (HOTS). Siswa belum tuntas menyelesaikan tugas perbaikan secara mandiri.';
    }
?>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    $actions = '';
    if ($total_peserta > 0) {
        $actions .= '<button type="button" class="btn btn-light shadow-sm fw-bold text-primary me-2" data-bs-toggle="modal" data-bs-target="#transferNilaiModal">
            <i class="bi bi-arrow-left-right"></i> Konversi Nilai
        </button>
        <a href="' . base_url('akademik/hitung_ulang_skor_kuis/' . $kuis->id) . '" onclick="return confirm(\'Apakah Anda yakin ingin menghitung ulang skor semua siswa berdasarkan pengaturan soal yang baru?\')" class="btn btn-light shadow-sm fw-bold text-success me-2">
            <i class="bi bi-calculator"></i> Hitung Ulang Skor
        </a>
        <a href="' . base_url('akademik/reset_semua_hasil_kuis/' . $kuis->id) . '" onclick="return confirm(\'PERINGATAN BAHAYA!\\nApakah Anda benar-benar yakin ingin MENGHAPUS SELURUH HASIL EVALUASI siswa pada kuis ini?\\n\\nSemua siswa harus mengulang dari awal!\')" class="btn btn-light shadow-sm fw-bold text-danger me-2">
            <i class="bi bi-trash-fill"></i> Kosongkan Kelas
        </a>';
    }
    $cetak_url = base_url('akademik/cetak_hasil_kuis/' . $kuis->id);
    if (!empty($rombel_filter)) {
        $cetak_url .= '?rombel=' . urlencode($rombel_filter);
    }
    
    if (!empty($rombel_list) && count($rombel_list) > 0) {
        $actions .= '<form action="" method="GET" class="d-inline-block me-2 mb-2 mb-md-0">
            <select name="rombel" class="form-select border-0 shadow-sm fw-bold text-dark" style="background-color: #f8f9fa; cursor: pointer; padding-top: 0.4rem; padding-bottom: 0.4rem;" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>';
        foreach ($rombel_list as $r) {
            $selected = ($rombel_filter == $r->rombel_id) ? 'selected' : '';
            $actions .= '<option value="' . $r->rombel_id . '" ' . $selected . '>' . htmlspecialchars($r->kelas . ' - ' . $r->rombel_nama) . '</option>';
        }
        $actions .= '</select></form>';
    }

    $actions .= '<a href="' . $cetak_url . '" target="_blank" class="btn btn-light text-dark shadow-sm fw-bold border">
        <i class="bi bi-printer-fill text-primary"></i> Cetak Laporan Guru
    </a>';

    $back_url = (!empty($kuis->is_koku)) ? base_url('kokurikuler/kelola_quiz') : base_url('akademik/kuis/' . $kuis->jadwal_id);
    $title_html = '<a href="' . $back_url . '" class="btn btn-sm btn-outline-light border-0 me-2" style="border-radius: 8px;"><i class="bi bi-arrow-left fs-5"></i></a> Hasil Evaluasi Kuis 📊';

    $info_subtitle = htmlspecialchars($kuis->judul) . ' | ' . (!empty($info['nama_mapel']) ? htmlspecialchars($info['nama_mapel']) . ' • ' : '') . (!empty($info['rombel_nama']) ? htmlspecialchars($info['rombel_nama']) . ' • ' : '') . $total_peserta . ' Siswa Mengerjakan';

    $this->load->view('components/header', [
        'title' => $title_html,
        'subtitle' => $info_subtitle,
        'actions' => $actions
    ]);
    ?>

    <div id="diskualifikasi-banner-container">
        <?php if ($diskualifikasi_count > 0): ?>
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: linear-gradient(180deg, rgba(248,113,113,0.12), rgba(254,226,226,0.85));">
            <div class="d-flex align-items-start gap-3">
                <div class="bg-danger bg-opacity-20 rounded-circle p-2 text-danger d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; flex-shrink: 0;">
                    <i class="bi bi-lock-fill"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-danger mb-1">Akses Ulang Diperlukan</h6>
                    <p class="mb-0 small text-dark">
                        Terdapat <strong id="diskualifikasi-count-text"><?= $diskualifikasi_count ?></strong> siswa yang terdiskualifikasi. Guru harus membuka akses ulang agar siswa dapat melanjutkan ujian.
                    </p>
                </div>
            </div>
            <a href="<?= base_url('akademik/hapus_hasil_diskualifikasi_massal/' . $kuis->id) ?>" class="btn btn-danger fw-bold rounded-pill px-4" onclick="return confirm('Apakah Anda yakin ingin membuka akses semua siswa yang terdiskualifikasi?')">
                <i class="bi bi-unlock-fill me-1"></i> Buka Akses Semua (<span id="diskualifikasi-count-btn"><?= $diskualifikasi_count ?></span>)
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Statistik Utama Section (4 KPI Cards) -->
    <div class="row g-3 mb-4">
        <!-- KPI 1: Total Partisipasi -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-card stat-pill-hasil h-100">
                <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.68rem;">Total Partisipan</small>
                    <div class="fw-bold fs-4 text-dark"><?= $total_peserta ?> <span class="fs-6 fw-normal text-muted">Siswa</span></div>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        <span class="text-success fw-bold"><?= $selesai_count ?></span> selesai • <span class="text-warning fw-bold"><?= $proses_count ?></span> proses
                    </small>
                </div>
            </div>
        </div>

        <!-- KPI 2: Ketuntasan Klasikal -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-card stat-pill-hasil h-100">
                <div class="stat-icon-wrapper bg-<?= $status_color ?> bg-opacity-10 text-<?= $status_color ?>">
                    <i class="bi <?= $rekomendasi_guru_icon ?>"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-1">
                        <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Ketuntasan Klasikal</small>
                        <span class="badge bg-light text-dark border rounded-pill" style="font-size: 0.6rem;">KKM: <?= $kkm ?></span>
                    </div>
                    <div class="fw-bold fs-4 text-<?= $status_color ?>"><?= $persen_ketuntasan ?>%</div>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        <strong class="text-success"><?= $count_tuntas ?> Tuntas</strong> • <strong class="text-danger"><?= $count_remidi ?> Remidi</strong>
                    </small>
                </div>
            </div>
        </div>

        <!-- KPI 3: Rata-rata & Rentang Skor -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-card stat-pill-hasil h-100">
                <div class="stat-icon-wrapper bg-info bg-opacity-10 text-info">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.68rem;">Rata-rata Kelas</small>
                    <div class="fw-bold fs-4 text-dark"><?= round($avg, 1) ?> <span class="fs-6 fw-normal text-muted">/ 100</span></div>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        Maks: <strong class="text-success"><?= $max ?></strong> • Min: <strong class="text-danger"><?= $min ?></strong>
                    </small>
                </div>
            </div>
        </div>

        <!-- KPI 4: Daya Serap & Status Ketercapaian -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="p-card stat-pill-hasil h-100">
                <div class="stat-icon-wrapper bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div>
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.68rem;">Status Kelas</small>
                    <div class="fw-bold text-<?= $status_color ?>" style="font-size: 1rem; line-height: 1.2;">
                        <?= $status_klasikal ?>
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;">Daya Serap: <?= round($daya_serap, 1) ?>%</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Banner: Rekomendasi Utama Guru & Aksi Siswa -->
    <div class="card border-0 rounded-4 shadow-sm mb-4" style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%); border-left: 5px solid var(--p-<?= $status_color ?>) !important;">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge <?= $status_badge_bg ?> rounded-pill px-3 py-1 fw-bold text-uppercase">
                            <i class="bi <?= $rekomendasi_guru_icon ?> me-1"></i> Rekomendasi Guru
                        </span>
                        <h6 class="fw-bold text-dark mb-0"><?= $rekomendasi_guru_judul ?></h6>
                    </div>
                    <p class="text-muted small mb-2" style="line-height: 1.6;">
                        <?= $rekomendasi_guru_desc ?>
                    </p>
                    <div class="p-2 rounded-3 bg-light border border-dashed d-flex align-items-start gap-2">
                        <i class="bi bi-person-workspace text-primary fs-6 mt-1"></i>
                        <div class="small text-dark">
                            <strong>Rekomendasi Tindak Lanjut Siswa:</strong> <?= $rekomendasi_siswa_utama ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-column gap-2">
                        <button type="button" class="btn btn-outline-primary rounded-pill px-3 fw-bold" onclick="$('#report-tab').tab('show');">
                            <i class="bi bi-file-earmark-text me-1"></i> Buka Format Laporan Lengkap
                        </button>
                        <a href="<?= base_url('akademik/cetak_hasil_kuis/' . $kuis->id) ?>" target="_blank" class="btn btn-primary rounded-pill px-3 fw-bold text-white shadow-sm">
                            <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Resmi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nav Tabs (4 Tabs) -->
    <ul class="nav nav-tabs nav-tabs-premium" id="resultTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-view" type="button" role="tab">
                <i class="bi bi-person-lines-fill me-2"></i> Daftar Nilai & Rekomendasi Siswa
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="report-tab" data-bs-toggle="tab" data-bs-target="#report-view" type="button" role="tab">
                <i class="bi bi-clipboard2-data-fill me-2"></i> Laporan Guru & Analisis
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail-view" type="button" role="tab">
                <i class="bi bi-grid-3x3-gap-fill me-2"></i> Pengecekan Per Soal
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="analysis-tab" data-bs-toggle="tab" data-bs-target="#analysis-view" type="button" role="tab">
                <i class="bi bi-bar-chart-fill me-2"></i> Analisis Butir Soal
            </button>
        </li>
    </ul>

    <div class="tab-content" id="resultTabsContent">
        <!-- Tab 1: Daftar Nilai & Rekomendasi Siswa -->
        <div class="tab-pane fade show active" id="list-view" role="tabpanel">
            <div class="p-card table-premium shadow-sm mb-4" style="border-top: 4px solid var(--p-info);">
                <div class="card-body p-0">
                    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-light bg-opacity-50 flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Rincian Nilai & Rekomendasi Tiap Siswa</h5>
                            <small class="text-muted">Daftar peringkat, capaian nilai, dan arahan tindakan yang wajib dilakukan siswa</small>
                            <span id="quizLiveStatus" class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill ms-2">
                                Live · memeriksa nilai tiap 10 detik
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" form="formResetMassal" class="btn btn-sm btn-danger rounded-pill px-3 py-2 fw-bold" onclick="return confirm('Apakah Anda yakin ingin mereset hasil siswa yang dipilih? Mereka akan mengerjakan kuis dari awal.')" title="Reset Terpilih"><i class="bi bi-arrow-clockwise me-1"></i> Reset Terpilih</button>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2 fw-bold">Tuntas: <?= $count_tuntas ?></span>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-2 fw-bold">Remidi: <?= $count_remidi ?></span>
                            <span class="badge bg-white text-dark border rounded-pill px-3 py-2 fw-bold">KKM: <?= $kkm ?></span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <form action="<?= base_url('akademik/hapus_hasil_kuis_massal') ?>" method="post" id="formResetMassal">
                        <input type="hidden" name="kuis_id" value="<?= $kuis->id ?>">
                        <table id="tableHasil" class="table table-hover align-middle mb-0" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 40px;">
                                        <input class="form-check-input" type="checkbox" id="checkAll">
                                    </th>
                                    <th class="text-center" style="width: 60px;">Rank</th>
                                    <th class="text-start" style="min-width: 180px;">NIM & Nama Siswa</th>
                                    <th class="text-center" style="width: 100px;">Skor Akhir</th>
                                    <th class="text-start" style="min-width: 280px;">Status & Rekomendasi Siswa</th>
                                    <th class="text-center" style="width: 140px;">Waktu & Durasi</th>
                                    <th class="text-center" style="width: 180px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($hasil)): foreach ($hasil as $i => $h): 
                                    $d_siswa = $detail_per_siswa[$h->siswa_nim] ?? null;
                                    $soal_salah_siswa = [];
                                    if ($d_siswa) {
                                        foreach ($d_siswa['detail'] as $det_s) {
                                            if (!$det_s['is_benar'] && empty($det_s['is_partial'])) {
                                                $soal_salah_siswa[] = $det_s['no'];
                                            }
                                        }
                                    }
                                ?>
                                <tr data-live-result="1"
                                    data-hasil-id="<?= (int) $h->id ?>"
                                    data-score="<?= htmlspecialchars((string) $h->skor, ENT_QUOTES, 'UTF-8') ?>"
                                    data-status="<?= htmlspecialchars((string) ($h->status ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    data-finished-at="<?= htmlspecialchars((string) ($h->waktu_selesai ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                    data-violations="<?= (int) ($h->jumlah_pelanggaran ?? 0) ?>">
                                    <td class="text-center">
                                        <input class="form-check-input check-item" type="checkbox" name="hasil_ids[]" value="<?= $h->id ?>">
                                    </td>
                                    <td class="text-center">
                                        <?php if($i < 3): ?>
                                            <div class="bg-warning bg-opacity-15 text-warning rounded-circle d-inline-flex align-items-center justify-content-center fw-bold shadow-xs" style="width: 32px; height: 32px;">
                                                <?= $i+1 ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small fw-bold"><?= $i+1 ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-start">
                                        <div class="fw-bold text-dark fs-6"><?= htmlspecialchars($h->nama_siswa) ?></div>
                                        <small class="text-muted"><i class="bi bi-person-vcard me-1"></i> <?= $h->siswa_nim ?></small>
                                        <small class="text-muted ms-2"><i class="bi bi-building me-1"></i> <?= htmlspecialchars($h->nama_kelas ?? '-') ?></small>
                                    </td>
                                    <td class="text-center">
                                        <?php if($h->status == 'diskualifikasi'): ?>
                                            <div class="skor-pill bg-danger text-white shadow-sm" title="Diskualifikasi Otomatis">
                                                <i class="bi bi-exclamation-triangle-fill"></i>
                                            </div>
                                        <?php else: 
                                            $clean_skor = (float)$h->skor;
                                            $formatted_skor = (fmod($clean_skor, 1) == 0.0) ? number_format($clean_skor, 0) : number_format($clean_skor, 1);
                                        ?>
                                            <div class="skor-pill <?= $h->skor >= $kkm ? 'bg-success bg-opacity-10 text-success border border-success' : 'bg-danger bg-opacity-10 text-danger border border-danger' ?>" title="Skor: <?= $h->skor ?> / 100">
                                                <?= $formatted_skor ?>
                                            </div>
                                            <div class="text-muted fw-semibold mt-1" style="font-size: 0.72rem; letter-spacing: 0.01em;">
                                                <?= $d_siswa ? $d_siswa['total_point'] . ' / ' . $d_siswa['total_bobot'] . ' pt' : '' ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-start">
                                        <?php if($h->status == 'diskualifikasi'): ?>
                                            <span class="badge bg-danger text-white rounded-pill px-3 py-1 fw-bold mb-1">
                                                <i class="bi bi-shield-x me-1"></i> TERDISKUALIFIKASI
                                            </span>
                                            <div class="small text-danger fw-bold" style="line-height: 1.4;">
                                                <i class="bi bi-arrow-right-short"></i> Segera lapor ke guru pengampu untuk klarifikasi kendala & pembukaan akses ujian.
                                            </div>
                                        <?php elseif($h->skor >= $kkm): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-1 fw-bold mb-1">
                                                <i class="bi bi-check-circle-fill me-1"></i> TUNTAS KKM
                                            </span>
                                            <div class="small text-dark" style="line-height: 1.4;">
                                                <i class="bi bi-star-fill text-warning me-1"></i> <strong>Aksi Siswa:</strong> Diberikan modul Pengayaan tingkat lanjut (HOTS) dan dapat ditugaskan sebagai <em>Tutor Sebaya</em> bagi rekan sekelas.
                                            </div>
                                        <?php elseif($h->skor >= 60): ?>
                                            <span class="badge bg-warning bg-opacity-20 text-dark border border-warning rounded-pill px-3 py-1 fw-bold mb-1">
                                                <i class="bi bi-clock-history me-1"></i> REMEDIAL MANDIRI
                                            </span>
                                            <div class="small text-dark" style="line-height: 1.4;">
                                                <strong>Aksi Siswa:</strong> Pelajari ulang materi soal yang salah
                                                <?php if(!empty($soal_salah_siswa)): ?>
                                                    (<span class="text-danger fw-bold">Soal #<?= implode(', #', array_slice($soal_salah_siswa, 0, 3)) . (count($soal_salah_siswa) > 3 ? '...' : '') ?></span>),
                                                <?php endif; ?>
                                                konsultasikan dengan tutor sebaya, lalu ikuti kuis remedial.
                                            </div>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-1 fw-bold mb-1">
                                                <i class="bi bi-exclamation-circle-fill me-1"></i> REMEDIAL INTENSIF
                                            </span>
                                            <div class="small text-danger" style="line-height: 1.4;">
                                                <strong>Aksi Siswa:</strong> Wajib menyimak bimbingan pembelajaran ulang bersama guru, catat materi yang keliru
                                                <?php if(!empty($soal_salah_siswa)): ?>
                                                    (<strong>Soal #<?= implode(', #', array_slice($soal_salah_siswa, 0, 3)) . (count($soal_salah_siswa) > 3 ? '...' : '') ?></strong>),
                                                <?php endif; ?>
                                                dan selesaikan kuis remedial.
                                            </div>
                                        <?php endif; ?>
                                        <?php
                                        $jml_pelanggaran = isset($h->jumlah_pelanggaran) ? (int) $h->jumlah_pelanggaran : 0;
                                        if ($jml_pelanggaran > 0):
                                            $log_items = !empty($h->log_pelanggaran) ? json_decode((string) $h->log_pelanggaran, true) : [];
                                            $last_alasan = (is_array($log_items) && !empty($log_items)) ? (end($log_items)['alasan'] ?? '') : '';
                                        ?>
                                            <div class="mt-1">
                                                <span class="badge bg-warning text-dark border border-warning rounded-pill px-2 py-1" style="font-size: 0.7rem;" title="<?= htmlspecialchars($last_alasan ?: 'Terdeteksi meninggalkan halaman kuis') ?>">
                                                    <i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>Pelanggaran: <?= $jml_pelanggaran ?>x
                                                </span>
                                                <?php if ($last_alasan !== ''): ?>
                                                    <div class="text-muted mt-1" style="font-size: 0.7rem;"><?= htmlspecialchars($last_alasan) ?></div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center small text-muted">
                                        <?php if(empty($h->waktu_selesai) || $h->waktu_selesai == '0000-00-00 00:00:00' || $h->status == 'proses'): ?>
                                            <span class="badge bg-warning text-dark px-2 py-1 rounded-pill"><i class="bi bi-clock-history me-1"></i> Berlangsung</span>
                                        <?php else: ?>
                                            <div><i class="bi bi-calendar-check me-1"></i><?= date('d/m/Y', strtotime($h->waktu_selesai)) ?></div>
                                            <div class="fw-bold text-dark"><?= date('H:i', strtotime($h->waktu_selesai)) ?></div>
                                            <small class="text-muted"><i class="bi bi-stopwatch me-1"></i><?= round((strtotime($h->waktu_selesai) - strtotime($h->waktu_mulai)) / 60) ?> mnt</small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" 
                                                    data-bs-toggle="modal" data-bs-target="#modalDetail_<?= $h->siswa_nim ?>" title="Lihat Detail Jawaban & Rekomendasi">
                                                <i class="bi bi-eye-fill"></i> Detail
                                            </button>
                                            
                                            <?php if ($h->status == 'selesai'): ?>
                                                <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 fw-bold border-warning" 
                                                        onclick="openRemedialModal(<?= $h->id ?>, '<?= addslashes($h->nama_siswa) ?>')" title="Beri Akses Remedial">
                                                    <i class="bi bi-bootstrap-reboot"></i> Remedial
                                                </button>
                                            <?php elseif ($h->status == 'proses' || empty($h->waktu_selesai) || $h->waktu_selesai == '0000-00-00 00:00:00'): ?>
                                                <a href="<?= base_url('akademik/paksa_selesai_kuis/' . $h->id . '/' . $kuis->id) ?>" 
                                                   class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold" 
                                                   onclick="return confirm('Apakah Anda yakin ingin MENYELESAIKAN ujian siswa ini secara paksa? Jawaban akan langsung dikumpulkan dan dinilai.')" 
                                                   title="Selesaikan Paksa">
                                                    <i class="bi bi-check-circle-fill"></i> Selesaikan
                                                </a>
                                            <?php endif; ?>

                                            <a href="<?= base_url('akademik/hapus_hasil_kuis/' . $h->id . '/' . $kuis->id) ?>" 
                                               class="btn btn-sm <?= $h->status == 'diskualifikasi' ? 'btn-warning text-dark px-3 fw-bold' : 'btn-outline-danger px-2' ?> rounded-pill" 
                                               onclick="return confirm('Apakah Anda yakin ingin mereset hasil siswa ini agar dapat mengulang dari awal?')" 
                                               title="Reset / Buka Akses">
                                                <i class="bi bi-arrow-clockwise"></i> <?= $h->status == 'diskualifikasi' ? 'Buka Akses' : 'Reset' ?>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Laporan Guru & Analisis Pembelajaran (Official Report Format) -->
        <div class="tab-pane fade" id="report-view" role="tabpanel">
            <div class="p-card p-4 shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
                <!-- Header Dokumen Laporan -->
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom flex-wrap gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary text-white rounded-pill px-3 py-1 fw-bold text-uppercase">Format Laporan Guru</span>
                            <span class="badge bg-light text-dark border rounded-pill">Kurikulum & Asesmen</span>
                        </div>
                        <h4 class="fw-bold text-dark mb-0">Laporan Hasil Evaluasi Pembelajaran & Tindak Lanjut</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= isset($cetak_url) ? $cetak_url : base_url('akademik/cetak_hasil_kuis/' . $kuis->id) ?>" target="_blank" class="btn btn-primary rounded-pill px-4 fw-bold text-white shadow-sm">
                            <i class="bi bi-printer-fill me-2"></i> Cetak Dokumen Resmi
                        </a>
                    </div>
                </div>

                <!-- Bagian 1: Identitas Evaluasi -->
                <div class="bg-light rounded-4 p-4 mb-4 border">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                        <i class="bi bi-info-circle-fill text-primary me-2"></i>I. Identitas Pelaksanaan Evaluasi
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Satuan Pendidikan:</small>
                            <span class="fw-bold text-dark"><?= !empty($sekolah['sekolah']) ? htmlspecialchars($sekolah['sekolah']) : 'SMAN 4 TASIKMALAYA' ?></span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Mata Pelajaran:</small>
                            <span class="fw-bold text-dark"><?= !empty($info['nama_mapel']) ? htmlspecialchars($info['nama_mapel']) : '-' ?></span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Kelas / Rombel:</small>
                            <span class="fw-bold text-dark"><?= !empty($info['rombel_nama']) ? htmlspecialchars($info['rombel_nama']) : '-' ?></span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Nama Kuis / Ulangan:</small>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($kuis->judul) ?></span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Guru Pengampu:</small>
                            <span class="fw-bold text-dark"><?= !empty($info['nama_guru']) ? htmlspecialchars($info['nama_guru']) : '-' ?></span>
                            <?php if(!empty($info['nip_guru'])): ?>
                                <small class="text-muted d-block">NIP: <?= htmlspecialchars($info['nip_guru']) ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Kriteria Ketuntasan Minimal (KKM):</small>
                            <span class="badge bg-dark text-white rounded-pill px-3 py-1 fw-bold fs-6">KKM: <?= $kkm ?></span>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Rekapitulasi Capaian Ketuntasan -->
                <div class="mb-4">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                        <i class="bi bi-pie-chart-fill text-primary me-2"></i>II. Rekapitulasi Capaian Ketuntasan Belajar Klasikal
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle text-center mb-0">
                            <thead class="bg-light text-dark fw-bold" style="font-size: 0.8rem;">
                                <tr>
                                    <th rowspan="2" class="align-middle">Jumlah Peserta</th>
                                    <th colspan="2" class="bg-success bg-opacity-10 text-success">Tuntas Belajar (≥ <?= $kkm ?>)</th>
                                    <th colspan="2" class="bg-danger bg-opacity-10 text-danger">Belum Tuntas (< <?= $kkm ?>)</th>
                                    <th colspan="3">Statistik Nilai Kelas</th>
                                    <th rowspan="2" class="align-middle">Status Ketuntasan Klasikal</th>
                                </tr>
                                <tr>
                                    <th class="bg-success bg-opacity-10 text-success">Jumlah Siswa</th>
                                    <th class="bg-success bg-opacity-10 text-success">Persentase</th>
                                    <th class="bg-danger bg-opacity-10 text-danger">Jumlah Siswa</th>
                                    <th class="bg-danger bg-opacity-10 text-danger">Persentase</th>
                                    <th>Rata-rata</th>
                                    <th>Tertinggi</th>
                                    <th>Terendah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="font-size: 0.95rem;">
                                    <td class="fw-bold"><?= $total_peserta ?> Siswa</td>
                                    <td class="fw-bold text-success fs-5"><?= $count_tuntas ?></td>
                                    <td class="fw-bold text-success"><?= $persen_ketuntasan ?>%</td>
                                    <td class="fw-bold text-danger fs-5"><?= $count_remidi ?></td>
                                    <td class="fw-bold text-danger"><?= $total_peserta > 0 ? round(($count_remidi / $total_peserta) * 100, 1) : 0 ?>%</td>
                                    <td class="fw-bold"><?= $avg ?></td>
                                    <td class="fw-bold text-success"><?= $max ?></td>
                                    <td class="fw-bold text-danger"><?= $min ?></td>
                                    <td>
                                        <span class="badge <?= $status_badge_bg ?> rounded-pill px-3 py-2 fw-bold">
                                            <?= $status_klasikal ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bagian 3: Distribusi Nilai Siswa -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-6">
                        <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                            <i class="bi bi-bar-chart-steps text-primary me-2"></i>III. Distribusi Interval Nilai
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle text-center mb-0" style="font-size: 0.85rem;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Rentang Nilai</th>
                                        <th>Predikat</th>
                                        <th>Jumlah Siswa</th>
                                        <th>Persentase</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">85 - 100</td>
                                        <td><span class="badge bg-success rounded-pill">A (Sangat Baik)</span></td>
                                        <td class="fw-bold"><?= $tier_sangat_baik ?></td>
                                        <td><?= $total_peserta > 0 ? round(($tier_sangat_baik / $total_peserta) * 100, 1) : 0 ?>%</td>
                                        <td class="small text-success fw-bold">Tuntas (Pengayaan)</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">75 - 84</td>
                                        <td><span class="badge bg-primary rounded-pill">B (Baik)</span></td>
                                        <td class="fw-bold"><?= $tier_baik ?></td>
                                        <td><?= $total_peserta > 0 ? round(($tier_baik / $total_peserta) * 100, 1) : 0 ?>%</td>
                                        <td class="small text-primary fw-bold">Tuntas KKM</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">60 - 74</td>
                                        <td><span class="badge bg-warning text-dark rounded-pill">C (Cukup)</span></td>
                                        <td class="fw-bold"><?= $tier_cukup ?></td>
                                        <td><?= $total_peserta > 0 ? round(($tier_cukup / $total_peserta) * 100, 1) : 0 ?>%</td>
                                        <td class="small text-warning-emphasis fw-bold">Remedial Mandiri</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">< 60</td>
                                        <td><span class="badge bg-danger rounded-pill">D/E (Kurang)</span></td>
                                        <td class="fw-bold"><?= $tier_kurang ?></td>
                                        <td><?= $total_peserta > 0 ? round(($tier_kurang / $total_peserta) * 100, 1) : 0 ?>%</td>
                                        <td class="small text-danger fw-bold">Remedial Intensif</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h6 class="fw-bold text-dark text-uppercase mb-3" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                            <i class="bi bi-lightbulb-fill text-warning me-2"></i>IV. Keputusan Tindak Lanjut Guru (Permendikbud)
                        </h6>
                        <div class="p-3 bg-light rounded-4 border">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge <?= $status_badge_bg ?> rounded-pill px-3 py-1 fw-bold"><?= $rekomendasi_guru_judul ?></span>
                            </div>
                            <p class="small text-dark mb-2" style="line-height: 1.6;">
                                <?= $rekomendasi_guru_desc ?>
                            </p>
                            <hr class="my-2 opacity-10">
                            <div class="small text-secondary">
                                <strong class="text-dark d-block mb-1"><i class="bi bi-check2-square text-success me-1"></i>Rencana Langkah Operasional Guru:</strong>
                                <ol class="ps-3 mb-0" style="line-height: 1.7;">
                                    <li>Membahas butir-butir soal yang memiliki tingkat kesalahan tertinggi pada pertemuan tatap muka berikutnya.</li>
                                    <li>Menugaskan siswa yang telah tuntas sebagai Tutor Sebaya bagi kelompok remedial.</li>
                                    <li>Membuka sesi tes kuis remedial terfokus bagi seluruh siswa dengan nilai < <?= $kkm ?>.</li>
                                    <li>Mendokumentasikan hasil remedial dan mengonversikan nilai akhir ke buku Rekap Nilai Siswa.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian 4: Diagnosis Butir Soal Kritis -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark text-uppercase mb-0" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                            <i class="bi bi-exclamation-octagon-fill text-danger me-2"></i>V. Diagnosis Butir Soal Kritis (Materi Wajib Diajarkan Ulang)
                        </h6>
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3 py-1 small">
                            Tingkat Kesalahan Tertinggi
                        </span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-0" style="font-size: 0.85rem;">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th style="width: 50px;">No</th>
                                    <th style="width: 70px;">Butir</th>
                                    <th class="text-start">Pertanyaan / Topik Pembelajaran</th>
                                    <th style="width: 100px;">Kunci</th>
                                    <th style="width: 130px;">Tingkat Benar</th>
                                    <th style="width: 180px;">Analisis Distraktor</th>
                                    <th class="text-start" style="min-width: 200px;">Rekomendasi Penanganan Guru</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $top_kritis = array_slice($soal_kritis, 0, 5);
                                if (!empty($top_kritis)): 
                                    foreach ($top_kritis as $k_idx => $sk): 
                                        $sk_color = $sk['persen'] > 70 ? 'success' : ($sk['persen'] > 40 ? 'warning' : 'danger');
                                        // Cari opsi paling mengecoh selain kunci
                                        $top_distraktor = '';
                                        $dist_count = 0;
                                        if (!empty($sk['opsi'])) {
                                            foreach ($sk['opsi'] as $o_name => $o_cnt) {
                                                if (strpos($sk['kunci'], $o_name) === false && $o_cnt > $dist_count) {
                                                    $dist_count = $o_cnt;
                                                    $top_distraktor = $o_name;
                                                }
                                            }
                                        }
                                ?>
                                <tr>
                                    <td class="text-center fw-bold text-muted"><?= $k_idx + 1 ?></td>
                                    <td class="text-center fw-bold text-primary">#<?= $sk['no'] ?></td>
                                    <td class="text-start">
                                        <div class="fw-medium text-dark"><?= strip_tags($sk['pertanyaan']) ?></div>
                                        <span class="badge bg-light text-secondary border small mt-1"><?= strtoupper(str_replace('_', ' ', $sk['tipe'])) ?></span>
                                    </td>
                                    <td class="text-center fw-bold text-success"><?= htmlspecialchars($sk['kunci']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $sk_color ?> bg-opacity-10 text-<?= $sk_color ?> border border-<?= $sk_color ?> rounded-pill px-2 py-1 fw-bold">
                                            <?= $sk['persen'] ?>% Benar
                                        </span>
                                        <small class="text-muted d-block mt-1"><?= $sk['benar'] ?>/<?= $sk['total'] ?> Siswa</small>
                                    </td>
                                    <td class="text-center small">
                                        <?php if (!empty($top_distraktor) && $dist_count > 0): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Opsi <?= $top_distraktor ?> (<?= $dist_count ?> siswa)</span>
                                            <small class="text-muted d-block mt-1">Banyak terjebak di opsi ini</small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-start small">
                                        <?php if ($sk['persen'] < 40): ?>
                                            <span class="text-danger fw-bold"><i class="bi bi-x-circle me-1"></i>Materi Kritis:</span> Wajib diajarkan ulang secara komprehensif di depan kelas dengan contoh soal kontekstual.
                                        <?php elseif ($sk['persen'] < 70): ?>
                                            <span class="text-warning-emphasis fw-bold"><i class="bi bi-exclamation-circle me-1"></i>Materi Sedang:</span> Berikan latihan tambahan serta perjelas perbedaan konsep dengan opsi distraktor.
                                        <?php else: ?>
                                            <span class="text-success fw-bold"><i class="bi bi-check-circle me-1"></i>Sudah Dikuasai:</span> Cukup review singkat sebagai penguatan.
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">Belum ada data butir soal.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bagian 5: Lembar Pengesahan Laporan Guru -->
                <div class="p-4 bg-white rounded-4 border mt-4">
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted d-block">Mengetahui,</small>
                            <span class="fw-bold text-dark d-block mb-5">Kepala Sekolah</span>
                            <span class="fw-bold text-dark text-decoration-underline"><?= !empty($sekolah['kepsek']) ? htmlspecialchars($sekolah['kepsek']) : 'Kepala Sekolah' ?></span>
                            <small class="text-muted d-block">NIP. <?= !empty($sekolah['nip']) ? htmlspecialchars($sekolah['nip']) : '_________________________' ?></small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Tasikmalaya, <?= date('d F Y') ?></small>
                            <span class="fw-bold text-dark d-block mb-5">Guru Mata Pelajaran</span>
                            <span class="fw-bold text-dark text-decoration-underline"><?= !empty($info['nama_guru']) ? htmlspecialchars($info['nama_guru']) : 'Guru Pengampu' ?></span>
                            <small class="text-muted d-block">NIP. <?= !empty($info['nip_guru']) ? htmlspecialchars($info['nip_guru']) : '_________________________' ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Pengecekan Point Per Soal -->
        <div class="tab-pane fade" id="detail-view" role="tabpanel">
            <div class="p-card p-4 shadow-sm mb-4" style="border-top: 4px solid var(--p-primary);">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-grid-3x3-gap-fill text-primary me-2"></i>Pengecekan Point Per Soal</h5>
                        <small class="text-muted">Matriks jawaban seluruh siswa — klik nama siswa untuk detail lengkap</small>
                    </div>
                </div>

                <?php if (empty($hasil) || empty($soal)): ?>
                    <div class="text-center py-5">
                        <div class="opacity-25 mb-3"><i class="bi bi-grid-3x3 display-3 text-muted"></i></div>
                        <h6 class="text-muted fw-bold">Belum Ada Data</h6>
                        <p class="text-muted small mb-0">Data pengecekan per soal akan muncul setelah ada siswa yang mengerjakan kuis.</p>
                    </div>
                <?php else: ?>

                <!-- Legend -->
                <div class="d-flex gap-3 mb-4 flex-wrap">
                    <div class="d-flex align-items-center gap-2"><span class="matrix-cell m-benar" style="width:24px;height:24px;font-size:0.65rem;"><i class="bi bi-check"></i></span><small class="text-muted fw-bold">Benar</small></div>
                    <div class="d-flex align-items-center gap-2"><span class="matrix-cell m-parsial" style="width:24px;height:24px;font-size:0.65rem;"><i class="bi bi-dash"></i></span><small class="text-muted fw-bold">Parsial</small></div>
                    <div class="d-flex align-items-center gap-2"><span class="matrix-cell m-salah" style="width:24px;height:24px;font-size:0.65rem;"><i class="bi bi-x"></i></span><small class="text-muted fw-bold">Salah</small></div>
                    <div class="d-flex align-items-center gap-2"><span class="matrix-cell m-kosong" style="width:24px;height:24px;font-size:0.65rem;">-</span><small class="text-muted fw-bold">Kosong</small></div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0 align-middle" style="font-size: 0.8rem;">
                        <thead>
                            <tr class="bg-light">
                                <th class="text-center" style="min-width:40px;">#</th>
                                <th class="text-start" style="min-width:180px;">Nama Siswa</th>
                                <?php foreach ($soal as $idx => $s): ?>
                                    <th class="text-center" style="min-width:50px;" title="<?= strip_tags($s->pertanyaan) ?>">
                                        <span class="d-block fw-bold">S<?= $idx+1 ?></span>
                                        <small class="text-muted" style="font-size:0.6rem;">(<?= isset($s->bobot) ? $s->bobot : 1 ?>pt)</small>
                                    </th>
                                <?php endforeach; ?>
                                <th class="text-center bg-primary bg-opacity-10" style="min-width:70px;">Total</th>
                                <th class="text-center" style="min-width:80px;">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hasil as $rank => $h): 
                                $d = $detail_per_siswa[$h->siswa_nim] ?? null;
                                if (!$d) continue;
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?= $rank+1 ?></td>
                                <td>
                                    <a href="#" class="text-decoration-none text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#modalDetail_<?= $h->siswa_nim ?>">
                                        <?= htmlspecialchars($h->nama_siswa) ?>
                                    </a>
                                    <br><small class="text-muted"><?= $h->siswa_nim ?></small>
                                </td>
                                <?php foreach ($d['detail'] as $det): ?>
                                    <td class="text-center p-1">
                                        <?php if ($det['jawaban_siswa'] === null): ?>
                                            <span class="matrix-cell m-kosong">-</span>
                                        <?php elseif ($det['is_benar']): ?>
                                            <span class="matrix-cell m-benar" title="Jawaban: <?= is_array($det['jawaban_siswa']) ? implode(',', $det['jawaban_siswa']) : htmlspecialchars($det['jawaban_siswa']) ?>"><?= $det['bobot'] ?></span>
                                        <?php elseif (!empty($det['is_partial'])): ?>
                                            <span class="matrix-cell m-parsial" title="Parsial: <?= $det['point'] ?>pt | Jawaban: <?= is_array($det['jawaban_siswa']) ? implode(',', $det['jawaban_siswa']) : htmlspecialchars($det['jawaban_siswa']) ?>"><?= $det['point'] ?></span>
                                        <?php else: ?>
                                            <span class="matrix-cell m-salah" title="Jawaban: <?= is_array($det['jawaban_siswa']) ? implode(',', $det['jawaban_siswa']) : htmlspecialchars($det['jawaban_siswa']) ?>">0</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="text-center fw-bold bg-primary bg-opacity-10"><?= $d['total_point'] ?>/<?= $d['total_bobot'] ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $h->skor >= $kkm ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-2 fw-bold"><?= (fmod((float)$h->skor, 1) == 0.0) ? number_format($h->skor, 0) : number_format($h->skor, 1) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php endif; ?>
            </div>
        </div>

        <!-- Tab 3: Analisis Butir Soal -->
        <div class="tab-pane fade" id="analysis-view" role="tabpanel">
            <div class="p-card p-4 shadow-sm mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <h5 class="fw-bold text-dark mb-0">Analisis Kemudahan Soal & Distraktor</h5>
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh Analisis
                    </button>
                </div>
                
                <?php if (empty($hasil)): ?>
                    <div class="text-center py-5">
                        <div class="opacity-25 mb-3"><i class="bi bi-bar-chart-line display-3 text-muted"></i></div>
                        <h6 class="text-muted fw-bold">Data Analisis Kosong</h6>
                        <p class="text-muted small mb-0">Belum ada siswa yang mengerjakan atau kelas baru saja dikosongkan.<br>Analisis butir soal akan otomatis dibuat ketika ada siswa yang telah selesai ujian.</p>
                    </div>
                <?php elseif (empty($soal)): ?>
                    <p class="text-center py-5 text-muted">Belum ada data soal untuk dianalisis.</p>
                <?php else: foreach ($soal as $i => $s): 
                    $data = $analisis_soal[$s->id];
                    $persen = round($data['persen'], 1);
                    $color = ($persen > 70) ? 'var(--p-success)' : (($persen > 40) ? 'var(--p-warning)' : 'var(--p-danger)');
                ?>
                    <div class="analysis-row">
                        <div class="row align-items-center">
                            <div class="col-md-7">
                                <div class="d-flex gap-3 align-items-start">
                                    <div class="outfit fw-bold text-muted opacity-50">#<?= $i+1 ?></div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-2"><?= $s->pertanyaan ?></h6>
                                        <div class="d-flex gap-2">
                                            <span class="badge bg-light text-dark border small rounded-pill"><?= strtoupper(str_replace('_', ' ', $s->tipe_soal)) ?></span>
                                            <span class="badge bg-light text-primary border small rounded-pill">Kunci: <?= $s->jawaban_benar ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.6rem;">Tingkat Keberhasilan</small>
                                <h4 class="fw-bold mb-0" style="color: <?= $color ?>;"><?= $persen ?>%</h4>
                                <small class="text-muted"><?= $data['benar'] ?>/<?= $data['total'] ?> Benar</small>
                            </div>
                            <div class="col-md-3">
                                <div class="difficulty-bar">
                                    <div class="difficulty-fill" style="width: <?= $persen ?>%; background: <?= $color ?>;"></div>
                                </div>
                                <small class="text-muted mt-1 d-block text-center" style="font-size: 0.75rem;">
                                    <?= ($persen > 70) ? 'Banyak siswa paham' : (($persen > 40) ? 'Kurang dimengerti' : 'Sangat Sulit / Perlu review') ?>
                                </small>
                            </div>
                        </div>
                        
                        <!-- Pola Jawaban (Distraktor) -->
                        <?php if ($s->tipe_soal !== 'isian'): ?>
                            <div class="mt-3 p-3 bg-light rounded-4">
                                <small class="text-muted d-block fw-bold mb-2 text-uppercase" style="font-size: 0.6rem;">Pola Distribusi Jawaban:</small>
                                <div class="d-flex gap-4 flex-wrap">
                                    <?php foreach(['A','B','C','D','E'] as $o): 
                                        if(!$s->{'opsi_'.strtolower($o)}) continue;
                                        $count = $data['opsi'][$o];
                                        $is_key = (strpos($s->jawaban_benar, $o) !== false);
                                    ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge <?= $is_key ? 'bg-success' : 'bg-white text-dark border' ?> rounded-circle" style="width:25px; height:25px; padding: 5px;"><?= $o ?></span>
                                            <span class="fw-bold" style="font-size: 0.9rem;"><?= $count ?> <small class="text-muted">Siswa</small></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; endif; ?>
                
                <div class="alert alert-warning rounded-4 mt-4 border-0 small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Info:</strong> Analisis butir soal hanya tersedia untuk data hasil pengerjaan kuis terbaru setelah fitur ini diaktifkan. Data lama mungkin tidak menampilkan distribusi jawaban.
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($total_peserta > 0): ?>
<!-- Modal Transfer Nilai -->
<div class="modal fade" id="transferNilaiModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header bg-primary bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-box-arrow-in-right me-2"></i> Konversi ke Nilai Utama</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('akademik/transfer_nilai_kuis') ?>" method="POST">
                <div class="modal-body p-4">
                    <p class="text-secondary small mb-4">Anda dapat mentransfer seluruh perolehan nilai siswa pada Kuis ini secara otomatis ke buku <strong class="text-dark">Rekap Nilai Siswa</strong> tanpa perlu input ulang manual.</p>
                    
                    <input type="hidden" name="kuis_id" value="<?= $kuis->id ?>">
                    
                    <div class="mb-3">
                        <label class="fw-bold mb-2 text-dark small text-uppercase">Pilih Kolom Tujuan</label>
                        <select name="kolom_tujuan" class="form-select form-select-lg fw-bold border-2" required>
                            <option value="">-- Tentukan Tujuan Evaluasi --</option>
                            <optgroup label="Kelompok Tugas">
                                <option value="tugas1">Tugas / Latihan 1 (T1)</option>
                                <option value="tugas2">Tugas / Latihan 2 (T2)</option>
                                <option value="tugas3">Tugas / Latihan 3 (T3)</option>
                                <option value="tugas4">Tugas / Latihan 4 (T4)</option>
                            </optgroup>
                            <optgroup label="Ulangan Harian">
                                <option value="uh1">Ulangan Harian 1 (H1)</option>
                                <option value="uh2">Ulangan Harian 2 (H2)</option>
                            </optgroup>
                            <optgroup label="Ujian Semeser">
                                <option value="uts">Ujian Tengah Semester (UTS)</option>
                                <option value="uas">Ujian Akhir Semester (UAS)</option>
                            </optgroup>
                        </select>
                    </div>
                    
                    <div class="alert alert-warning border-0 small mb-0 rounded-4 mt-4">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> <span class="fw-bold text-dark">Data ditimpa</span><br>
                        Apabila ada nilai sebelumnya pada kolom yang dipilih, nilainya akan berubah mengikuti skor kuis ini.
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="this.innerHTML='<span class=\'spinner-border spinner-border-sm\'></span> Loading...';">Mulai Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php /* === Modal Detail Per Siswa === */ ?>
<?php foreach ($hasil as $h): 
    $d = $detail_per_siswa[$h->siswa_nim] ?? null;
    if (!$d) continue;
    $persen_benar = count($soal) > 0 ? round(($d['jumlah_benar'] / count($soal)) * 100) : 0;
    $ring_color = $persen_benar >= 75 ? 'var(--p-success)' : ($persen_benar >= 50 ? 'var(--p-warning)' : 'var(--p-danger)');
?>
<div class="modal fade" id="modalDetail_<?= $h->siswa_nim ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0" style="border-radius: 24px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white;">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-20 rounded-4 p-2">
                        <i class="bi bi-person-check-fill fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><?= htmlspecialchars($d['nama']) ?></h5>
                        <small class="opacity-75"><i class="bi bi-person-vcard me-1"></i><?= $d['nim'] ?> — Rincian Jawaban Per Soal</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 modal-detail-body" style="background: #f8fafc;">
                <!-- Summary Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-2 text-center">
                        <div class="p-3 bg-white rounded-4 shadow-sm h-100">
                            <div class="summary-ring mx-auto" style="border-color: <?= $ring_color ?>; color: <?= $ring_color ?>;">
                                <?= $persen_benar ?>%
                            </div>
                            <small class="text-muted fw-bold text-uppercase" style="font-size:0.65rem;">Ketepatan</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-2 text-center">
                        <div class="p-3 bg-white rounded-4 shadow-sm h-100">
                            <div class="fs-2 fw-bold text-success mb-1"><?= $d['jumlah_benar'] ?></div>
                            <small class="text-muted fw-bold text-uppercase" style="font-size:0.65rem;">Benar</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-2 text-center">
                        <div class="p-3 bg-white rounded-4 shadow-sm h-100">
                            <div class="fs-2 fw-bold text-warning mb-1"><?= $d['jumlah_parsial'] ?? 0 ?></div>
                            <small class="text-muted fw-bold text-uppercase" style="font-size:0.65rem;">Parsial</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-2 text-center">
                        <div class="p-3 bg-white rounded-4 shadow-sm h-100">
                            <div class="fs-2 fw-bold text-danger mb-1"><?= $d['jumlah_salah'] ?></div>
                            <small class="text-muted fw-bold text-uppercase" style="font-size:0.65rem;">Salah</small>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 text-center">
                        <div class="p-3 bg-white rounded-4 shadow-sm h-100">
                            <div class="fs-2 fw-bold" style="color: var(--p-primary);"><?= $d['total_point'] ?><small class="fs-6 text-muted">/ <?= $d['total_bobot'] ?></small></div>
                            <small class="text-muted fw-bold text-uppercase" style="font-size:0.65rem;">Total Point</small>
                        </div>
                    </div>
                </div>

                <!-- Rekomendasi Khusus Siswa Ini -->
                <?php
                    $soal_salah_m = [];
                    foreach ($d['detail'] as $det_m) {
                        if (!$det_m['is_benar'] && empty($det_m['is_partial'])) {
                            $soal_salah_m[] = $det_m['no'];
                        }
                    }
                    $is_lulus_m = ($h->skor >= $kkm);
                ?>
                <div class="card border-0 rounded-4 shadow-sm mb-4" style="background: <?= $is_lulus_m ? '#ecfdf5' : '#fff1f2' ?>; border-left: 5px solid <?= $is_lulus_m ? 'var(--p-success)' : 'var(--p-danger)' ?> !important;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle p-2 d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 42px; height: 42px; background: <?= $is_lulus_m ? 'var(--p-success)' : 'var(--p-danger)' ?>;">
                                <i class="bi <?= $is_lulus_m ? 'bi-patch-check-fill' : 'bi-exclamation-triangle-fill' ?> fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-1">
                                    <h6 class="fw-bold mb-0 text-dark">Rekomendasi Tindak Lanjut Siswa Ini</h6>
                                    <span class="badge <?= $is_lulus_m ? 'bg-success' : 'bg-danger' ?> rounded-pill px-3 py-1 fw-bold">
                                        <?= $is_lulus_m ? 'TUNTAS KKM (' . $h->skor . ')' : 'BELUM TUNTAS KKM (' . $h->skor . ')' ?>
                                    </span>
                                </div>
                                <div class="small text-dark mb-2" style="line-height: 1.6;">
                                    <?php if ($is_lulus_m): ?>
                                        Siswa telah mencapai standar KKM <?= $kkm ?> dengan perolehan skor <strong><?= $h->skor ?></strong>. 
                                        <strong>Rekomendasi:</strong> Diberikan penugasan <strong>Pengayaan tingkat lanjut (soal tipe HOTS)</strong> dan dapat diberdayakan sebagai <strong>Tutor Sebaya</strong> untuk membimbing rekan-rekan sekelas yang belum tuntas.
                                    <?php else: ?>
                                        Siswa memperoleh skor <strong><?= $h->skor ?></strong> (belum mencapai batas KKM <?= $kkm ?>). 
                                        <strong>Rekomendasi:</strong> Siswa <strong>wajib mengikuti program Remedial</strong>. Siswa harus mempelajari kembali materi pada butir-butir soal yang salah/kosong sebelum mengulang kuis.
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($soal_salah_m)): ?>
                                    <div class="pt-2 border-top border-secondary border-opacity-10 d-flex align-items-center gap-2 flex-wrap">
                                        <small class="fw-bold text-dark">Butir Soal yang Wajib Dipelajari Ulang (<?= count($soal_salah_m) ?> Soal):</small>
                                        <div class="d-flex flex-wrap gap-1">
                                            <?php foreach ($soal_salah_m as $sm_no): ?>
                                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger small">Soal #<?= $sm_no ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (($h->status ?? '') === 'diskualifikasi'): ?>
                <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-danger bg-opacity-20 rounded-circle p-2 text-danger d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; flex-shrink: 0;">
                            <i class="bi bi-lock-fill"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-danger mb-1">Siswa Terdiskualifikasi</h6>
                            <p class="mb-0 small text-dark">
                                Akses siswa ini dikunci karena pelanggaran. Guru harus membuka akses ulang dengan tombol <strong>Buka Akses Ulang</strong> agar siswa dapat melanjutkan ujian.
                            </p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Per-Question Detail -->
                <?php foreach ($d['detail'] as $det): 
                    // Determine status for display
                    if ($det['jawaban_siswa'] === null) {
                        $status_class = 'kosong';
                        $point_class = 'empty';
                    } elseif ($det['is_benar']) {
                        $status_class = 'benar';
                        $point_class = 'earned';
                    } elseif (!empty($det['is_partial'])) {
                        $status_class = 'parsial';
                        $point_class = 'partial';
                    } else {
                        $status_class = 'salah';
                        $point_class = 'lost';
                    }

                    $jawaban_display = '';
                    if ($det['jawaban_siswa'] === null) {
                        $jawaban_display = '<span class="text-muted fst-italic">Tidak dijawab</span>';
                    } elseif (is_array($det['jawaban_siswa'])) {
                        $jawaban_display = implode(', ', $det['jawaban_siswa']);
                    } else {
                        $jawaban_display = htmlspecialchars($det['jawaban_siswa']);
                    }
                ?>
                <div class="detail-soal-card <?= $status_class ?>">
                    <div class="d-flex align-items-start gap-3">
                        <div class="point-badge <?= $point_class ?>">
                            <?php if ($det['jawaban_siswa'] === null): ?>
                                <i class="bi bi-dash"></i>
                            <?php elseif ($det['is_benar']): ?>
                                +<?= $det['point'] ?>
                            <?php elseif (!empty($det['is_partial'])): ?>
                                +<?= $det['point'] ?>
                            <?php else: ?>
                                0
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge bg-light text-dark border rounded-pill small me-2">Soal #<?= $det['no'] ?></span>
                                    <span class="badge bg-light text-primary border rounded-pill small"><?= strtoupper(str_replace('_', ' ', $det['tipe'])) ?></span>
                                    <span class="badge bg-light text-muted border rounded-pill small">Bobot: <?= $det['bobot'] ?> pt</span>
                                </div>
                                <?php if ($det['is_benar']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3"><i class="bi bi-check-circle-fill me-1"></i>Benar Sempurna</span>
                                <?php elseif (!empty($det['is_partial'])): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3"><i class="bi bi-exclamation-circle-fill me-1"></i>Parsial (+<?= $det['point'] ?>pt)</span>
                                <?php elseif ($det['jawaban_siswa'] !== null): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3"><i class="bi bi-x-circle-fill me-1"></i>Salah</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted rounded-pill px-3"><i class="bi bi-dash-circle me-1"></i>Kosong</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-dark small mb-2" style="line-height:1.6;"><?= $det['pertanyaan'] ?></div>
                            <?php if ($det['tipe'] == 'matching' && !empty($det['matching_info'])): ?>
                                <div class="p-3 bg-light rounded-3 mt-2">
                                    <small class="text-muted fw-bold text-uppercase d-block mb-2" style="font-size:0.6rem;">Rincian Pasangan (Matching)</small>
                                    <div class="d-flex flex-column gap-2">
                                        <?php foreach ($det['matching_info'] as $mi): ?>
                                            <div class="d-flex justify-content-between align-items-center bg-white p-2 border rounded-2 shadow-sm">
                                                <div class="fw-bold text-dark small" style="width: 35%;"><?= htmlspecialchars($mi['left']) ?></div>
                                                <div class="text-muted small px-2"><i class="bi bi-arrow-right"></i></div>
                                                <div class="text-end small" style="width: 55%;">
                                                    <div class="fw-bold <?= $mi['is_correct'] ? 'text-success' : 'text-danger' ?>"><?= htmlspecialchars($mi['user'] ?: '(Kosong)') ?></div>
                                                    <?php if (!$mi['is_correct']): ?>
                                                        <div class="text-success" style="font-size:0.65rem;">Kunci: <?= htmlspecialchars($mi['right']) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ms-2">
                                                    <?php if ($mi['is_correct']): ?>
                                                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-x-circle-fill text-danger fs-5"></i>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="p-2 rounded-3 bg-light">
                                            <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size:0.6rem;">Jawaban Siswa</small>
                                            <span class="fw-bold <?= $det['is_benar'] ? 'text-success' : (!empty($det['is_partial']) ? 'text-warning' : 'text-danger') ?>"><?= $jawaban_display ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-2 rounded-3 bg-success bg-opacity-10">
                                            <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size:0.6rem;">Kunci Jawaban</small>
                                            <span class="fw-bold text-success"><?= htmlspecialchars($det['jawaban_benar']) ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php /* === Breakdown Ceklis Scoring === */ ?>
                            <?php if ($det['tipe'] == 'ceklis' && !empty($det['ceklis_info'])): 
                                $ci = $det['ceklis_info'];
                            ?>
                            <div class="ceklis-breakdown mt-2">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-calculator text-warning"></i>
                                    <strong class="text-dark">Perhitungan Skor Ceklis</strong>
                                </div>
                                <div class="text-muted" style="line-height:1.8;">
                                    Point per ceklis = <strong class="text-dark"><?= $det['bobot'] ?> ÷ <?= $ci['jumlah_kunci'] ?> = <?= $ci['ppc'] ?> pt</strong><br>
                                    Ceklis benar: <strong class="text-success"><?= $ci['benar'] ?></strong> | 
                                    Ceklis salah: <strong class="text-danger"><?= $ci['salah'] ?></strong>
                                    <?php if ($ci['salah'] > 0): ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill ms-1" style="font-size:0.7rem;"><i class="bi bi-exclamation-triangle-fill me-1"></i>Penalti!</span>
                                    <?php endif; ?>
                                    <br>
                                    Rumus: (<strong><?= $ci['benar'] ?></strong> - <strong class="text-danger"><?= $ci['salah'] ?></strong>) × <?= $ci['ppc'] ?> = <strong class="<?= $ci['raw'] > 0 ? 'text-success' : 'text-danger' ?>"><?= $ci['raw'] ?></strong>
                                    <?php if ($ci['raw'] < 0): ?>
                                        → dibulatkan ke <strong class="text-dark">0</strong> (minimum)
                                    <?php endif; ?>
                                    <br>
                                    <span class="fw-bold text-dark">Point diperoleh: <?= $det['point'] ?> / <?= $det['bobot'] ?> pt</span>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="modal-footer border-0 bg-white p-3">
                <div class="d-flex justify-content-between w-100 align-items-center flex-wrap gap-2">
                    <div class="text-muted small"><i class="bi bi-info-circle me-1"></i>Skor akhir sistem: <strong class="text-dark"><?= $h->skor ?></strong> (KKM: <?= $kkm ?>)</div>
                    <div class="d-flex gap-2">
                        <?php if ($h->skor < $kkm && ($h->status ?? '') == 'selesai'): ?>
                            <button type="button" class="btn btn-warning text-dark rounded-pill px-3 fw-bold" onclick="bootstrap.Modal.getInstance(document.getElementById('modalDetail_<?= $h->siswa_nim ?>')).hide(); openRemedialModal(<?= $h->id ?>, '<?= addslashes($h->nama_siswa) ?>');">
                                <i class="bi bi-bootstrap-reboot me-1"></i> Beri Akses Remedial
                            </button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Remedial -->
<div class="modal fade" id="modalRemedial" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 bg-warning bg-opacity-10 py-4">
                <div class="d-flex align-items-center">
                    <div class="bg-warning text-dark p-3 rounded-circle me-3">
                        <i class="bi bi-bootstrap-reboot fs-3"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-1">Beri Akses Remedial</h5>
                        <p class="mb-0 text-muted small">Siswa: <strong id="remedial_siswa_nama" class="text-dark"></strong></p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted small mb-4">Aksi ini akan mereset nilai sebelumnya (diarsipkan) dan mengizinkan siswa mengerjakan ulang kuis reguler ini. Tentukan batas waktu remedial untuk siswa ini.</p>
                <form id="formRemedial">
                    <input type="hidden" id="remedial_hasil_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Batas Waktu Remedial</label>
                        <input type="datetime-local" id="remedial_waktu_selesai" class="form-control form-control-lg bg-light border-0 rounded-4" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 rounded-pill py-3 fw-bold text-dark shadow-sm">
                        Simpan & Buka Akses
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openRemedialModal(hasil_id, siswa_nama) {
        document.getElementById('remedial_hasil_id').value = hasil_id;
        document.getElementById('remedial_siswa_nama').innerText = siswa_nama;
        
        // Default time is 24 hours from now
        let defaultTime = new Date();
        defaultTime.setHours(defaultTime.getHours() + 24);
        
        // Format to YYYY-MM-DDThh:mm
        let tzoffset = (new Date()).getTimezoneOffset() * 60000;
        let localISOTime = (new Date(defaultTime - tzoffset)).toISOString().slice(0, 16);
        document.getElementById('remedial_waktu_selesai').value = localISOTime;

        let modal = new bootstrap.Modal(document.getElementById('modalRemedial'));
        modal.show();
    }

    document.getElementById('formRemedial').addEventListener('submit', function(e) {
        e.preventDefault();
        
        let hasil_id = document.getElementById('remedial_hasil_id').value;
        let waktu_selesai = document.getElementById('remedial_waktu_selesai').value;
        let btn = this.querySelector('button[type="submit"]');
        let originalText = btn.innerHTML;
        
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
        btn.disabled = true;

        $.ajax({
            url: '<?= base_url("akademik/beri_remedial_ajax") ?>',
            type: 'POST',
            data: {
                hasil_id: hasil_id,
                waktu_selesai: waktu_selesai
            },
            dataType: 'json',
            success: function(response) {
                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Gagal!', response.message, 'error');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            },
            error: function(xhr) {
                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Terjadi kesalahan sistem.';
                Swal.fire('Error!', message, 'error');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    });

    $(document).ready(function () {
        var table = $('#tableHasil').DataTable({
            paging: true,
            pageLength: 25,
            stateSave: true,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            columnDefs: [{ orderable: false, targets: 0 }],
            language: {
                search: "Cari Siswa:",
                lengthMenu: "_MENU_",
                info: "Total _TOTAL_ peserta ditemukan",
                emptyTable: "Belum ada data partisipan kuis ini.",
                zeroRecords: "Tidak ada data siswa yang cocok.",
                paginate: {
                    previous: "<i class='bi bi-chevron-left'></i>",
                    next: "<i class='bi bi-chevron-right'></i>"
                }
            },
            responsive: true
        });

        $('#checkAll').on('click', function(){
            var rows = table.rows({ 'search': 'applied' }).nodes();
            $('input[type="checkbox"]', rows).prop('checked', this.checked);
        });

        $('#formResetMassal').on('submit', function(e){
            var form = this;
            var checkedCheckboxes = table.$('input.check-item:checked');
            if (checkedCheckboxes.length === 0) {
                alert('Silakan pilih minimal 1 siswa yang akan di-reset.');
                e.preventDefault();
                return false;
            }
            
            checkedCheckboxes.each(function(){
                if(!$.contains(document, this)){
                    $(form).append(
                        $('<input>')
                            .attr('type', 'hidden')
                            .attr('name', this.name)
                            .val(this.value)
                    );
                }
            });
        });

        function normalizeLiveResults(results) {
            return results.map(function(result) {
                return [
                    parseInt(result.id, 10) || 0,
                    (Number(result.skor) || 0).toFixed(2),
                    String(result.status || ''),
                    String(result.waktu_selesai || ''),
                    parseInt(result.jumlah_pelanggaran, 10) || 0
                ];
            }).sort(function(a, b) {
                return a[0] - b[0];
            });
        }

        function renderedLiveResults() {
            return normalizeLiveResults(table.rows().nodes().toArray().map(function(row) {
                var $row = $(row);
                return {
                    id: $row.attr('data-hasil-id'),
                    skor: $row.attr('data-score'),
                    status: $row.attr('data-status'),
                    waktu_selesai: $row.attr('data-finished-at'),
                    jumlah_pelanggaran: $row.attr('data-violations')
                };
            }));
        }

        var initialLiveResults = JSON.stringify(renderedLiveResults());
        var liveCheckInFlight = false;
        var liveReloadPending = false;

        function canReloadForLiveResults() {
            return document.visibilityState === 'visible'
                && $('#list-view').hasClass('active')
                && $('.modal.show').length === 0
                && $('#formResetMassal .check-item:checked').length === 0
                && $('input:focus, textarea:focus, select:focus').length === 0;
        }

        function showLiveReloadButton() {
            $('#quizLiveStatus')
                .removeClass('bg-success text-success border-success')
                .addClass('bg-warning text-dark border-warning')
                .html('<button type="button" id="reloadChangedScores" class="btn btn-link btn-sm text-dark fw-bold p-0">Nilai baru tersedia · muat ulang</button>');
        }

        function checkLiveResults() {
            if (document.visibilityState !== 'visible' || liveCheckInFlight) return;
            liveCheckInFlight = true;

            $.ajax({
                url: '<?= base_url("akademik/hasil_kuis_realtime_ajax/" . $kuis->id) ?>',
                type: 'GET',
                data: { rombel: <?= json_encode((string) ($rombel_filter ?? '')) ?> },
                dataType: 'json',
                cache: false
            }).done(function(response) {
                if (!response || !response.success || !Array.isArray(response.results)) {
                    $('#quizLiveStatus').removeClass('bg-success text-success border-success').addClass('bg-warning text-dark border-warning').text('Sinkronisasi nilai gagal');
                    return;
                }

                if (JSON.stringify(normalizeLiveResults(response.results)) !== initialLiveResults) {
                    liveReloadPending = true;
                    if (canReloadForLiveResults()) {
                        $('#quizLiveStatus').removeClass('bg-success text-success border-success').addClass('bg-warning text-dark border-warning').text('Nilai baru ditemukan · memuat ulang...');
                        window.location.reload();
                    } else {
                        showLiveReloadButton();
                    }
                    return;
                }

                $('#quizLiveStatus').removeClass('bg-warning text-dark border-warning').addClass('bg-success text-success border-success')
                    .text('Live · diperiksa ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }));
            }).fail(function() {
                $('#quizLiveStatus').removeClass('bg-success text-success border-success').addClass('bg-warning text-dark border-warning').text('Sinkronisasi nilai tertunda');
            }).always(function() {
                liveCheckInFlight = false;
            });
        }

        $(document).on('click', '#reloadChangedScores', function() {
            window.location.reload();
        });

        $(document).on('focusout', '#tableHasil_filter input', function() {
            if (liveReloadPending) {
                setTimeout(function() {
                    if (canReloadForLiveResults()) window.location.reload();
                }, 100);
            }
        });

        $('#resultTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function() {
            if (liveReloadPending && canReloadForLiveResults()) window.location.reload();
        });

        setInterval(checkLiveResults, 10000);
        document.addEventListener('visibilitychange', checkLiveResults);

        // Auto reload banner diskualifikasi
        setInterval(function() {
            $.ajax({
                url: '<?= base_url("akademik/cek_diskualifikasi_ajax/" . $kuis->id) ?>',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    var container = $('#diskualifikasi-banner-container');
                    if (res.count > 0) {
                        if (container.children().length > 0) {
                            $('#diskualifikasi-count-text').text(res.count);
                            $('#diskualifikasi-count-btn').text(res.count);
                        } else {
                            var html = `
                            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background: linear-gradient(180deg, rgba(248,113,113,0.12), rgba(254,226,226,0.85));">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="bg-danger bg-opacity-20 rounded-circle p-2 text-danger d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; flex-shrink: 0;">
                                        <i class="bi bi-lock-fill"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-danger mb-1">Akses Ulang Diperlukan</h6>
                                        <p class="mb-0 small text-dark">
                                            Terdapat <strong id="diskualifikasi-count-text">${res.count}</strong> siswa yang terdiskualifikasi. Guru harus membuka akses ulang agar siswa dapat melanjutkan ujian.
                                        </p>
                                    </div>
                                </div>
                                <a href="<?= base_url('akademik/hapus_hasil_diskualifikasi_massal/' . $kuis->id) ?>" class="btn btn-danger fw-bold rounded-pill px-4" onclick="return confirm('Apakah Anda yakin ingin membuka akses semua siswa yang terdiskualifikasi?')">
                                    <i class="bi bi-unlock-fill me-1"></i> Buka Akses Semua (<span id="diskualifikasi-count-btn">${res.count}</span>)
                                </a>
                            </div>`;
                            container.html(html);
                        }
                    } else {
                        container.empty();
                    }
                }
            });
        }, 10000);
    });
</script>
