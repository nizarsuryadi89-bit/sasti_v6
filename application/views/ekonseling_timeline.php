<style>
    :root {
        --ek-primary: #4f46e5;
        --ek-bg: #f8fafc;
        --ek-card: #ffffff;
        --ek-text: #1e293b;
        --ek-muted: #64748b;
        
        /* Timeline Colors */
        --tl-step-1: #10b981; /* Teguran */
        --tl-step-2: #f59e0b; /* Teguran Keras */
        --tl-step-3: #ef4444; /* Mengundang Orang Tua */
        --tl-step-4: #7c3aed; /* Home Visit */
    }

    .ek-body {
        background-color: var(--ek-bg);
        min-height: 100vh;
        padding: 2rem;
        font-family: 'Inter', sans-serif;
    }

    .ek-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 24px;
        padding: 3rem;
        color: white;
        margin-bottom: 2.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .ek-header::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .ek-card {
        background: var(--ek-card);
        border-radius: 20px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .ek-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    /* Timeline Container */
    .timeline-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 2rem;
        position: relative;
        max-width: 900px;
        margin: 0 auto;
    }

    .timeline-line {
        position: absolute;
        top: 50%;
        left: 50px;
        right: 50px;
        height: 4px;
        background: #e2e8f0;
        z-index: 1;
        transform: translateY(-50%);
    }

    .timeline-progress {
        position: absolute;
        top: 50%;
        left: 50px;
        height: 4px;
        background: var(--ek-primary);
        z-index: 2;
        transform: translateY(-50%);
        transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .timeline-step {
        position: relative;
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        width: 100px;
    }

    .step-node {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: white;
        border: 4px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        transition: all 0.3s ease;
        margin-bottom: 10px;
    }

    .step-active .step-node {
        border-color: var(--ek-primary);
        background: var(--ek-primary);
        color: white;
        box-shadow: 0 0 0 6px rgba(79, 70, 229, 0.2);
    }

    .step-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--ek-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .step-active .step-label {
        color: var(--ek-primary);
    }

    /* Student Info */
    .student-badge {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .student-avatar {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: var(--ek-primary);
    }

    .poin-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 0.85rem;
    }

    .poin-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .poin-warning {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }

    .btn-detail {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 8px 16px;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--ek-text);
        transition: 0.2s;
    }

    .btn-detail:hover {
        background: #f1f5f9;
        border-color: #cbd5e1;
    }
</style>

<div class="ek-body">
    <div class="ek-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
            <div>
                <h1 class="fw-bold mb-1">Ekonseling Timeline 🚀</h1>
                <p class="mb-0 text-white-50">Monitoring tahapan pembinaan siswa berdasarkan akumulasi poin pelanggaran.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('home') ?>" class="btn btn-outline-light rounded-pill px-4">
                    <i class="bi bi-grid-fill me-2"></i> Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="ek-card p-4 mb-4">
        <form action="<?= base_url('ekonseling') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold text-muted small text-uppercase">Pilih Kelas</label>
                <select name="kelas" class="form-select border-0 bg-light rounded-3 py-2">
                    <option value="">Semua Kelas</option>
                    <?php foreach($rombel as $r): ?>
                        <option value="<?= $r->rombel_id ?>" <?= $kelas_selected == $r->rombel_id ? 'selected' : '' ?>><?= $r->rombel_nama ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold text-muted small text-uppercase">Cari Siswa</label>
                <div class="input-group">
                    <span class="input-group-text border-0 bg-light rounded-start-3"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchSiswa" class="form-control border-0 bg-light rounded-end-3 py-2" placeholder="Nama atau NIM...">
                </div>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-bold">
                    <i class="bi bi-filter me-2"></i> Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Timeline List -->
    <div class="row" id="timelineList">
        <?php foreach($rekap as $row): 
            if($row->total_pelanggaran <= 0) continue; // Only show students with violations

            $points = $row->total_pelanggaran;
            $stage = 0;
            if($points > 150) $stage = 4;
            elseif($points > 100) $stage = 3;
            elseif($points > 50) $stage = 2;
            elseif($points > 0) $stage = 1;

            $progress = 0;
            if($stage == 1) $progress = 0;
            elseif($stage == 2) $progress = 33.33;
            elseif($stage == 3) $progress = 66.66;
            elseif($stage == 4) $progress = 100;
        ?>
        <div class="col-12 timeline-item" data-nama="<?= htmlspecialchars(strtolower($row->nama)) ?>" data-nim="<?= $row->nim ?>">
            <div class="ek-card">
                <div class="student-badge justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="student-avatar">
                            <?= strtoupper(substr($row->nama, 0, 1)) ?>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0"><?= $row->nama ?></h6>
                            <small class="text-muted"><?= $row->nim ?> • <?= $row->rombel_nama ?></small>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="poin-badge <?= $points > 100 ? 'poin-danger' : 'poin-warning' ?>">
                            <?= $points ?> Poin
                        </span>
                        <a href="<?= base_url('ekonseling/detail/'.$row->nim) ?>" class="btn-detail ms-3">
                            Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="timeline-container">
                    <div class="timeline-line"></div>
                    <div class="timeline-progress" style="width: calc(<?= $progress ?>% - 0px); visibility: <?= $stage > 0 ? 'visible' : 'hidden' ?>;"></div>
                    
                    <div class="timeline-step <?= $stage >= 1 ? 'step-active' : '' ?>">
                        <div class="step-node">1</div>
                        <div class="step-label">Teguran</div>
                    </div>
                    
                    <div class="timeline-step <?= $stage >= 2 ? 'step-active' : '' ?>">
                        <div class="step-node">2</div>
                        <div class="step-label">Teguran Keras</div>
                    </div>
                    
                    <div class="timeline-step <?= $stage >= 3 ? 'step-active' : '' ?>">
                        <div class="step-node">3</div>
                        <div class="step-label">Orang Tua</div>
                    </div>
                    
                    <div class="timeline-step <?= $stage >= 4 ? 'step-active' : '' ?>">
                        <div class="step-node">4</div>
                        <div class="step-label">Home Visit</div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(empty($rekap)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-shield-check fs-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3 fw-bold">Tidak ada data pembinaan aktif.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#searchSiswa").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $(".timeline-item").each(function() {
            var nama = $(this).data("nama") ? $(this).data("nama").toString().toLowerCase() : "";
            var nim = $(this).data("nim") ? $(this).data("nim").toString().toLowerCase() : "";
            var match = nama.indexOf(value) > -1 || nim.indexOf(value) > -1;
            $(this).toggle(match);
        });
    });
});
</script>
