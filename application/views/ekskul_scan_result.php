<style>
    :root {
        --qr-primary: #4f46e5;
        --qr-success: #10b981;
        --qr-danger:  #ef4444;
        --qr-warning: #f59e0b;
        --bg-color: #f8fafc;
    }
    
    body {
        background: var(--bg-color);
    }

    .result-container {
        max-width: 500px;
        margin: 3rem auto;
        padding: 0 1rem;
    }

    .result-card {
        background: white;
        border-radius: 24px;
        padding: 2.5rem 2rem;
        text-align: center;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        position: relative;
        overflow: hidden;
    }

    .result-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
    }

    .status-success::before { background: var(--qr-success); }
    .status-error::before   { background: var(--qr-danger); }
    .status-warning::before { background: var(--qr-warning); }

    .icon-circle {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
    }

    .status-success .icon-circle { background: #d1fae5; color: var(--qr-success); }
    .status-error .icon-circle   { background: #fee2e2; color: var(--qr-danger); }
    .status-warning .icon-circle { background: #fef3c7; color: var(--qr-warning); }

    .result-title {
        font-weight: 800;
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: #1e293b;
    }

    .result-message {
        color: #64748b;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .detail-box {
        background: var(--bg-color);
        border-radius: 16px;
        padding: 1rem;
        margin-bottom: 2rem;
        text-align: left;
    }
    .detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    .detail-item:last-child { margin-bottom: 0; }
    .detail-label { color: #64748b; font-weight: 500; }
    .detail-value { color: #1e293b; font-weight: 700; text-align: right; }
    
    .btn-action {
        background: linear-gradient(135deg, var(--qr-primary), #3730a3);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.8rem 1.5rem;
        font-weight: 600;
        width: 100%;
        transition: 0.3s;
    }
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(79,70,229,0.2);
        color: white;
    }
</style>

<div class="result-container">
    <?php
    // Tentukan styling berdasarkan status
    $status_class = 'status-error';
    $icon = 'bi-x-lg';
    $title = 'Gagal Absen';

    if ($result['status'] == 'success') {
        $status_class = 'status-success';
        $icon = 'bi-check-lg';
        $title = 'Absensi Berhasil!';
    } elseif ($result['status'] == 'already') {
        $status_class = 'status-warning';
        $icon = 'bi-exclamation-lg';
        $title = 'Sudah Absen';
    } elseif ($result['status'] == 'expired') {
        $status_class = 'status-warning';
        $icon = 'bi-clock-history';
        $title = 'Sesi Berakhir';
    }
    ?>

    <div class="result-card <?= $status_class ?>">
        <div class="icon-circle">
            <i class="bi <?= $icon ?>"></i>
        </div>
        
        <h2 class="result-title"><?= $title ?></h2>
        <p class="result-message"><?= htmlspecialchars($result['message']) ?></p>

        <?php if (!empty($result['ekskul_nama'])): ?>
        <div class="detail-box">
            <div class="detail-item">
                <span class="detail-label">Ekskul</span>
                <span class="detail-value"><?= htmlspecialchars($result['ekskul_nama']) ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Siswa</span>
                <span class="detail-value"><?= htmlspecialchars($this->session->userdata('nama')) ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tanggal</span>
                <span class="detail-value"><?= date('d M Y') ?></span>
            </div>
            <?php if (!empty($result['waktu'])): ?>
            <div class="detail-item">
                <span class="detail-label">Waktu</span>
                <span class="detail-value text-success"><?= $result['waktu'] ?></span>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <a href="<?= base_url('ekskul/absensi') ?>" class="btn btn-action">
            Kembali ke Beranda
        </a>
    </div>
</div>
