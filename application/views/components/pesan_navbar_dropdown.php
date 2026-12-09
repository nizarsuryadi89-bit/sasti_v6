<?php
$nb_user_id = $this->session->userdata('user_id');
$nb_level = $this->session->userdata('level');
$nb_username = $this->session->userdata('username');
$nb_guru_id = $this->session->userdata('guru_id');

if ($nb_user_id && in_array($nb_level, ['guru', 'admin', 'superadmin', 'administrator', 'kepsek', 'siswa'])):
    $CI =& get_instance();
    $CI->load->model('Pesan_model');
    $nb_unread = $CI->Pesan_model->count_unread_navbar($nb_username, $nb_level, $nb_guru_id);
    $nb_recent = $CI->Pesan_model->get_recent_pesan_navbar($nb_username, $nb_level, 5, $nb_guru_id);
?>
<div class="dropdown">
    <button class="btn btn-light rounded-circle border p-2 position-relative d-flex align-items-center justify-content-center shadow-none"
        type="button" style="width: 38px; height: 38px;" data-bs-toggle="dropdown" aria-expanded="false" title="Kotak Pesan">
        <i class="bi bi-envelope-paper-fill text-secondary" style="font-size: 1rem;"></i>
        <?php if ($nb_unread > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                style="font-size: 0.65rem; margin-top: 6px; margin-left: -8px;">
                <?= $nb_unread > 99 ? '99+' : $nb_unread ?>
            </span>
        <?php endif; ?>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" 
        style="width: min(350px, calc(100vw - 30px)); max-height: 440px; overflow-y: auto; border-radius: 14px; z-index: 1060;">
        <li class="p-3 bg-light border-bottom sticky-top d-flex justify-content-between align-items-center" 
            style="border-radius: 14px 14px 0 0; z-index: 2;">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i class="bi bi-chat-heart-fill"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.88rem;">Kotak Pesan</h6>
                    <small class="text-muted" style="font-size: 0.72rem;">
                        <?= $nb_unread > 0 ? $nb_unread . ' pesan belum dibaca' : 'Semua pesan sudah dibaca' ?>
                    </small>
                </div>
            </div>
            <a href="<?= base_url('pesan') ?>" class="badge bg-primary text-white text-decoration-none px-2.5 py-1.5 rounded-pill" style="font-size: 0.72rem;">
                Buka Semua
            </a>
        </li>

        <?php if (!empty($nb_recent)): ?>
            <?php foreach ($nb_recent as $dm_item): ?>
                <?php
                $is_unread_item = ($dm_item->status === 'unread' || ($nb_level === 'siswa' && $dm_item->status === 'replied'));
                $default_av = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                
                $avatar_img = $default_av;
                if (!empty($dm_item->sender_foto)) {
                    $folder = ($nb_level === 'siswa') ? 'assets/foto_guru/' : 'assets/foto_siswa/';
                    if (file_exists(FCPATH . $folder . $dm_item->sender_foto)) {
                        $avatar_img = base_url($folder . $dm_item->sender_foto);
                    }
                }
                
                $preview_text = !empty($dm_item->isi_pesan) ? $dm_item->isi_pesan : '';
                if ($nb_level === 'siswa' && $dm_item->status === 'replied' && !empty($dm_item->balasan_pesan)) {
                    $preview_text = 'Balasan: ' . $dm_item->balasan_pesan;
                }
                ?>
                <li>
                    <a class="dropdown-item py-2.5 px-3 border-bottom d-flex align-items-start gap-2.5 text-wrap <?= $is_unread_item ? 'bg-light bg-opacity-75' : '' ?>" 
                       href="<?= base_url('pesan#pesan-card-' . $dm_item->pesan_id) ?>" style="transition: background 0.15s;">
                        <img src="<?= $avatar_img ?>" class="rounded-circle mt-1" 
                             style="width: 34px; height: 34px; object-fit: cover; flex-shrink: 0;" 
                             onerror="this.onerror=null; this.src='<?= $default_av ?>'">
                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                <div class="fw-bold text-dark text-truncate" style="font-size: 0.82rem; max-width: 170px;">
                                    <?= htmlspecialchars($dm_item->sender_name ?? 'Pengguna') ?>
                                </div>
                                <?php if (!empty($dm_item->sender_badge)): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-1.5 py-0.5" style="font-size: 0.62rem;">
                                        <?= htmlspecialchars($dm_item->sender_badge) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="text-secondary text-truncate mb-1" style="font-size: 0.74rem; line-height: 1.3; max-width: 250px;">
                                <?= htmlspecialchars(mb_strimwidth($preview_text, 0, 65, '...')) ?>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <small class="text-muted" style="font-size: 0.65rem;">
                                    <i class="bi bi-clock me-1"></i><?= date('d/m/Y H:i', strtotime($dm_item->created_at)) ?>
                                </small>
                                <?php if ($is_unread_item): ?>
                                    <span class="badge bg-danger rounded-pill px-1.5" style="font-size: 0.58rem;">Baru</span>
                                <?php elseif ($dm_item->status === 'replied'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-1.5" style="font-size: 0.58rem;">Dibalas</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="p-2 text-center sticky-bottom bg-white border-top" style="border-radius: 0 0 14px 14px;">
                <a href="<?= base_url('pesan') ?>" class="btn btn-sm btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm" style="font-size: 0.82rem;">
                    <i class="bi bi-envelope-open me-1"></i> Buka Kotak Pesan & DM <?= $nb_unread > 0 ? "($nb_unread)" : "" ?>
                </a>
            </li>
        <?php else: ?>
            <li class="p-4 text-center text-muted">
                <i class="bi bi-chat-heart fs-1 d-block mb-2 text-black-50 opacity-50"></i>
                <div class="small fw-medium mb-2">Belum ada pesan masuk</div>
                <a href="<?= base_url('pesan') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 text-decoration-none small">
                    Buka Kotak Pesan
                </a>
            </li>
        <?php endif; ?>
    </ul>
</div>
<?php endif; ?>

