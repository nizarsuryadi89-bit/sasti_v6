<div class="mesh-bg"></div>

<div class="container py-4">
    <!-- Back Shortcut for Management/Kepsek -->
    <?php 
    $user_level = $this->session->userdata('level');
    if (in_array($user_level, ['kepsek', 'wakasek', 'admin', 'superadmin', 'administrator'])): 
    ?>
    <div class="mb-3">
        <a href="<?= base_url('kepsek') ?>" class="btn btn-sm btn-white border shadow-sm rounded-pill px-3 py-1.5 fw-bold text-dark d-inline-flex align-items-center gap-1.5" style="background:#fff;">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard Kepsek
        </a>
    </div>
    <?php endif; ?>

    <!-- Header Block -->
    <div class="premium-header mb-4 reveal">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4 position-relative z-index-1">
            <div>
                <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-2 mb-3 fw-medium border border-white border-opacity-10 d-inline-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-journal-check"></i> Kedisiplinan &amp; Kebersihan Rombel
                </span>
                <h1 class="fw-bold outfit text-white mb-1">Log Kedisiplinan &amp; Kebersihan Kelas</h1>
                <p class="text-white-50 small mb-0">Rekam jejak reward, kebersihan, dan evaluasi kelas secara real-time</p>
            </div>
            <a href="<?= base_url('pelanggaran_kelas/input') ?>" class="btn btn-light rounded-pill px-4 py-3 fw-bold shadow-lg d-inline-flex align-items-center gap-2 btn-hover-elevate">
                <i class="bi bi-plus-circle-fill text-primary"></i> INPUT BARU
            </a>
        </div>
        <div class="header-shape-1"></div>
        <div class="header-shape-2"></div>
    </div>

    <!-- Filter Category Tabs -->
    <div class="d-flex align-items-center gap-2 mb-4 overflow-auto pb-1" id="filterContainer">
        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3.5 py-1.5 fw-bold shadow-sm filter-btn active" data-filter="all">
            Semua Catatan (<?= count($history ?? []) ?>)
        </button>
        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-bold filter-btn" data-filter="kebersihan">
            🧹 Khusus Kebersihan &amp; Lingkungan
        </button>
        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-bold filter-btn" data-filter="reward">
            ⭐ Apresiasi / Reward
        </button>
        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-bold filter-btn" data-filter="pelanggaran">
            ⚠️ Catatan / Pelanggaran
        </button>
    </div>

    <!-- History List -->
    <div class="row g-4 reveal" style="animation-delay: 0.1s;" id="historyRow">
        <?php if (empty($history)): ?>
            <div class="col-12 py-5">
                <div class="glass-card text-center p-5 border-0 shadow-sm mx-auto" style="max-width: 500px; border-radius: 24px;">
                    <div class="mb-4 position-relative d-inline-block">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 100px; height: 100px;">
                            <i class="bi bi-clipboard-x text-primary opacity-75" style="font-size: 3rem;"></i>
                        </div>
                        <div class="position-absolute bottom-0 end-0 bg-white rounded-circle shadow p-1 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; transform: translate(10%, 10%);">
                            <i class="bi bi-stars text-warning fs-5"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold outfit text-dark mb-2">Belum Ada Catatan</h4>
                    <p class="text-muted mb-4 small px-3">Mulai berikan penilaian atau reward kelas pertama Anda untuk membangun kedisiplinan yang lebih baik.</p>
                    <a href="<?= base_url('pelanggaran_kelas/input') ?>" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary border shadow-sm btn-hover-elevate">
                        <i class="bi bi-plus-lg me-1"></i> Buat Catatan Pertama
                    </a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($history as $h): 
                $ket_clean = strtolower(htmlspecialchars($h->keterangan ?? ''));
            ?>
                <div class="col-12 col-md-6 col-lg-4 item-card-rombel" data-tipe="<?= htmlspecialchars($h->tipe) ?>" data-ket="<?= $ket_clean ?>">
                    <div class="glass-card p-4 border-0 shadow-sm h-100 d-flex flex-column position-relative overflow-hidden card-hover-elevate" style="border-radius: 20px;">
                        <!-- Background accent based on type -->
                        <div class="position-absolute top-0 end-0 p-3 opacity-10 pointer-events-none">
                            <i class="bi <?= $h->tipe == 'reward' ? 'bi-star-fill text-success' : 'bi-exclamation-triangle-fill text-danger' ?>" style="font-size: 5rem; transform: rotate(15deg) translate(10px, -10px); display: inline-block;"></i>
                        </div>

                        <div class="d-flex justify-content-between align-items-start mb-4 position-relative z-1">
                            <div class="badge rounded-pill px-3 py-2 fw-bold <?= $h->tipe == 'reward' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?> shadow-sm" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                <i class="bi <?= $h->tipe == 'reward' ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' ?> me-1"></i>
                                <?= strtoupper($h->tipe) ?>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold fs-3 outfit <?= $h->tipe == 'reward' ? 'text-success' : 'text-danger' ?> lh-1 mb-1">
                                    <?= $h->tipe == 'reward' ? '+' : '-' ?><?= $h->point ?>
                                </div>
                                <span class="badge bg-light text-muted border extra-small fw-medium shadow-sm">Poin</span>
                            </div>
                        </div>

                        <div class="mb-3 position-relative z-1">
                            <h4 class="fw-bold outfit text-dark mb-2"><?= $h->rombel_nama ?></h4>
                            <div class="d-flex align-items-center gap-2 text-muted small fw-medium">
                                <i class="bi bi-calendar-event text-primary opacity-75"></i>
                                <span><?= date('d M Y', strtotime($h->tanggal)) ?></span>
                            </div>
                        </div>

                        <div class="p-3 bg-white bg-opacity-50 rounded-3 mb-4 flex-grow-1 position-relative z-1 border border-white border-opacity-25 shadow-sm">
                            <p class="text-dark small mb-0 lh-sm" style="font-weight: 500;"><?= $h->keterangan ?></p>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary border-opacity-10 mt-auto position-relative z-1">
                            <div class="bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center border" style="width: 36px; height: 36px;">
                                <i class="bi bi-person-badge text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block extra-small text-uppercase tracking-wider" style="font-size: 0.65rem;">Dilaporkan Oleh</small>
                                <small class="text-dark fw-bold"><?= $h->guru_nip ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Empty Filter Message (Hidden by default) -->
    <div id="emptyFilterAlert" class="text-center py-5 d-none">
        <div class="glass-card text-center p-5 border-0 shadow-sm mx-auto" style="max-width: 450px; border-radius: 24px;">
            <div class="mb-3">
                <i class="bi bi-filter-circle text-primary opacity-50" style="font-size: 3rem;"></i>
            </div>
            <h5 class="fw-bold outfit text-dark mb-1">Tidak Ditemukan Catatan</h5>
            <p class="text-muted small mb-3">Tidak ada data untuk kategori filter ini.</p>
            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 py-1 fw-bold" onclick="resetFilter()">
                Tampilkan Semua Catatan
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.item-card-rombel');
        const emptyAlert = document.getElementById('emptyFilterAlert');
        const urlParams = new URLSearchParams(window.location.search);
        const initialFilter = urlParams.get('filter') || 'all';

        function applyFilter(type) {
            filterBtns.forEach(btn => {
                if (btn.getAttribute('data-filter') === type) {
                    btn.classList.remove('btn-light', 'border');
                    btn.classList.add('btn-primary', 'shadow-sm');
                } else {
                    btn.classList.remove('btn-primary', 'shadow-sm');
                    btn.classList.add('btn-light', 'border');
                }
            });

            let visibleCount = 0;
            cards.forEach(card => {
                const tipe = card.getAttribute('data-tipe');
                const ket = card.getAttribute('data-ket') || '';
                let show = false;

                if (type === 'all') {
                    show = true;
                } else if (type === 'kebersihan') {
                    show = (ket.includes('bersih') || ket.includes('rapi') || ket.includes('sampah') || ket.includes('kotor') || ket.includes('lingkungan'));
                } else if (type === 'reward') {
                    show = (tipe === 'reward');
                } else if (type === 'pelanggaran') {
                    show = (tipe === 'pelanggaran');
                }

                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            if (emptyAlert) {
                if (visibleCount === 0 && cards.length > 0) {
                    emptyAlert.classList.remove('d-none');
                } else {
                    emptyAlert.classList.add('d-none');
                }
            }
        }

        window.resetFilter = function() {
            applyFilter('all');
        };

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const filter = this.getAttribute('data-filter');
                applyFilter(filter);
            });
        });

        if (initialFilter !== 'all') {
            applyFilter(initialFilter);
        }
    });
</script>

<style>
    .extra-small { font-size: 0.7rem; }
    .premium-header {
        background: linear-gradient(135deg, #0d6efd 0%, #004fb1 100%);
        border-radius: 30px;
        padding: 3.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(13, 110, 253, 0.2);
    }
    .header-shape-1 {
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    .header-shape-2 {
        position: absolute;
        bottom: -30px;
        left: 10%;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        transform: rotate(45deg);
    }
    .z-index-1 { position: relative; z-index: 1; }
    .card-hover-elevate {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-hover-elevate:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
    }
    .btn-hover-elevate {
        transition: transform 0.2s ease;
    }
    .btn-hover-elevate:hover {
        transform: translateY(-2px);
    }
    .tracking-wider {
        letter-spacing: 0.05em;
    }
    .pointer-events-none {
        pointer-events: none;
    }
</style>
