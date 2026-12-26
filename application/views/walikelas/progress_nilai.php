<div class="container-fluid mt-4 pt-3">
    <!-- Unified Header Component -->
    <?php $this->load->view('components/header', [
        'title' => 'Progress Nilai Siswa',
        'subtitle' => 'Kelas Perwalian: ' . htmlspecialchars($rombel->rombel_nama)
    ]); ?>

    <div class="d-flex justify-content-end mb-3">
        <a href="<?= base_url('walikelas/portofolio') ?>" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold shadow-sm">
            <i class="bi bi-collection-fill me-1"></i> Rekap Portofolio Semua Siswa (1 Halaman)
        </a>
    </div>

    <div class="card p-card border-0 mb-4">
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle table-sm" id="tableProgress">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>NIS / NISN</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th class="text-center">S1</th>
                            <th class="text-center">S2</th>
                            <th class="text-center">S3</th>
                            <th class="text-center">S4</th>
                            <th class="text-center">S5</th>
                            <th class="text-center">S6</th>
                            <th class="text-center">Rata2</th>
                            <th class="text-center">Rank Kelas</th>
                            <th class="text-center">Rank Paralel</th>
                            <th>Analisis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($siswa as $s): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td><?= $no++ ?></td>
                                <td>
                                    <span class="text-muted small"><?= $s->nim ?></span><br>
                                    <span class="text-muted small"><?= $s->nisn ?></span>
                                </td>
                                <td>
                                    <?php
                                    $has_foto = !empty($s->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $s->foto);
                                    
                                    $nama_parts = explode(' ', trim($s->nama));
                                    $inisial = strtoupper(substr($nama_parts[0], 0, 1));
                                    if (count($nama_parts) > 1) {
                                        $inisial .= strtoupper(substr($nama_parts[1], 0, 1));
                                    }
                                    
                                    if ($has_foto) {
                                        $img_html = "<img src='" . base_url('assets/foto_siswa/' . $s->foto) . "' alt='Foto' class='rounded-circle me-3 border border-2 border-white shadow-sm' style='width: 40px; height: 40px; object-fit: cover;'>";
                                    } else {
                                        $colors = ['bg-primary', 'bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'bg-secondary'];
                                        $color = $colors[strlen($s->nama) % count($colors)];
                                        $text_class = in_array($color, ['bg-warning', 'bg-info']) ? 'text-dark' : 'text-white';
                                        $img_html = "<div class='rounded-circle me-3 shadow-sm {$color} {$text_class} d-flex align-items-center justify-content-center fw-bold' style='width: 40px; height: 40px; font-size: 14px;'>" . $inisial . "</div>";
                                    }
                                    ?>
                                    <div class="d-flex align-items-center py-1">
                                        <?= $img_html ?>
                                        <div>
                                            <strong class="text-dark d-block"><?= $s->nama ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td><?= strtoupper($s->jenis_kelamin) ?></td>
                                <?php for ($si = 1; $si <= 6; $si++):
                                    $v_sem = $s->rata_sem[$si] ?? 0;
                                    $b_cls = $v_sem >= 90 ? 'success' : ($v_sem >= 75 ? 'primary' : ($v_sem > 0 ? 'warning text-dark' : 'light text-muted border'));
                                ?>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $b_cls ?>"><?= $v_sem > 0 ? $v_sem : '-' ?></span>
                                    </td>
                                <?php endfor; ?>
                                <td class="text-center">
                                    <span class="badge bg-<?= ($s->rata_kumulatif ?? 0) > 0 ? 'dark' : 'secondary' ?>"><?= ($s->rata_kumulatif ?? 0) > 0 ? $s->rata_kumulatif : '-' ?></span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if (!empty($s->rank_kelas)): ?>
                                        <span class="badge <?= $s->rank_kelas <= 3 ? 'bg-warning text-dark' : 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25' ?> rounded-pill px-2">
                                            #<?= (int) $s->rank_kelas ?> <span class="fw-normal opacity-75">/ <?= (int) $s->total_kelas_ranked ?></span>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if (!empty($s->rank_paralel)): ?>
                                        <span class="badge <?= $s->rank_paralel <= 10 ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-light text-dark border' ?> rounded-pill px-2">
                                            #<?= (int) $s->rank_paralel ?> <span class="fw-normal text-muted">/ <?= (int) $s->total_paralel_ranked ?></span>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap">
                                    <?php if (isset($s->trend_delta) && $s->trend_delta !== null): ?>
                                        <?php if ($s->trend_delta > 0): ?>
                                            <span class="text-success small fw-semibold"><i class="bi bi-arrow-up-circle-fill me-1"></i>Naik (+<?= $s->trend_delta ?>)</span>
                                        <?php elseif ($s->trend_delta < 0): ?>
                                            <span class="text-danger small fw-semibold"><i class="bi bi-arrow-down-circle-fill me-1"></i>Turun (<?= $s->trend_delta ?>)</span>
                                        <?php else: ?>
                                            <span class="text-warning small fw-semibold"><i class="bi bi-dash-circle-fill me-1"></i>Tetap</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-nowrap">
                                    <div class="d-flex flex-nowrap align-items-center gap-1">
                                        <a href="<?= base_url('profile/nilai_siswa/' . $s->nim) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1 text-nowrap btn-iframe-modal" title="Cek Nilai">
                                            <i class="bi bi-bar-chart-line"></i> Nilai
                                        </a>
                                        <a href="<?= base_url('walikelas/cetak_transkrip/' . $s->nim) ?>" class="btn btn-sm btn-outline-success rounded-pill px-2 py-1 text-nowrap btn-iframe-modal" title="Cetak Transkrip Nilai Semester 1 - 6">
                                            <i class="bi bi-printer"></i> Transkrip
                                        </a>
                                        <a href="<?= base_url('profile/detail_absen/' . $s->nim) ?>" class="btn btn-sm btn-outline-info rounded-pill px-2 py-1 text-nowrap btn-iframe-modal" title="Cek Kehadiran">
                                            <i class="bi bi-calendar2-check"></i> Kehadiran
                                        </a>
                                        <a href="<?= base_url('walikelas/portofolio_siswa/' . $s->nim) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2 py-1 text-nowrap btn-iframe-modal" title="Portofolio & Potensi Siswa">
                                            <i class="bi bi-folder2-open"></i> Portofolio
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#tableProgress').DataTable({
            "paging": false,
            "language": {
                "sEmptyTable":   "Tidak ada data yang tersedia pada tabel ini",
                "sProcessing":   "Sedang memproses...",
                "sLengthMenu":   "Tampilkan _MENU_ entri",
                "sZeroRecords":  "Tidak ditemukan data yang sesuai",
                "sInfo":         "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                "sInfoEmpty":    "Menampilkan 0 sampai 0 dari 0 entri",
                "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                "sSearch":       "Cari:"
            }
        });

        // Handler untuk Iframe Modal
        $('.btn-iframe-modal').on('click', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            const title = $(this).attr('title') || 'Detail Data';
            
            // Tambahkan parameter nomenu=1 ke URL
            const finalUrl = url + (url.indexOf('?') !== -1 ? '&' : '?') + 'nomenu=1';
            
            $('#modalIframeLabel').text(title);
            $('#contentIframe').hide().attr('src', finalUrl);
            $('#iframeLoading').show();
            
            var modal = new bootstrap.Modal(document.getElementById('modalIframe'));
            modal.show();
        });
        
        // Membersihkan iframe saat modal ditutup agar tidak membebani memori browser
        $('#modalIframe').on('hidden.bs.modal', function () {
            $('#contentIframe').attr('src', '');
        });
    });
</script>

<!-- Iframe Modal -->
<div class="modal fade" id="modalIframe" tabindex="-1" aria-labelledby="modalIframeLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content" style="height: 90vh;">
      <div class="modal-header bg-light">
        <h5 class="modal-title fw-bold" id="modalIframeLabel">Detail Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0 position-relative" style="background: #f8f9fa;">
        <div id="iframeLoading" class="position-absolute top-50 start-50 translate-middle text-center">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted fw-bold">Memuat data...</p>
        </div>
        <iframe id="contentIframe" src="" style="width: 100%; height: 100%; border: none; display: none;" onload="document.getElementById('iframeLoading').style.display='none'; this.style.display='block';"></iframe>
      </div>
    </div>
  </div>
</div>