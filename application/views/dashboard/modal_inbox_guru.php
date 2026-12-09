<?php
if (!isset($pesan_masuk_guru)) {
    $CI =& get_instance();
    $CI->load->model('Pesan_model');
    $uname = $CI->session->userdata('username');
    $g_id = $CI->session->userdata('guru_id');
    $nips = $CI->Pesan_model->get_user_nips($uname, $g_id);
    $pesan_masuk_guru = $CI->Pesan_model->get_pesan_masuk_guru($nips);
}
?>
<!-- Modal Inbox / Kotak Masuk Guru -->
<div class="modal fade" id="modalInboxGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%); color: white;">
                <h5 class="modal-title fw-bold outfit mb-0"><i class="bi bi-envelope-paper-fill me-2"></i> Kotak Masuk (DM Siswa)</h5>
                <a href="<?= base_url('pesan') ?>" class="btn btn-sm btn-light text-primary fw-bold rounded-pill ms-auto me-3 px-3">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka Halaman Pesan
                </a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                
                <div class="d-flex flex-column gap-3">
                    <?php if(!empty($pesan_masuk_guru)): foreach($pesan_masuk_guru as $pm): ?>
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-2" id="pesan-card-<?= $pm->pesan_id ?>">
                            <div class="card-header border-bottom-0 pt-3 pb-1 d-flex justify-content-between align-items-center" 
                                style="background: <?= $pm->status == 'unread' ? '#fdf4ff' : '#ffffff' ?>;">
                                <div class="d-flex align-items-center gap-2">
                                    <?php
                                    $default_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                                    $foto_url = (!empty($pm->foto_siswa) && file_exists(FCPATH . 'assets/foto_siswa/' . $pm->foto_siswa))
                                        ? base_url('assets/foto_siswa/' . $pm->foto_siswa)
                                        : $default_avatar;
                                    ?>
                                    <img src="<?= $foto_url ?>" class="rounded-circle" style="width:30px; height:30px; object-fit:cover;" onerror="this.onerror=null; this.src='<?= $default_avatar ?>'">
                                    <div>
                                        <span class="fw-bold text-dark d-block" style="font-size:0.9rem; line-height:1.2;"><?= htmlspecialchars($pm->nama_siswa) ?></span>
                                        <span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:0.6rem;"><?= htmlspecialchars($pm->rombel_nama) ?></span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block" style="font-size:0.75rem;"><?= date('d M Y, H:i', strtotime($pm->created_at)) ?></small>
                                    <?php if($pm->status == 'unread'): ?>
                                        <span class="badge bg-danger rounded-pill" style="font-size:0.6rem;" id="badge-unread-<?= $pm->pesan_id ?>">Baru</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="card-body py-2" style="background: <?= $pm->status == 'unread' ? '#fdf4ff' : '#ffffff' ?>;">
                                <div class="p-3 bg-white border rounded-3 text-dark small mb-3">
                                    <?= nl2br(htmlspecialchars($pm->isi_pesan)) ?>
                                </div>
                                
                                <?php if($pm->status == 'replied' && !empty($pm->balasan_pesan)): ?>
                                    <div class="mt-2 ps-4">
                                        <small class="text-success fw-bold d-block mb-1"><i class="bi bi-reply-fill"></i> Balasan Anda: (<?= date('d M Y, H:i', strtotime($pm->updated_at)) ?>)</small>
                                        <div class="p-3 bg-success bg-opacity-10 text-dark small rounded-3" style="border-left: 3px solid #10b981;">
                                            <?= nl2br(htmlspecialchars($pm->balasan_pesan)) ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="bg-light p-3 rounded-3" id="reply-box-<?= $pm->pesan_id ?>">
                                        <form class="formBalasPesan" onsubmit="balasPesan(event, <?= $pm->pesan_id ?>)">
                                            <input type="hidden" name="pesan_id" value="<?= $pm->pesan_id ?>">
                                            <textarea name="balasan_pesan" class="form-control mb-2 text-sm" rows="2" placeholder="Tulis balasan Anda di sini..." required></textarea>
                                            <div class="d-flex justify-content-end">
                                                <button type="submit" class="btn btn-sm btn-primary rounded-pill fw-bold px-4" id="btn-balas-<?= $pm->pesan_id ?>">
                                                    <i class="bi bi-send-fill"></i> Balas
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-envelope-paper fs-1 mb-2"></i>
                            <p class="mb-0">Belum ada pesan masuk.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
            <div class="modal-footer border-0 bg-light pt-0 d-flex justify-content-between gap-2">
                <a href="<?= base_url('pesan') ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                    <i class="bi bi-envelope-open me-1"></i> Buka Halaman Pesan Lengkap
                </a>
                <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
// Tandai pesan sudah dibaca saat modal dibuka (bisa juga dibuat trigger saat accordion dibuka, tapi untuk simpel kita biarkan atau via API)
document.addEventListener('DOMContentLoaded', function() {
    const modalInbox = document.getElementById('modalInboxGuru');
    if (modalInbox) {
        modalInbox.addEventListener('shown.bs.modal', function () {
            // Opsional: Hit API untuk menandai semua pesan yang tampil sebagai Read jika dibutuhkan
            // Saat ini kita biarkan status menjadi 'replied' saat dibalas
        });
    }
});

function balasPesan(e, pesanId) {
    e.preventDefault();
    const form = e.target;
    const btn = document.getElementById('btn-balas-' + pesanId);
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    
    const formData = new FormData(form);
    
    fetch('<?= base_url('pesan/balas_pesan') ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Balasan terkirim',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire('Gagal', data.message, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill"></i> Balas';
        }
    })
    .catch(err => {
        Swal.fire('Error', 'Terjadi kesalahan jaringan', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill"></i> Balas';
    });
}
</script>
