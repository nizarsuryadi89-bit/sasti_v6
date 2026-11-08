<style>
    .token-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    .token-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        padding: 3rem;
        width: 100%;
        max-width: 500px;
        text-align: center;
        border-top: 6px solid #4f46e5;
    }
    .token-icon {
        font-size: 4rem;
        color: #4f46e5;
        margin-bottom: 1rem;
    }
    .token-input {
        font-size: 2rem;
        font-weight: bold;
        text-align: center;
        letter-spacing: 5px;
        text-transform: uppercase;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }
    .token-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        outline: none;
    }
    .btn-token {
        background: #4f46e5;
        color: white;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-weight: bold;
        font-size: 1.1rem;
        width: 100%;
        transition: all 0.3s ease;
        border: none;
    }
    .btn-token:hover {
        background: #3730a3;
        transform: translateY(-2px);
    }
</style>

<div class="token-container bg-light">
    <div class="token-card">
        <i class="bi bi-shield-lock-fill token-icon"></i>
        <h2 class="fw-bold mb-2">Token Keamanan</h2>
        <p class="text-muted mb-4">Masukkan Token Ujian yang diberikan oleh pengawas atau panitia untuk memulai tes psikotes Anda.</p>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger rounded-3 fw-bold small">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('pemetaan/verifikasi_token') ?>" method="POST">
            <input type="text" name="token" class="form-control token-input" placeholder="X7Y8Z" required autocomplete="off">
            <button type="submit" class="btn btn-token shadow-sm">
                Mulai Ujian Sekarang <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>
        <div class="mt-4 text-center">
            <a href="<?= site_url('home') ?>" class="text-muted small text-decoration-none">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
