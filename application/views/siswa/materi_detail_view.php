<?php 
$user_id = $this->session->userdata('user_id');
$siswa_data = $this->db->select('tbl_siswa.*, tbl_rombel.rombel_nama')
    ->from('tbl_siswa')
    ->join('users', 'users.username = tbl_siswa.nim')
    ->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left')
    ->where('users.id', $user_id)
    ->get()
    ->row_array();
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        --accent-color: #10b981;
        --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }

    body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
    h1, h2, h3, h4, outfit { font-family: 'Outfit', sans-serif; }

    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        padding-bottom: 100px;
        position: relative;
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.05);
    }

    .profile-header-premium {
        background: var(--primary-gradient); padding: 30px 20px 40px;
        border-radius: 0 0 30px 30px; position: relative; overflow: hidden;
    }

    .profile-image-container {
        position: relative; width: 60px; height: 60px; border-radius: 18px;
        padding: 3px; background: linear-gradient(45deg, var(--accent-color), transparent);
    }

    .profile-image-container img {
        width: 100%; height: 100%; object-fit: cover; border-radius: 15px; border: 2px solid #1e293b;
    }

    .reveal { animation: reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
    @keyframes reveal { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .lesson-wrapper { max-width: 800px; margin: 0 auto; padding: 2rem 1rem; }
    .lesson-header {
        background: var(--primary-gradient); border-radius: 24px; padding: 2rem;
        color: white; margin-bottom: 2rem; box-shadow: var(--card-shadow);
    }
    .jr-card { background: white; border-radius: 20px; padding: 2rem; box-shadow: var(--card-shadow); margin-bottom: 1.5rem; border: none; }
    .ratio-16x9 { border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 2rem; }
    .badge-premium { padding: 0.5rem 1.25rem; border-radius: 100px; font-weight: 600; font-size: 0.8rem; }
    
    @media (max-width: 768px) {
        .lesson-header { border-radius: 0 0 24px 24px; margin-bottom: 1.5rem; }
        .jr-card { padding: 1.25rem; border-radius: 15px; }
    }
</style>

<?php 
// Start capturing the main content into a variable to avoid duplication
ob_start(); 
?>

<!-- Main Content Card -->
<div class="jr-card">
    <?php 
    $embedUrl = null;
    if ($materi->link_video) {
        $regExp = '/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/';
        preg_match($regExp, $materi->link_video, $match);
        if ($match && strlen($match[2]) === 11) $embedUrl = "https://www.youtube.com/embed/" . $match[2];
    }
    ?>

    <?php if ($embedUrl): ?>
        <div class="ratio ratio-16x9">
            <iframe src="<?= $embedUrl ?>" title="YouTube video" allowfullscreen></iframe>
        </div>
    <?php endif; ?>

    <?php if (!empty($materi->image_path)): ?>
        <!-- Gambar Materi -->
        <div class="mb-4">
            <a href="<?= base_url('assets/materi/' . $materi->image_path) ?>" target="_blank" title="Klik untuk memperbesar">
                <img src="<?= base_url('assets/materi/' . $materi->image_path) ?>" 
                     alt="Gambar Materi - <?= htmlspecialchars($materi->judul) ?>" 
                     class="img-fluid w-100" 
                     style="border-radius: 16px; object-fit: cover; max-height: 400px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); cursor: zoom-in;">
            </a>
        </div>
    <?php endif; ?>

    <h5 class="fw-bold text-dark mb-3 outfit">Deskripsi / Instruksi:</h5>
    <div class="text-secondary mb-4" style="line-height: 1.7;">
        <?= $materi->deskripsi ?>
    </div>

    <?php if ($materi->kd || $materi->tp): ?>
        <div class="d-flex flex-wrap gap-2 mb-4">
            <?php if ($materi->kd): ?>
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-4 w-100 mb-2">
                    <small class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Capaian Pembelajaran (CP)</small>
                    <div class="small"><?= $materi->kd ?></div>
                </div>
            <?php endif; ?>
            <?php if ($materi->tp): ?>
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-4 w-100">
                    <small class="fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">Tujuan Pembelajaran (TP)</small>
                    <div class="small"><?= $materi->tp ?></div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-column gap-3 mb-4">
        <?php if ($materi->file_path): ?>
            <a href="<?= base_url('assets/materi/' . $materi->file_path) ?>" target="_blank" class="btn btn-primary py-3 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-file-earmark-arrow-down-fill me-2"></i> Unduh File Materi
            </a>
        <?php endif; ?>
        
        <button onclick="toggleSelesai(<?= $materi->id ?>)" class="btn <?= $is_selesai ? 'btn-success' : 'btn-outline-success' ?> py-3 rounded-pill fw-bold border-2">
            <i class="bi bi-<?= $is_selesai ? 'check-circle-fill' : 'circle' ?> me-2"></i> 
            <?= $is_selesai ? 'Selesai (Klik untuk Batal)' : 'Tandai Selesai' ?>
        </button>
    </div>
</div>

<!-- Response Section -->
<div class="jr-card bg-light border-0">
    <h5 class="fw-bold text-dark mb-3 outfit"><i class="bi bi-pencil-square me-2 text-primary"></i> Jawaban / Rangkuman Anda</h5>
    
    <?php if ($respon): ?>
        <div class="badge-premium bg-<?= $respon->skor > 0 ? 'success' : 'primary' ?> bg-opacity-10 text-<?= $respon->skor > 0 ? 'success' : 'primary' ?> mb-3 d-inline-block">
            <?= $respon->skor > 0 ? '<i class="bi bi-stars me-2"></i> Nilai: ' . $respon->skor : '<i class="bi bi-clock-history me-2"></i> Menunggu Nilai' ?>
        </div>
    <?php endif; ?>

    <div id="materiResponStatus" class="mb-2"></div>
    
    <div class="mb-3">
        <label class="form-label small fw-bold text-secondary">Jawaban / Rangkuman:</label>
        <textarea class="materi-jawaban form-control border-0 shadow-sm rounded-4 p-4" rows="5" placeholder="Tuliskan jawaban anda di sini..."><?= $respon ? $respon->jawaban : '' ?></textarea>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-bold text-secondary">Lampiran Dokumen (Opsional):</label>
        <div class="p-3 bg-white rounded-4 border border-dashed text-center" style="border: 2px dashed #e2e8f0;">
            <input type="file" class="materi-file form-control form-control-sm border-0 bg-transparent" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            <small class="text-muted mt-2 d-block"><i class="bi bi-info-circle me-1"></i> Format: PDF, DOC, Gambar (Maks 2MB)</small>
        </div>

        <?php if ($respon && !empty($respon->file_respon)): ?>
            <div class="mt-3 p-3 bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-10 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white p-2 rounded-3 me-3">
                        <i class="bi bi-file-earmark-check fs-5"></i>
                    </div>
                    <div class="text-truncate" style="max-width: 150px;">
                        <small class="fw-bold d-block text-primary">File Terlampir:</small>
                        <small class="text-dark"><?= $respon->file_respon ?></small>
                    </div>
                </div>
                <a href="<?= base_url('assets/materi_respon/' . $respon->file_respon) ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-eye me-1"></i> Lihat
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <button class="btn-kirim-respon btn btn-primary btn-lg w-100 rounded-pill fw-bold shadow-sm py-3" onclick="kirimRespon(this)">
        <i class="bi bi-send-fill me-2"></i> <?= $respon ? 'Update Jawaban' : 'Kirim Jawaban' ?>
    </button>
</div>

<?php 
$main_content_html = ob_get_clean(); 
?>

<!-- MOBILE VERSION -->
<div>
    <div class="student-mobile-wrapper pb-5">
        <div class="profile-header-premium">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="profile-image-container">
                        <img src="<?= base_url('assets/foto_siswa/' . (isset($siswa_data['foto']) ? $siswa_data['foto'] : 'default.jpg'))?>" alt="Profile">
                    </div>
                    <div>
                        <h5 class="text-white fw-bold mb-0 outfit"><?= $siswa_data['nama'] ?? 'LMS' ?></h5>
                        <p class="text-white-50 small mb-0">Detail Materi</p>
                    </div>
                </div>
                <a href="<?= base_url('home/materi_siswa/'.$materi->jadwal_id) ?>" class="btn btn-premium-light rounded-circle p-2">
                    <i class="bi bi-arrow-left text-white"></i>
                </a>
            </div>
            <div class="bg-white bg-opacity-10 rounded-4 p-3 border border-white border-opacity-10">
                <h4 class="text-white fw-bold mb-0 outfit"><?= $materi->judul ?></h4>
            </div>
        </div>
        
        <div class="px-3" style="margin-top: -1.5rem;">
            <?= $main_content_html ?>
        </div>
    </div>
</div>



<script>
function toggleSelesai(materiId) {
    fetch('<?= base_url("home/tandai_materi_selesai/") ?>' + materiId)
    .then(r => r.json())
    .then(res => {
        if(res.status) {
            window.location.reload();
        }
    });
}

function kirimRespon(btnElement) {
    const container = btnElement.closest('.jr-card');
    const jawaban = container.querySelector('.materi-jawaban').value;
    const fileInput = container.querySelector('.materi-file');
    const file = fileInput.files[0];

    if (!jawaban.trim() && !file) { 
        alert('Harap isi jawaban atau lampirkan file terlebih dahulu.'); 
        return; 
    }

    const btn = btnElement;
    const oldText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim data...';
    btn.disabled = true;

    const formData = new FormData();
    formData.append('materi_id', <?= $materi->id ?>);
    formData.append('jawaban', jawaban);
    if (file) {
        formData.append('file_respon', file);
    }

    fetch('<?= base_url("home/simpan_respon_materi") ?>', {
        method: 'POST',
        body: formData
    })
    .then(async r => {
        const text = await r.text();
        try {
            return JSON.parse(text);
        } catch (e) {
            console.error('Server response was not JSON:', text);
            throw new Error('Terjadi kesalahan pada server. Pastikan database sudah diperbarui.');
        }
    })
    .then(res => {
        if (res.status) {
            alert(res.message);
            window.location.reload();
        } else {
            alert(res.message);
            btn.innerHTML = oldText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        alert(err.message);
        btn.innerHTML = oldText;
        btn.disabled = false;
    });
}
</script>
