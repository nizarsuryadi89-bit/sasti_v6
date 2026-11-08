<style>
    .notifikasi-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 1.5rem 1rem;
    }
    
    .notifikasi-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
        margin-bottom: 0.75rem;
    }
    
    .notifikasi-card.unread {
        border-left: 4px solid #3b82f6;
        background: #f8fafc;
    }
    
    .notifikasi-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .content-card {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: white;
        overflow: hidden;
    }
    
    @media (max-width: 768px) {
        .notifikasi-container {
            padding: 1rem 0.75rem;
        }
        
        .notifikasi-card {
            margin-bottom: 0.5rem;
        }
        
        .btn {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }
    }
</style>

<div class="notifikasi-container">
    <!-- Header -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="mb-2 fw-bold">
                    <i class="bi bi-bell me-2 text-primary"></i>
                    Notifikasi
                </h2>
                <p class="text-muted mb-0">Notifikasi absensi dan aktivitas Anda</p>
            </div>
            <?php if ($unread_count > 0): ?>
                <button type="button" class="btn btn-primary btn-sm" onclick="markAllRead()">
                    <i class="bi bi-check-all me-1"></i>Tandai Semua Dibaca
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Badge Unread -->
    <?php if ($unread_count > 0): ?>
        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle me-2"></i>
            Anda memiliki <strong><?= $unread_count ?></strong> notifikasi yang belum dibaca
        </div>
    <?php endif; ?>

    <!-- Daftar Notifikasi -->
    <div class="content-card">
        <div class="card-body p-0">
            <?php if (!empty($notifikasi)): ?>
                <div class="p-3">
                    <?php foreach ($notifikasi as $notif): ?>
                        <div class="notifikasi-card <?= $notif->status == 'unread' ? 'unread' : '' ?>" 
                             id="notif-<?= $notif->id ?>">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1 me-3">
                                        <div class="d-flex align-items-center mb-2 flex-wrap">
                                            <?php if ($notif->status == 'unread'): ?>
                                                <span class="badge bg-primary me-2 mb-1">Baru</span>
                                            <?php endif; ?>
                                            <h6 class="mb-0 fw-semibold">
                                                <?= html_escape($notif->judul) ?>
                                            </h6>
                                        </div>
                                        <p class="mb-2 text-muted small">
                                            <?= html_escape($notif->pesan) ?>
                                        </p>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            <?= date('d M Y H:i', strtotime($notif->created_at)) ?>
                                        </small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <?php if ($notif->status == 'unread'): ?>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary" 
                                                    onclick="markRead(<?= $notif->id ?>)"
                                                    title="Tandai sebagai dibaca">
                                                <i class="bi bi-check"></i>
                                            </button>
                                        <?php else: ?>
                                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 px-3">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                    <p class="text-muted mt-3 mb-0">Tidak ada notifikasi</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Mark as read
function markRead(id) {
    fetch('<?= base_url('notifikasi/mark_read/') ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success || response.ok) {
                const notifElement = document.getElementById('notif-' + id);
                if (notifElement) {
                    // Remove unread styling
                    notifElement.classList.remove('unread');
                    
                    // Remove badge if exists
                    const badge = notifElement.querySelector('.badge.bg-primary');
                    if (badge) {
                        badge.remove();
                    }
                    
                    // Replace button with check icon
                    const button = notifElement.querySelector('button');
                    if (button) {
                        button.outerHTML = '<i class="bi bi-check-circle-fill text-success fs-5"></i>';
                    }
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Reload page as fallback
            location.reload();
        });
}

// Mark all as read
function markAllRead() {
    Swal.fire({
        title: 'Tandai Semua Dibaca?',
        text: 'Semua notifikasi akan ditandai sebagai sudah dibaca',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tandai Semua',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= base_url('notifikasi/mark_all_read') ?>';
        }
    });
}

// Auto-refresh notifikasi setiap 30 detik
setInterval(function() {
    fetch('<?= base_url('notifikasi/get_realtime') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.unread_count > 0) {
                // Refresh page jika ada notifikasi baru
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
}, 30000);
</script>

