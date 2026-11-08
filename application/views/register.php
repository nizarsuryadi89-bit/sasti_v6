<div class="container" style="max-width:400px;margin-top:80px;">
    <div class="card shadow">
        <div class="card-body">
            <img src="<?= base_url('assets/logo_patas.png') ?>" alt="" class="img-fluid mb-3" style="max-width:100px; display:block; margin:auto;">
            <h3 class="text-center mb-4"><i class="bi bi-person-plus"></i> Daftar User</h3>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger text-center">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <form method="post" action="<?= site_url('auth/do_register') ?>">
                <div class="mb-3">
                    <label for="username" class="form-label">Masukkan NIS Anda</label>
                    <input type="text" class="form-control" id="username" name="username" required autofocus pattern="[0-9]{8,12}" title="NIS harus terdiri dari 8 hingga 10 digit angka.">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required minlength="6">
                </div>
                <div class="mb-3">
                    <label for="level" class="form-label">Sebagai</label>
                    <select class="form-select" id="level" name="level" required>
                       
                        <option value="siswa">Siswa</option>
                        
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
            <div class="mt-3 text-center">
                <a href="<?= site_url('auth') ?>">Sudah punya akun? Login</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if ($this->session->flashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '<?= $this->session->flashdata('error') ?>',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>
<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= $this->session->flashdata('success') ?>',
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>
