<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=Inter:wght@400;500;700&display=swap');

    :root {
        --p-primary: #4f46e5;
        --p-primary-soft: #eef2ff;
        --p-success: #10b981;
        --p-dark: #1e293b;
        --p-gray: #64748b;
    }

    body {
        background: #f8fafc;
        font-family: 'Inter', sans-serif;
    }

    .outfit { font-family: 'Outfit', sans-serif; }

    .success-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .success-card {
        background: white;
        border-radius: 32px;
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08);
        padding: 3.5rem 2rem;
        max-width: 500px;
        width: 100%;
        text-align: center;
        position: relative;
        overflow: hidden;
        border-top: 6px solid var(--p-success);
    }

    .success-card::before {
        content: '';
        position: absolute;
        top: -50px; left: -50px;
        width: 150px; height: 150px;
        background: var(--p-success);
        opacity: 0.03;
        border-radius: 50%;
    }

    .icon-wrapper {
        width: 100px;
        height: 100px;
        background: var(--p-success);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        margin: 0 auto 2rem;
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
        animation: popIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .anim-fade-up {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeUp 0.6s ease forwards;
    }

    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }
    .delay-4 { animation-delay: 0.8s; }

    .score-badge {
        display: inline-block;
        background: var(--p-primary-soft);
        color: var(--p-primary);
        padding: 0.5rem 1.5rem;
        border-radius: 20px;
        font-weight: 800;
        font-size: 1.25rem;
        margin: 1.5rem 0;
    }

    .quote-box {
        background: #f1f5f9;
        border-left: 4px solid var(--p-primary);
        padding: 1rem 1.5rem;
        border-radius: 0 16px 16px 0;
        font-style: italic;
        color: var(--p-gray);
        font-size: 0.9rem;
        margin: 2rem 0;
        text-align: left;
    }

    @keyframes popIn {
        0% { transform: scale(0.5); opacity: 0; }
        60% { transform: scale(1.15); }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes fadeUp {
        100% { opacity: 1; transform: translateY(0); }
    }

    .btn-return {
        background: var(--p-dark);
        color: white;
        padding: 1rem 2rem;
        border-radius: 100px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: 0.3s;
        border: none;
    }
    .btn-return:hover {
        background: var(--p-primary);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.3);
        color: white;
    }
</style>

<div class="success-container">
    <div class="success-card">
        <?php $show_nilai = isset($kuis->tampilkan_nilai) && (int) $kuis->tampilkan_nilai === 1; ?>
        <div class="icon-wrapper">
            <i class="bi bi-award-fill"></i>
        </div>
        
        <h2 class="outfit fw-bold text-dark mb-2 anim-fade-up">Kerja Bagus!</h2>
        <p class="text-muted anim-fade-up delay-1">Terima kasih telah menyelesaikan evaluasi <b><?= htmlspecialchars($kuis->judul) ?></b>.</p>

        <?php if ($show_nilai): ?>
            <div class="score-badge anim-fade-up delay-2">
                Perolehan Skor: <?= round($hasil->skor, 0) ?>
            </div>
        <?php else: ?>
            <div class="score-badge anim-fade-up delay-2">
                Hasil Tersimpan
            </div>
        <?php endif; ?>
        
        <div class="quote-box anim-fade-up delay-3">
            "Semua impian kita bisa menjadi kenyataan jika kita memiliki keberanian untuk mengejarnya." 
            <span class="d-block mt-2 fw-bold text-dark" style="font-style:normal;">— Walt Disney</span>
        </div>

        <p class="text-muted small mb-4 anim-fade-up delay-3">
            Pendidikan bukan cuma soal menghafal, tetapi jalan menuju masa depan. Jadikan hasil hari ini sebagai motivasi untuk terus tumbuh lebih baik lagi esok hari. Tetap semangat!
        </p>

        <div class="anim-fade-up delay-4">
            <a href="<?= base_url('home') ?>" class="btn-return">
                <i class="bi bi-house-door-fill"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
