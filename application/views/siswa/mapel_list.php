<!-- Import Google Fonts: Outfit for titles, Inter for body -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #6366f1;
        --accent-glow: rgba(99, 102, 241, 0.3);
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    h1, h2, h3, h4, h5, h6, .outfit { font-family: 'Outfit', sans-serif; }

    .student-mobile-wrapper {
        max-width: 450px; margin: 0 auto; background: #f8fafc; min-height: 100vh;
        padding-bottom: 100px; position: relative; box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }

    .header-premium {
        background: var(--primary-gradient); padding: 40px 20px 50px;
        border-radius: 0 0 40px 40px; position: relative; overflow: hidden;
    }

    .header-premium::after {
        content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .jr-card {
        border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); box-shadow: var(--card-shadow);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); background: white;
        overflow: hidden;
    }
    .jr-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

    .reveal { animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
    @keyframes reveal { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .score-badge {
        width: 36px; height: 36px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-family: 'Outfit', sans-serif; font-size: 0.8rem;
    }

    .btn-action {
        height: 32px; padding: 0 10px; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 4px;
        font-size: 0.75rem; font-weight: 600; transition: 0.2s; text-decoration: none;
    }
    .btn-materi { background: #eff6ff; color: #2563eb; }
    .btn-kuis { background: #fff7ed; color: #ea580c; }
    .btn-materi:hover { background: #2563eb; color: white; }
    .btn-kuis:hover { background: #ea580c; color: white; }

    .search-box {
        background: white; border-radius: 20px; padding: 12px 20px;
        border: 1px solid #e2e8f0; margin-top: -30px; position: relative; z-index: 10;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
    }
</style>

<div class="student-mobile-wrapper">
    <div class="header-premium reveal">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="<?= base_url('home') ?>" class="btn btn-sm btn-light bg-white bg-opacity-25 border-0 rounded-circle text-white shadow-sm" style="width:36px; height:36px; display:flex; align-items:center; justify-content:center; backdrop-filter: blur(5px); position: relative; z-index: 10;">
                <i class="bi bi-chevron-left fs-5" style="margin-right:2px;"></i>
            </a>
            <h5 class="text-white fw-bold mb-0 outfit">Mata Pelajaran</h5>
            <div style="width: 36px;"></div>
        </div>
        <h2 class="text-white fw-bold outfit mb-1">Kurikulum Saya</h2>
        <p class="text-white-50 small mb-0"><?= count($student_subjects) ?> Pelajaran Terdaftar</p>
    </div>

    <div class="px-3">
        <div class="search-box reveal" style="animation-delay: 0.1s;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-search text-muted"></i>
                <input type="text" id="subjectSearch" class="form-control border-0 p-0 shadow-none small" placeholder="Cari mata pelajaran...">
            </div>
        </div>

        <div class="mt-4 d-flex flex-column gap-3" id="subjectList">
            <?php foreach ($student_subjects as $i => $sub): 
                $colorClass = $sub['score'] >= 75 ? 'success' : ($sub['score'] >= 60 ? 'warning' : 'danger');
                if (!$sub['has_score']) $colorClass = 'secondary opacity-50';
            ?>
                <div class="jr-card p-2 px-3 reveal subject-item" style="animation-delay: <?= ($i+2) * 0.1 ?>s" data-name="<?= strtolower($sub['nama']) ?>">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="score-badge bg-<?= $colorClass ?> bg-opacity-10 text-<?= $colorClass ?>">
                                <?= $sub['has_score'] ? round($sub['score']) : '-' ?>
                            </div>
                            <div>
                                <h6 class="fw-bold outfit mb-0 text-dark" style="font-size: 0.9rem;"><?= $sub['nama'] ?></h6>
                                <p class="text-muted extra-small mb-0">Rombel: <?= $siswa_data['rombel_nama'] ?></p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="<?= base_url('home/materi_siswa/' . $sub['jadwal_id']) ?>" class="btn-action btn-materi" title="Materi">
                                <i class="bi bi-journal-bookmark-fill"></i> Materi
                            </a>
                            <a href="<?= base_url('home/kuis_siswa/' . $sub['jadwal_id']) ?>" class="btn-action btn-kuis" title="Kuis">
                                <i class="bi bi-lightning-charge-fill"></i> Kuis
                            </a>
                        </div>
                    </div>
                    
                    <div class="mt-2">
                        <div class="progress" style="height: 4px; background: #f1f5f9;">
                            <div class="progress-bar rounded-pill bg-<?= $colorClass ?>" style="width: <?= $sub['score'] ?>%"></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    document.getElementById('subjectSearch').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        document.querySelectorAll('.subject-item').forEach(item => {
            const name = item.getAttribute('data-name');
            if (name.includes(term)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>
