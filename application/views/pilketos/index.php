<style>
    .outfit { font-family: 'Outfit', sans-serif; }
    
    .jr-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .candidate-card {
        overflow: hidden;
        border: 1px solid #f1f5f9;
    }
    
    .candidate-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        border-color: #e2e8f0;
    }

    .candidate-photo-wrapper {
        width: 100%;
        aspect-ratio: 3/4; /* Poster dimension for neatness */
        overflow: hidden;
        background-color: #f8fafc;
        position: relative;
    }

    .candidate-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        transition: transform 0.5s ease;
    }

    .candidate-card:hover .candidate-photo {
        transform: scale(1.05);
    }
    
    .no-urut-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #2563eb;
        color: white;
        font-weight: bold;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 1.2rem;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
        z-index: 10;
        font-family: 'Outfit', sans-serif;
    }

    .vote-btn {
        transition: all 0.3s;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .vote-btn:hover:not(:disabled) {
        transform: scale(1.02);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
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
        
        <!-- Header Section -->
        <div class="text-center mb-5 reveal">
            <h1 class="fw-bold outfit text-primary mb-2" style="font-size: 2.5rem;">Pemilihan Ketua OSIS</h1>
            <p class="text-muted" style="font-size: 1.1rem;">Gunakan hak suara Anda untuk memilih pemimpin masa depan sekolah.</p>
        </div>

        <!-- Status & Banner -->
        <div class="row justify-content-center mb-5 reveal" style="animation-delay: 0.1s;">
            <div class="col-md-8 text-center">
                <?php if ($has_voted): ?>
                    <div class="jr-card p-4 bg-white border-top border-4 border-success text-center">
                        <i class="bi bi-check-circle-fill text-success mb-3" style="font-size: 3rem;"></i>
                        <h4 class="fw-bold text-dark outfit mb-2">Terima Kasih!</h4>
                        <p class="text-muted mb-0">Suara Anda telah berhasil direkam secara anonim dan aman. <br>Anda tidak dapat mengubah pilihan Anda.</p>
                    </div>
                <?php elseif (empty($setting) || (int)$setting->is_active === 0): ?>
                    <div class="jr-card p-4 bg-white border-top border-4 border-warning text-center">
                        <i class="bi bi-clock-history text-warning mb-3" style="font-size: 3rem;"></i>
                        <h4 class="fw-bold text-dark outfit mb-2">Belum Dimulai</h4>
                        <p class="text-muted mb-0">Sistem pemilihan saat ini sedang ditutup atau belum dimulai oleh panitia.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Candidates List -->
        <?php if (!empty($candidates)): ?>
            <div class="row justify-content-center g-4">
                <?php $delay = 0.2; foreach ($candidates as $candidate): ?>
                    <div class="col-md-4 col-sm-6 reveal" style="animation-delay: <?= $delay ?>s;">
                        <div class="jr-card candidate-card h-100 d-flex flex-column">
                            <div class="candidate-photo-wrapper">
                                <div class="no-urut-badge"><?= $candidate->no_urut ?></div>
                                <?php if (!empty($candidate->foto)): ?>
                                    <img src="<?= base_url('assets/pilketos/' . $candidate->foto) ?>" 
                                         alt="Foto <?= htmlspecialchars($candidate->nama) ?>" 
                                         class="candidate-photo">
                                <?php else: ?>
                                    <div class="d-flex align-items-center justify-content-center w-100 h-100 bg-light">
                                        <i class="bi bi-person text-muted opacity-25" style="font-size: 6rem;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="p-4 d-flex flex-column flex-grow-1 text-center">
                                <h4 class="fw-bold outfit text-dark mb-1"><?= htmlspecialchars($candidate->nama) ?></h4>
                                
                                <div class="mt-3 mb-4 flex-grow-1">
                                    <div class="small text-primary fw-bold text-uppercase mb-2" style="letter-spacing: 1px;">Slogan / Visi Misi</div>
                                    <p class="text-muted fst-italic mb-0" style="font-size: 0.95rem; line-height: 1.5;">
                                        "<?= htmlspecialchars($candidate->slogan) ?>"
                                    </p>
                                </div>
                                
                                <!-- Action Button -->
                                <?php if (!empty($setting) && (int)$setting->is_active === 1 && !$has_voted): ?>
                                    <form method="POST" action="<?= base_url('pilketos/vote') ?>" class="vote-form mt-auto">
                                        <input type="hidden" name="candidate_id" value="<?= $candidate->id ?>">
                                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                        <button type="submit" class="btn btn-success btn-lg w-100 vote-btn rounded-pill" 
                                                data-candidate="<?= htmlspecialchars($candidate->nama) ?>"
                                                data-no="<?= $candidate->no_urut ?>">
                                            <i class="bi bi-check2-circle me-2"></i> Pilih Calon No. <?= $candidate->no_urut ?>
                                        </button>
                                    </form>
                                <?php elseif ($has_voted): ?>
                                    <button class="btn btn-light btn-lg w-100 rounded-pill text-muted mt-auto" disabled>
                                        <i class="bi bi-lock-fill me-2"></i> Pemilihan Ditutup
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-light btn-lg w-100 rounded-pill text-muted mt-auto" disabled>
                                        <i class="bi bi-dash-circle me-2"></i> Belum Aktif
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php $delay += 0.1; endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 reveal">
                <i class="bi bi-people text-muted opacity-25" style="font-size: 4rem;"></i>
                <h5 class="text-muted mt-3">Belum Ada Kandidat Calon Ketua OSIS</h5>
            </div>
        <?php endif; ?>

        <div class="text-center mt-5 reveal" style="animation-delay: 0.6s;">
            <a href="<?= base_url('home') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

<!-- Modal Konfirmasi Vote -->
<div class="modal fade" id="confirmVoteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-body p-0 text-center">
                <div class="bg-primary text-white py-4 px-3">
                    <i class="bi bi-question-circle mb-2" style="font-size: 3rem;"></i>
                    <h4 class="fw-bold outfit mb-0">Konfirmasi Pilihan</h4>
                </div>
                <div class="p-4 p-md-5">
                    <p class="text-muted mb-2">Anda akan memberikan suara untuk:</p>
                    <h3 class="fw-bold text-dark outfit mb-1">Paslon No. <span id="candidateNo" class="text-primary">-</span></h3>
                    <h5 class="text-dark mb-4" id="candidateName">-</h5>
                    
                    <div class="alert alert-warning border-0 rounded-3 text-start small mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Peringatan:</strong> Pilihan tidak dapat diubah setelah dikonfirmasi. Anda akan otomatis keluar (logout) setelah proses berhasil.
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light btn-lg w-50 rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary btn-lg w-50 rounded-pill" id="confirmVoteBtn">Ya, Pastikan!</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Handle vote form submission
    let forms = document.querySelectorAll('.vote-form');
    let currentForm = null;

    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            currentForm = form;
            
            let btn = form.querySelector('.vote-btn');
            document.getElementById('candidateName').textContent = btn.getAttribute('data-candidate');
            document.getElementById('candidateNo').textContent = btn.getAttribute('data-no');
            
            let modal = new bootstrap.Modal(document.getElementById('confirmVoteModal'));
            modal.show();
        });
    });

    document.getElementById('confirmVoteBtn').addEventListener('click', function() {
        if (currentForm) {
            let btn = currentForm.querySelector('.vote-btn');
            let originalText = btn.innerHTML;
            
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
            this.disabled = true;
            
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
            btn.disabled = true;
            
            let modal = bootstrap.Modal.getInstance(document.getElementById('confirmVoteModal'));
            modal.hide();
            
            currentForm.submit();
        }
    });
});
</script>
