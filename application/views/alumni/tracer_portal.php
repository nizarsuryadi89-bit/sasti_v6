<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Alumni - Tracer Study | SASTI PATAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --p-primary: #0f172a;
            --p-accent: #d4af37;
            --p-bg: #f8fafc;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--p-bg);
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(16, 185, 129, 0.05) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .outfit { font-family: 'Outfit', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 32px;
            padding: 3rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }
        .form-control {
            border-radius: 16px;
            padding: 1rem 1.25rem;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-weight: 500;
        }
        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
            background: white;
        }
        .btn-update {
            background: var(--p-primary);
            color: white;
            border-radius: 16px;
            padding: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            border: none;
            width: 100%;
        }
        .btn-update:hover {
            background: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
            color: white;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: #f1f5f9;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 2rem;
            color: var(--p-primary);
        }
        .back-btn {
            position: fixed;
            top: 2rem;
            left: 2rem;
            text-decoration: none;
            color: var(--p-primary);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 0.75rem 1.25rem;
            border-radius: 100px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <a href="<?= base_url() ?>" class="back-btn">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>

    <div class="glass-card text-center" id="verification-step">
        <div class="icon-box">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h2 class="outfit fw-800 mb-2">Tracer Study</h2>
        <p class="text-muted mb-4 px-4">Verifikasi data Anda untuk memperbarui informasi karir alumni</p>

        <form id="form-verifikasi">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-uppercase ms-1">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Sesuai Ijazah" required>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold text-uppercase ms-1">NIS (NIM)</label>
                <input type="text" name="nis" class="form-control" placeholder="Masukkan NIS Anda" required>
            </div>
            <button type="submit" class="btn-update">
                <i class="bi bi-shield-check me-2"></i> Verifikasi Data
            </button>
            <div class="mt-4 pt-3 border-top">
                <p class="small text-muted mb-2">Angkatan lama dan data tidak ditemukan?</p>
                <button type="button" class="btn btn-outline-dark btn-sm rounded-pill px-3" onclick="showRegistration()">
                    <i class="bi bi-person-plus me-1"></i> Daftar Alumni Baru
                </button>
            </div>
        </form>
    </div>

    <!-- Step 3: Manual Registration (Hidden initially) -->
    <div class="glass-card d-none" id="registration-step">
        <div class="icon-box bg-primary bg-opacity-10 text-primary">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <h2 class="outfit fw-800 mb-1">Daftar Alumni</h2>
        <p class="text-muted small mb-4">Lengkapi data Anda untuk masuk ke sistem</p>

        <form id="form-register">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-uppercase ms-1">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label class="form-label small fw-bold text-uppercase ms-1">NIS (NIM)</label>
                    <input type="text" name="nis" class="form-control" placeholder="Opsional">
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold text-uppercase ms-1">Tahun Lulus</label>
                    <input type="number" name="tahun_lulus" class="form-control" placeholder="Tahun" min="1980" max="<?= date('Y') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-uppercase ms-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select form-control" required>
                    <option value="l">Laki-laki</option>
                    <option value="p">Perempuan</option>
                </select>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-uppercase ms-1">Status Saat Ini</label>
                <select name="status_alumni" id="reg_status_select" class="form-select form-control" required>
                    <option value="mencari_kerja">Mencari Kerja</option>
                    <option value="kuliah">Kuliah</option>
                    <option value="kerja">Bekerja</option>
                    <option value="wirausaha">Berwirausaha</option>
                </select>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold text-uppercase ms-1">Detail Instansi</label>
                <input type="text" name="detail_alumni" id="reg_detail_input" class="form-control" 
                       list="list_univ_reg" placeholder="Nama Kampus / Perusahaan">
                <datalist id="list_univ_reg"></datalist>
            </div>
            <button type="submit" class="btn-update">
                <i class="bi bi-check-circle me-2"></i> Simpan Data Alumni
            </button>
            <button type="button" class="btn btn-link text-muted mt-2 text-decoration-none small" onclick="location.reload()">
                Kembali ke Verifikasi
            </button>
        </form>
    </div>

    <!-- Step 2: Update Form (Hidden initially) -->
    <div class="glass-card d-none" id="update-step">
        <div class="icon-box bg-success bg-opacity-10 text-success">
            <i class="bi bi-pencil-square"></i>
        </div>
        <h2 class="outfit fw-800 mb-1" id="display-nama">Nama Alumni</h2>
        <p class="text-muted small mb-4">NIS: <span id="display-nis"></span></p>

        <form id="form-update">
            <input type="hidden" name="nim" id="input-nim">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-uppercase ms-1">Status Saat Ini</label>
                <select name="status_alumni" id="status_select" class="form-select form-control" required>
                    <option value="kuliah">Studi Lanjut (Kuliah)</option>
                    <option value="kerja">Bekerja</option>
                    <option value="wirausaha">Berwirausaha / Bisnis</option>
                    <option value="mencari_kerja">Mencari Kerja</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold text-uppercase ms-1">Detail Instansi / Kampus</label>
                <input type="text" name="detail_alumni" id="detail_input" class="form-control" 
                       list="list_univ" placeholder="Nama Kampus / Perusahaan">
                <datalist id="list_univ"></datalist>
                <div id="loading-univ" class="extra-small mt-2 text-info d-none">
                    <div class="spinner-border spinner-border-sm me-1"></div> Loading universitas...
                </div>
            </div>
            <button type="submit" class="btn-update">
                <i class="bi bi-cloud-upload me-2"></i> Simpan Pembaruan
            </button>
            <button type="button" class="btn btn-link text-muted mt-3 text-decoration-none small" onclick="location.reload()">
                Bukan data saya? Cari lagi
            </button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            // Step 1: Verification
            $('#form-verifikasi').on('submit', function(e) {
                e.preventDefault();
                const btn = $(this).find('button');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Memverifikasi...');

                $.ajax({
                    url: '<?= base_url("alumni/verifikasi_tracer") ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(res) {
                        if(res.success) {
                            $('#verification-step').addClass('d-none');
                            $('#update-step').removeClass('d-none');
                            $('#display-nama').text(res.data.nama);
                            $('#display-nis').text(res.data.nim);
                            $('#input-nim').val(res.data.nim);
                            $('#status_select').val(res.data.status_alumni || 'mencari_kerja');
                            $('#detail_input').val(res.data.detail_alumni || '');
                            
                            if(res.data.status_alumni === 'kuliah') fetchUniv();
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                            btn.prop('disabled', false).html('<i class="bi bi-shield-check me-2"></i> Verifikasi Data');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
                        btn.prop('disabled', false).html('<i class="bi bi-shield-check me-2"></i> Verifikasi Data');
                    }
                });
            });

            // Step 2: Update Submission
            $('#form-update').on('submit', function(e) {
                e.preventDefault();
                const btn = $(this).find('button');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Menyimpan...');

                $.ajax({
                    url: '<?= base_url("alumni/update_mandiri") ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(res) {
                        if(res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.message,
                                confirmButtonColor: '#0f172a'
                            }).then(() => {
                                window.location.href = '<?= base_url() ?>';
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                            btn.prop('disabled', false).html('<i class="bi bi-cloud-upload me-2"></i> Simpan Pembaruan');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
                        btn.prop('disabled', false).html('<i class="bi bi-cloud-upload me-2"></i> Simpan Pembaruan');
                    }
                });
            });

            // API University Integration
            async function fetchUniv() {
                const list = $('#list_univ');
                const loading = $('#loading-univ');
                if(list.children().length > 0) return;

                try {
                    loading.removeClass('d-none');
                    const response = await fetch('<?= base_url("web/get_universitas") ?>');
                    const resJson = await response.json();
                    const listData = resJson.data || [];
                    const uniqueNames = [...new Set(listData)].sort();
                    
                    uniqueNames.forEach(name => {
                        list.append(`<option value="${name}">`);
                    });
                } catch(e) {
                    console.error(e);
                } finally {
                    loading.addClass('d-none');
                }
            }

            $('#status_select').on('change', function() {
                if($(this).val() === 'kuliah') fetchUniv();
            });

            $('#reg_status_select').on('change', function() {
                if($(this).val() === 'kuliah') fetchUniv();
            });

            // Registration Submit
            $('#form-register').on('submit', function(e) {
                e.preventDefault();
                const btn = $(this).find('button');
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Menyimpan...');

                $.ajax({
                    url: '<?= base_url("alumni/simpan_baru") ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(res) {
                        if(res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Selamat Datang!',
                                text: res.message,
                                confirmButtonColor: '#0f172a'
                            }).then(() => {
                                window.location.href = '<?= base_url() ?>';
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                            btn.prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i> Simpan Data Alumni');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
                        btn.prop('disabled', false).html('<i class="bi bi-check-circle me-2"></i> Simpan Data Alumni');
                    }
                });
            });
        });

        function showRegistration() {
            $('#verification-step').addClass('d-none');
            $('#registration-step').removeClass('d-none');
        }

        // Re-use fetchUniv logic
        async function fetchUniv() {
            const lists = [$('#list_univ'), $('#list_univ_reg')];
            const loading = $('#loading-univ'); // Shared if needed, but simple
            
            if(lists[0].children().length > 0) return;

            try {
                const response = await fetch('<?= base_url("web/get_universitas") ?>');
                const resJson = await response.json();
                const listData = resJson.data || [];
                const uniqueNames = [...new Set(listData)].sort();
                
                uniqueNames.forEach(name => {
                    lists.forEach(l => l.append(`<option value="${name}">`));
                });
            } catch(e) {}
        }
    </script>
</body>
</html>
