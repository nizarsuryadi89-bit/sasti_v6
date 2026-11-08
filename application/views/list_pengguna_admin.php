<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
        <i class="bi bi-person-plus-fill me-2"></i> BUAT AKUN
    </button>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Manajemen Admin',
        'subtitle' => 'Kelola akses administrator sistem',
        'actions' => $header_actions
    ]);
    ?>

    <!-- Admin List Table -->
    <div class="glass-card p-0 overflow-hidden border-0 shadow-sm reveal" style="animation-delay: 0.1s;">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 border-0 small fw-bold text-muted text-uppercase">Username</th>
                        <th class="px-4 py-3 border-0 small fw-bold text-muted text-uppercase">Level Access</th>
                        <th class="px-4 py-3 border-0 small fw-bold text-muted text-uppercase text-center">Status</th>
                        <th class="px-4 py-3 border-0 small fw-bold text-muted text-uppercase text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php foreach ($users as $u): ?>
                    <tr class="align-middle">
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <span class="fw-bold text-dark"><?= $u->username ?></span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge rounded-pill px-3 py-1 fw-bold <?= $u->level == 'administrator' ? 'bg-danger-subtle text-danger' : 'bg-info-subtle text-info' ?>" style="font-size: 0.7rem;">
                                <?= strtoupper($u->level) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <i class="bi bi-check-circle-fill text-success"></i>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <button class="btn btn-light btn-sm rounded-pill px-3 me-1" onclick="editAdmin(<?= htmlspecialchars(json_encode($u)) ?>)">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </button>
                            <?php if ($u->id != $this->session->userdata('user_id')): ?>
                            <a href="<?= base_url('user/hapus_admin/'.$u->id) ?>" class="btn btn-danger-soft btn-sm rounded-pill px-3" onclick="return confirm('Hapus akun ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Admin -->
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <form action="<?= base_url('user/tambah_admin') ?>" method="post">
                <div class="modal-header border-0 p-4">
                    <h5 class="fw-bold outfit text-dark mb-0">Buat Akun Admin Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" placeholder="Masukkan username..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Set password..." required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Level Akses</label>
                        <select name="level" class="form-select rounded-3" required>
                            <option value="guru">Guru (Staf Pengajar)</option>
                            <option value="admin">Admin (Terbatas)</option>
                            <option value="administrator">Administrator (Penuh)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">SIMPAN AKUN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Admin -->
<div class="modal fade" id="modalEditAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <form action="<?= base_url('user/update_admin') ?>" method="post">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-header border-0 p-4">
                    <h5 class="fw-bold outfit text-dark mb-0">Edit Akun / Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" id="edit_username" class="form-control rounded-3 bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Level Akses</label>
                        <select name="level" id="edit_level" class="form-select rounded-3" required>
                            <option value="guru">Guru (Staf Pengajar)</option>
                            <option value="admin">Admin (Terbatas)</option>
                            <option value="administrator">Administrator (Penuh)</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Password Baru (Kosongkan jika tidak diganti)</label>
                        <input type="password" name="password" class="form-control rounded-3" placeholder="Masukkan password baru untuk reset...">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-pill px-4 fw-bold">UPDATE DATA</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editAdmin(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_username').value = data.username;
        document.getElementById('edit_level').value = data.level;
        
        const modal = new bootstrap.Modal(document.getElementById('modalEditAdmin'));
        modal.show();
    }
</script>

<style>
    .btn-danger-soft {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: none;
    }
    .btn-danger-soft:hover {
        background-color: #dc3545;
        color: white;
    }
    .bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
</style>
