<div class="container-fluid mt-4 pt-3">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle me-1"></i> <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i> <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Unified Header Component -->
    <?php $this->load->view('components/header', [
        'title' => 'Jurnal Wali Kelas',
        'subtitle' => 'Riwayat catatan Anda untuk siswa di kelas ' . htmlspecialchars($rombel->rombel_nama)
    ]); ?>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tableJurnal">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="20%">Nama Siswa</th>
                            <th width="10%">Kelas</th>
                            <th>Catatan</th>
                            <th class="text-center" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jurnal_list)): ?>
                            <?php $no = 1; foreach ($jurnal_list as $j): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-medium text-dark"><?= date('d M Y', strtotime($j->tanggal)) ?></div>
                                        <small class="text-muted"><?= date('H:i', strtotime($j->tanggal)) ?></small>
                                    </td>
                                    <td>
                                         <div class="d-flex align-items-center">
                                             <?php if (!empty($j->foto) && file_exists(FCPATH . 'assets/foto_siswa/' . $j->foto)): ?>
                                                 <img src="<?= base_url('assets/foto_siswa/' . $j->foto) ?>" class="siswa-avatar me-2" style="width:40px;height:40px;object-fit:cover;" />
                                             <?php else: ?>
                                                 <div class="siswa-initial me-2" style="width:40px;height:40px;background:var(--p-info);color:white;display:flex;align-items:center;justify-content:center;font-weight:700;">
                                                     <?= strtoupper(substr($j->nama, 0, 1)) ?>
                                                 </div>
                                             <?php endif; ?>
                                             <div>
                                                 <div class="fw-bold text-primary"><?= htmlspecialchars($j->nama) ?></div>
                                                 <small class="text-muted"><?= htmlspecialchars($j->nim) ?></small>
                                             </div>
                                         </div>
                                     </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($j->rombel_nama) ?></span>
                                    </td>
                                    <td>
                                        <p class="mb-0 text-muted" style="white-space: pre-wrap; font-size: 0.9rem;"><?= htmlspecialchars($j->catatan) ?></p>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary btn-edit-jurnal me-1" data-id="<?= $j->id ?>" data-catatan="<?= htmlspecialchars($j->catatan) ?>" title="Edit Jurnal"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-sm btn-outline-danger btn-delete-jurnal" data-id="<?= $j->id ?>" title="Hapus Jurnal">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                    Anda belum memiliki catatan jurnal untuk siswa manapun.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Jurnal Modal -->
<div class="modal fade" id="modalEditJurnal" tabindex="-1" aria-labelledby="modalEditJurnalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditJurnalLabel">Edit Jurnal</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('walikelas/edit_jurnal') ?>" method="post">
        <div class="modal-body">
          <input type="hidden" name="id" id="edit_jurnal_id">
          <div class="mb-3">
            <label for="edit_catatan" class="form-label">Catatan</label>
            <textarea class="form-control" id="edit_catatan" name="catatan" rows="4" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi DataTable jika tersedia
    if (typeof jQuery !== 'undefined' && $.fn.DataTable) {
        $('#tableJurnal').DataTable({
            language: {
                "sEmptyTable":   "Tidak ada data yang tersedia pada tabel ini",
                "sProcessing":   "Sedang memproses...",
                "sLengthMenu":   "Tampilkan _MENU_ entri",
                "sZeroRecords":  "Tidak ditemukan data yang sesuai",
                "sInfo":         "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                "sInfoEmpty":    "Menampilkan 0 sampai 0 dari 0 entri",
                "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                "sInfoPostFix":  "",
                "sSearch":       "Cari:",
                "sUrl":          "",
                "oPaginate": {
                    "sFirst":    "Pertama",
                    "sPrevious": "Sebelumnya",
                    "sNext":     "Selanjutnya",
                    "sLast":     "Terakhir"
                }
            },
            order: [[1, 'desc']], // Urutkan berdasarkan tanggal (kolom index 1) secara descending
            pageLength: 25,
        });

        // Edit jurnal modal handling
        $('.btn-edit-jurnal').on('click', function(){
            const id = $(this).data('id');
            const catatan = $(this).data('catatan');
            $('#edit_jurnal_id').val(id);
            $('#edit_catatan').val(catatan);
            $('#modalEditJurnal').modal('show');
        });
    }

    // Fungsi Hapus Jurnal
    const deleteButtons = document.querySelectorAll('.btn-delete-jurnal');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            if (confirm('Apakah Anda yakin ingin menghapus catatan jurnal ini?')) {
                fetch('<?= base_url('walikelas/hapus_jurnal_ajax') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + encodeURIComponent(id)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Reload halaman untuk memperbarui daftar
                        window.location.reload();
                    } else {
                        alert('Gagal menghapus jurnal. Silakan coba lagi.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan pada sistem.');
                });
            }
        });
    });
});
</script>

<!-- Add Jurnal Modal -->
<div class="modal fade" id="modalAddJurnal" tabindex="-1" aria-labelledby="modalAddJurnalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalAddJurnalLabel">Upload Jurnal Manual</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('walikelas/upload_jurnal') ?>" method="post" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="mb-3">
            <label for="tgl_jurnal" class="form-label">Tanggal Jurnal</label>
            <input type="date" class="form-control" id="tgl_jurnal" name="tanggal" required>
          </div>
          <div class="mb-3">
            <label for="nim_jurnal" class="form-label">NIM Siswa</label>
            <input type="text" class="form-control" id="nim_jurnal" name="nim" placeholder="Masukkan NIM" required>
          </div>
          <div class="mb-3">
            <label for="file_jurnal" class="form-label">File Jurnal (PDF)</label>
            <input type="file" class="form-control" id="file_jurnal" name="file_jurnal" accept="application/pdf" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

