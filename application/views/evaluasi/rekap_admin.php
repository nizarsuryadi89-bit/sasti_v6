<div class="container mt-5 pt-5 mb-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-1">Rekap Evaluasi Integritas Guru</h2>
            <p class="text-muted">Hasil penilaian 360 derajat oleh siswa (Anonim) pada semester aktif.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="<?php echo site_url('home'); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-house me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 border-0 py-3 rounded-top-left-4">Guru</th>
                            <th class="border-0 py-3 text-center">Responden</th>
                            <th class="border-0 py-3 text-center" title="Kedisiplinan & Kehadiran">Aspek 1</th>
                            <th class="border-0 py-3 text-center" title="Profesionalisme & Mengajar">Aspek 2</th>
                            <th class="border-0 py-3 text-center" title="Keadilan & Etika">Aspek 3</th>
                            <th class="border-0 py-3 text-center fw-bold text-primary">Skor Akhir</th>
                            <th class="pe-4 border-0 py-3 text-center rounded-top-right-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rekap)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                    Belum ada data evaluasi dari siswa pada semester ini.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rekap as $r): 
                                $avg_1 = number_format($r['avg_aspek_1'], 1);
                                $avg_2 = number_format($r['avg_aspek_2'], 1);
                                $avg_3 = number_format($r['avg_aspek_3'], 1);
                                $skor_akhir = number_format($r['skor_akhir'], 2);
                                
                                // Bintang
                                $bintang = round($r['skor_akhir']);
                            ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo base_url('assets/foto_guru/' . (!empty($r['foto']) ? $r['foto'] : 'default.png')); ?>" 
                                             class="rounded-circle object-fit-cover border me-3" 
                                             width="45" height="45" alt="Foto"
                                             onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z\'/%3E%3C/svg%3E';">
                                        <div>
                                            <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($r['guru_namalengkap']); ?></h6>
                                            <div class="text-warning small mt-1">
                                                <?php for($i=1; $i<=5; $i++): ?>
                                                    <?php if($i <= $bintang): ?>
                                                        <i class="bi bi-star-fill"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-star text-muted opacity-25"></i>
                                                    <?php endif; ?>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center py-3">
                                    <span class="badge bg-secondary rounded-pill px-3"><?php echo $r['total_responden']; ?> Siswa</span>
                                </td>
                                <td class="text-center py-3 fw-medium"><?php echo $avg_1; ?> <span class="text-muted small">/5</span></td>
                                <td class="text-center py-3 fw-medium"><?php echo $avg_2; ?> <span class="text-muted small">/5</span></td>
                                <td class="text-center py-3 fw-medium"><?php echo $avg_3; ?> <span class="text-muted small">/5</span></td>
                                <td class="text-center py-3">
                                    <h5 class="mb-0 fw-bold text-primary"><?php echo $skor_akhir; ?></h5>
                                </td>
                                <td class="pe-4 text-center py-3">
                                    <a href="<?php echo site_url('evaluasi/komentar/'.$r['guru_id']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-chat-text me-1"></i> Ulasan
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="alert alert-light border mt-4 rounded-4 shadow-sm">
        <h6 class="fw-bold"><i class="bi bi-info-circle text-primary me-2"></i>Keterangan Aspek Penilaian:</h6>
        <ul class="mb-0 small text-muted text-start ps-4">
            <li><strong>Aspek 1:</strong> Kedisiplinan & Kehadiran (Tepat waktu, komitmen kehadiran)</li>
            <li><strong>Aspek 2:</strong> Profesionalisme & Kualitas Mengajar (Penguasaan materi, cara mengajar)</li>
            <li><strong>Aspek 3:</strong> Keadilan & Etika Berkomunikasi (Sikap adil, sopan santun, non-diskriminatif)</li>
        </ul>
    </div>
</div>
