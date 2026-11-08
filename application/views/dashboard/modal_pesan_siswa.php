<!-- Modal Pesan / DM Siswa -->
<div class="modal fade" id="modalPesanSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%); color: white;">
                <h5 class="modal-title fw-bold outfit"><i class="bi bi-chat-dots-fill me-2"></i> Pesan (DM) Guru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                
                <ul class="nav nav-pills mb-3" id="pills-tab-pesan" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-4 fw-bold shadow-sm me-2" id="pills-kirim-tab" data-bs-toggle="pill" data-bs-target="#pills-kirim" type="button" role="tab">Tulis Pesan Baru</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-4 fw-bold shadow-sm" id="pills-riwayat-tab" data-bs-toggle="pill" data-bs-target="#pills-riwayat" type="button" role="tab">Riwayat Pesan</button>
                    </li>
                </ul>
                
                <div class="tab-content mt-4" id="pills-tabContentPesan">
                    
                    <!-- Tab Tulis Pesan -->
                    <div class="tab-pane fade show active" id="pills-kirim" role="tabpanel">
                        <form id="formKirimPesan">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark small">Kirim Ke Guru (Tujuan)</label>
                                <select name="penerima_nip" class="form-select rounded-4 p-3 bg-white border-0 shadow-sm" required>
                                    <option value="">-- Pilih Guru Tujuan --</option>
                                    <?php if(isset($guru_tujuan_pesan)): foreach($guru_tujuan_pesan as $g): ?>
                                        <option value="<?= htmlspecialchars($g->guru_nip) ?>"><?= htmlspecialchars($g->guru_namalengkap) ?> <?= (!empty($g->guru_mapel) ? '('.$g->guru_mapel.')' : '') ?></option>
                                    <?php endforeach; endif; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-dark small">Isi Pesan Anda</label>
                                <textarea name="isi_pesan" class="form-control rounded-4 p-3 bg-white border-0 shadow-sm" rows="5" placeholder="Tuliskan pesan / pertanyaan Anda dengan sopan..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold py-2 shadow-sm" id="btnKirimPesan">
                                <i class="bi bi-send-fill me-2"></i> Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>

                    <!-- Tab Riwayat Pesan -->
                    <div class="tab-pane fade" id="pills-riwayat" role="tabpanel">
                        <div class="d-flex flex-column gap-3">
                            <?php if(!empty($pesan_siswa)): foreach($pesan_siswa as $ps): ?>
                                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                                    <div class="card-header bg-white border-bottom-0 pt-3 pb-1 d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <?php
                                            $default_avatar = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2394a3b8'%3E%3Cpath d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z'/%3E%3C/svg%3E";
                                            $foto_url = (!empty($ps->foto_guru) && file_exists(FCPATH . 'assets/foto_guru/' . $ps->foto_guru))
                                                ? base_url('assets/foto_guru/' . $ps->foto_guru)
                                                : $default_avatar;
                                            ?>
                                            <img src="<?= $foto_url ?>" class="rounded-circle" style="width:30px; height:30px; object-fit:cover;" onerror="this.onerror=null; this.src='<?= $default_avatar ?>'">
                                            <span class="fw-bold text-dark" style="font-size:0.9rem;">Ke: <?= htmlspecialchars($ps->nama_guru) ?></span>
                                        </div>
                                        <small class="text-muted" style="font-size:0.75rem;"><?= date('d M Y, H:i', strtotime($ps->created_at)) ?></small>
                                    </div>
                                    <div class="card-body py-2">
                                        <div class="p-3 bg-light rounded-3 text-dark small mb-2" style="border-left: 3px solid #8e44ad;">
                                            <?= nl2br(htmlspecialchars($ps->isi_pesan)) ?>
                                        </div>
                                        
                                        <?php if($ps->status == 'replied' && !empty($ps->balasan_pesan)): ?>
                                            <div class="mt-3 ps-4">
                                                <small class="text-success fw-bold d-block mb-1"><i class="bi bi-reply-fill"></i> Balasan Guru: (<?= date('d M Y, H:i', strtotime($ps->updated_at)) ?>)</small>
                                                <div class="p-3 bg-success bg-opacity-10 text-dark small rounded-3" style="border-left: 3px solid #10b981;">
                                                    <?= nl2br(htmlspecialchars($ps->balasan_pesan)) ?>
                                                </div>
                                            </div>
                                        <?php elseif($ps->status == 'read'): ?>
                                            <div class="text-end mt-2">
                                                <small class="text-info fw-bold"><i class="bi bi-check2-all"></i> Sudah dibaca oleh guru</small>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-end mt-2">
                                                <small class="text-muted"><i class="bi bi-check2"></i> Belum dibaca</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; else: ?>
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-chat-square-dots fs-1 mb-2"></i>
                                    <p class="mb-0">Belum ada riwayat pesan.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer border-0 bg-light pt-0">
                <button type="button" class="btn btn-secondary rounded-pill w-100 fw-bold" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const formKirim = document.getElementById('formKirimPesan');
    if(formKirim) {
        formKirim.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnKirimPesan');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mengirim...';
            
            const formData = new FormData(this);
            fetch('<?= base_url('pesan/kirim_pesan') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-send-fill me-2"></i> Kirim Pesan Sekarang';
                }
            })
            .catch(err => {
                Swal.fire('Error', 'Terjadi kesalahan pada jaringan', 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send-fill me-2"></i> Kirim Pesan Sekarang';
            });
        });
    }
});
</script>
