<style>
    .player-bg {
        background: #1e293b;
        min-height: calc(100vh - 60px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        font-family: 'Inter', sans-serif;
        color: white;
    }
    .result-card {
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 3rem;
        border-radius: 20px;
        text-align: center;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .score-title {
        font-size: 1.5rem;
        opacity: 0.8;
    }
    .score-number {
        font-size: 5rem;
        font-weight: 900;
        color: #fbbf24;
        text-shadow: 0 0 20px rgba(251, 191, 36, 0.4);
        margin: 1rem 0;
    }
</style>

<div class="player-bg">
    <div class="result-card">
        <i class="bi bi-trophy-fill text-warning mb-3" style="font-size: 4rem;"></i>
        <h2 class="fw-bold">Kuis Selesai!</h2>
        <div class="score-title">Skor Akhir Kamu</div>
        <div class="score-number"><?= $score ?></div>
        
        <a href="<?= base_url('home') ?>" class="btn btn-light rounded-pill px-4 fw-bold mt-4">Kembali ke Dashboard</a>
    </div>
</div>
