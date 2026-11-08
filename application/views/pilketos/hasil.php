<style>
    .outfit { font-family: 'Outfit', sans-serif; }
    
    .jr-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: white;
    }
    
    .progress-bar-animated {
        animation: progressAnimation 1.5s ease-out forwards;
        width: 0;
    }
    
    @keyframes progressAnimation {
        from { width: 0; }
        to { width: var(--target-width); }
    }

    .candidate-photo-sm {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
    }
    
    .medal-icon {
        font-size: 2rem;
        position: absolute;
        top: -15px;
        right: -10px;
        transform: rotate(15deg);
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
    }
    
    .reveal {
        animation: fadeUp 0.6s ease backwards;
    }
    
    @keyframes fadeUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container-fluid py-5" style="background-color: #f8fafc; min-height: 100vh;">
    <div class="container">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-5 reveal">
            <div>
                <a href="<?= base_url('pilketos/admin') ?>" class="text-decoration-none text-muted mb-2 d-inline-block"><i class="bi bi-arrow-left me-1"></i> Kembali ke Kelola</a>
                <h2 class="fw-bold outfit text-primary mb-0">Hasil Sementara Pilketos</h2>
                <p class="text-muted mb-0">Live update perolehan suara calon ketua OSIS</p>
            </div>
            <div class="text-end">
                <a href="<?= base_url('pilketos/export_results') ?>" class="btn btn-danger rounded-pill px-4 shadow-sm" target="_blank">
                    <i class="bi bi-file-pdf-fill me-2"></i> Export PDF
                </a>
            </div>
        </div>

        <!-- Statistik Ringkas -->
        <div class="row mb-5 reveal" style="animation-delay: 0.1s;">
            <div class="col-md-6">
                <div class="jr-card p-4 h-100 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-4 text-primary">
                        <i class="bi bi-people-fill fs-1"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold text-uppercase mb-1">Total Suara Masuk</div>
                        <h2 class="fw-bold outfit mb-0 text-dark"><?= array_sum(array_column($results, 'jumlah_suara')) ?> <span class="fs-6 text-muted fw-normal">dari <?= isset($total_eligible) ? $total_eligible : $total_voters ?> Pemilih</span></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-4 mt-md-0">
                <div class="jr-card p-4 h-100 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 rounded-circle p-3 me-4 text-success">
                        <i class="bi bi-pie-chart-fill fs-1"></i>
                    </div>
                    <div class="w-100">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted small fw-bold text-uppercase">Tingkat Partisipasi</span>
                            <span class="fw-bold text-success"><?= number_format($voting_percentage, 1) ?>%</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 10px;">
                            <div class="progress-bar bg-success progress-bar-animated" role="progressbar" style="--target-width: <?= $voting_percentage ?>%;" aria-valuenow="<?= $voting_percentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasil Voting -->
        <div class="jr-card overflow-hidden reveal" style="animation-delay: 0.2s;">
            <div class="p-4 bg-white border-bottom">
                <h5 class="fw-bold outfit mb-0"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i> Perolehan Suara Calon</h5>
            </div>
            <div class="p-4">
                <?php 
                    $total_suara = array_sum(array_column($results, 'jumlah_suara'));
                    $max_suara = !empty($results) ? max(array_column($results, 'jumlah_suara')) : 0;
                    $delay = 0.3;
                    $rank = 1;
                ?>
                
                <?php if (!empty($results)): ?>
                    <div class="vstack gap-4">
                        <?php foreach ($results as $candidate): ?>
                            <?php 
                                $persentase = $total_suara > 0 ? ($candidate->jumlah_suara / $total_suara) * 100 : 0;
                                // Color logic based on rank
                                $barColor = 'bg-primary';
                                $medal = '';
                                if ($rank == 1 && $candidate->jumlah_suara > 0) {
                                    $barColor = 'bg-success';
                                    $medal = '<i class="bi bi-award-fill text-warning medal-icon"></i>';
                                } elseif ($rank == 2 && $candidate->jumlah_suara > 0) {
                                    $barColor = 'bg-info';
                                }
                            ?>
                            <div class="position-relative reveal" style="animation-delay: <?= $delay ?>s;">
                                <?= $medal ?>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="me-3 position-relative">
                                        <?php if (!empty($candidate->foto)): ?>
                                            <img src="<?= base_url('assets/pilketos/' . $candidate->foto) ?>" alt="Foto" class="candidate-photo-sm">
                                        <?php else: ?>
                                            <div class="candidate-photo-sm bg-light d-flex align-items-center justify-content-center">
                                                <i class="bi bi-person text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-dark border border-light">
                                            <?= $candidate->no_urut ?>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-end mb-1">
                                            <h5 class="fw-bold text-dark outfit mb-0"><?= htmlspecialchars($candidate->nama) ?></h5>
                                            <div class="text-end">
                                                <span class="fs-4 fw-bold outfit <?= str_replace('bg-', 'text-', $barColor) ?>"><?= $candidate->jumlah_suara ?></span> <span class="text-muted small">suara</span>
                                                <div class="text-muted small fw-bold">(<?= number_format($persentase, 1) ?>%)</div>
                                            </div>
                                        </div>
                                        <div class="progress" style="height: 12px; border-radius: 6px; background-color: #f1f5f9;">
                                            <div class="progress-bar <?= $barColor ?> progress-bar-animated" role="progressbar" style="--target-width: <?= $persentase ?>%; border-radius: 6px;" aria-valuenow="<?= $persentase ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php $delay += 0.1; $rank++; endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-bar-chart text-muted opacity-25" style="font-size: 4rem;"></i>
                        <p class="text-muted mt-3">Belum ada data hasil pemilihan.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
