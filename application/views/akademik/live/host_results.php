<style>
    .results-bg {
        background: #1e293b;
        min-height: calc(100vh - 60px);
        padding: 3rem 2rem;
        color: white;
        font-family: 'Inter', sans-serif;
    }
    .podium-container {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        gap: 1rem;
        margin-top: 3rem;
        margin-bottom: 4rem;
        height: 250px;
    }
    .podium-place {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 120px;
    }
    .podium-name {
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
    }
    .podium-score {
        font-size: 0.8rem;
        opacity: 0.8;
        margin-bottom: 0.5rem;
    }
    .podium-block {
        width: 100%;
        background: rgba(255,255,255,0.1);
        border-radius: 10px 10px 0 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding-top: 1rem;
        font-size: 2rem;
        font-weight: 900;
    }
    .podium-1 .podium-block { height: 200px; background: linear-gradient(180deg, #fbbf24 0%, #d97706 100%); color: #78350f; }
    .podium-2 .podium-block { height: 150px; background: linear-gradient(180deg, #94a3b8 0%, #64748b 100%); color: #1e293b; }
    .podium-3 .podium-block { height: 100px; background: linear-gradient(180deg, #b45309 0%, #78350f 100%); color: #fef3c7; }
    
    .leaderboard-table {
        max-width: 600px;
        margin: 0 auto;
        background: rgba(255,255,255,0.05);
        border-radius: 15px;
        padding: 1rem;
    }
    .lb-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .lb-row:last-child { border-bottom: none; }
    .lb-rank { width: 30px; font-weight: bold; opacity: 0.7; }
    .lb-name { flex: 1; font-weight: 600; }
    .lb-score { font-weight: bold; color: #10b981; }
</style>

<div class="results-bg">
    <div class="text-center">
        <h1 class="fw-bold mb-1">Kuis Selesai!</h1>
        <p class="opacity-75">Hasil akhir Live Kuis: <?= htmlspecialchars($session->kuis_judul) ?></p>
    </div>

    <div class="podium-container">
        <?php 
        $p2 = isset($participants[1]) ? $participants[1] : null;
        $p1 = isset($participants[0]) ? $participants[0] : null;
        $p3 = isset($participants[2]) ? $participants[2] : null;
        ?>

        <?php if ($p2): ?>
        <div class="podium-place podium-2">
            <div class="podium-name"><?= htmlspecialchars($p2->nama) ?></div>
            <div class="podium-score"><?= $p2->score ?> pts</div>
            <div class="podium-block">2</div>
        </div>
        <?php endif; ?>

        <?php if ($p1): ?>
        <div class="podium-place podium-1">
            <div class="podium-name"><?= htmlspecialchars($p1->nama) ?></div>
            <div class="podium-score"><?= $p1->score ?> pts</div>
            <div class="podium-block">1</div>
        </div>
        <?php endif; ?>

        <?php if ($p3): ?>
        <div class="podium-place podium-3">
            <div class="podium-name"><?= htmlspecialchars($p3->nama) ?></div>
            <div class="podium-score"><?= $p3->score ?> pts</div>
            <div class="podium-block">3</div>
        </div>
        <?php endif; ?>
    </div>

    <div class="leaderboard-table">
        <?php 
        $rank = 1;
        foreach ($participants as $p): 
            if ($rank > 3): // Only show from rank 4 downwards in the list
        ?>
            <div class="lb-row">
                <div class="lb-rank"><?= $rank ?></div>
                <div class="lb-name"><?= htmlspecialchars($p->nama) ?></div>
                <div class="lb-score"><?= $p->score ?> pts</div>
            </div>
        <?php 
            endif;
            $rank++;
        endforeach; 
        ?>
    </div>

    <div class="text-center mt-5">
        <a href="<?= base_url('akademik/kuis/' . $session->jadwal_id) ?>" class="btn btn-outline-light rounded-pill px-4">Kembali ke Bank Kuis</a>
    </div>
</div>
