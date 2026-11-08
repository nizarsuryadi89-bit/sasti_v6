<style>
    .main-wrapper {
        background: #ffffff;
        min-height: calc(100vh - 70px);
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    .header-section {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
        padding: 1.5rem 0;
        margin-bottom: 1.5rem;
        margin-top: 70px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .barang-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 12px;
        height: 100%;
    }
    .barang-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
    }
</style>

<div class="main-wrapper">
    <?php $this->load->view('components/header', [
    'title' => '<i class="bi bi-cup-hot-fill me-2"></i>E-Kantin',
    'subtitle' => 'Belanja makanan dan minuman di kantin sekolah',
    'actions' => ''
]); ?>

    <div class="px-4 px-md-5 pb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="alert alert-warning text-center">
                    <i class="bi bi-exclamation-triangle-fill fs-1 d-block mb-3"></i>
                    <h4>Silakan Login Terlebih Dahulu</h4>
                    <p class="mb-3">Untuk dapat berbelanja di E-Kantin, Anda harus login terlebih dahulu.</p>
                    <a href="<?= base_url('auth') ?>" class="btn btn-warning btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

