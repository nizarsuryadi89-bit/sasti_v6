<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
<style>
    .student-mobile-wrapper {
        max-width: 450px;
        margin: 0 auto;
        background: #f8fafc;
        min-height: 100vh;
        box-shadow: 0 0 100px rgba(0, 0, 0, 0.1);
        position: relative;
        padding-bottom: 100px;
    }
    
    .profile-header-container {
        padding: 3rem 1.5rem 2rem;
        background: #1e293b;
        border-radius: 24px;
        color: white;
        margin-bottom: 2rem;
        margin-top: -1.5rem;
        margin-left: -1rem;
        margin-right: -1rem;
    }

    .profile-header-container h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
    }

    .app-card {
        border-radius: 24px;
        border: none;
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .app-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
    }

    .app-card .card-body {
        padding: 2rem;
    }

    .form-label {
        font-weight: 500;
        color: #334155;
        margin-bottom: 0.5rem;
    }

    .form-control,
    .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-control[readonly] {
        background-color: #f1f5f9;
        cursor: not-allowed;
    }

    .profile-photo-upload {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: transform 0.2s;
    }

    .profile-photo-upload:hover {
        transform: scale(1.05);
    }

    .section-divider {
        height: 1px;
        background-color: #e2e8f0;
        margin: 2rem 0;
    }

    .btn-action {
        padding: 0.75rem 2rem;
        font-weight: 500;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .profile-header-container {
            border-radius: 0 0 24px 24px;
            margin-top: 0;
            margin-left: 0;
            margin-right: 0;
            padding: 2rem 1.25rem 1.5rem;
        }

        .app-card .card-body {
            padding: 1.25rem;
        }
    }
</style>

<div class="student-mobile-wrapper">
    <!-- Header Section -->
    <?php
        $this->load->view('components/mobile_header', [
            'header_title' => 'Edit Profil',
            'header_back_url' => base_url('profile')
        ]);
    ?>

    <div class="px-3 pb-4" style="margin-top: -1.5rem; position: relative; z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-12">
            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success_profile')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div><?= $this->session->flashdata('success_profile') ?></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error_profile')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div><?= $this->session->flashdata('error_profile') ?></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (validation_errors()): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
                    <div class="d-flex">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5 flex-shrink-0"></i>
                        <div>
                            Please fix the following errors:
                            <ul class="mb-0 ps-3 mt-1">
                                <?= validation_errors('<li>', '</li>') ?>
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('profile/update_profil') ?>" method="post" class="needs-validation"
                enctype="multipart/form-data" novalidate>
                <div class="app-card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 pb-0">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="bi bi-person-circle me-2 text-primary"></i>Formulir Data Diri
                        </h5>
                    </div>
                    <div class="card-body">
                        <!-- Foto Profil Section -->
                        <div class="text-center mb-5">
                            <div class="position-relative d-inline-block mb-3">
                                <?php if (!empty($siswa['foto'])): ?>
                                    <img src="<?= base_url('assets/foto_siswa/' . htmlspecialchars($siswa['foto'] ?? '')) ?>"
                                        alt="Foto Profil" class="profile-photo-upload" id="preview-foto">
                                <?php else: ?>
                                    <div
                                        class="profile-photo-upload bg-light d-flex align-items-center justify-content-center text-secondary">
                                        <i class="bi bi-person-fill" style="font-size: 3rem;"></i>
                                    </div>
                                <?php endif; ?>
                                <label for="foto"
                                    class="position-absolute bottom-0 end-0 bg-white shadow-sm rounded-circle p-2 border"
                                    style="cursor: pointer;">
                                    <i class="bi bi-camera-fill text-primary"></i>
                                </label>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Foto Profil</h6>
                                <p class="text-muted small mb-2">Klik ikon kamera untuk mengganti foto</p>
                                <input type="file" class="d-none" id="foto" name="foto" accept="image/*"
                                    onchange="previewImage(this)">
                                <small class="d-block text-muted" style="font-size: 0.75rem;">Maksimal 2MB
                                    (JPG/PNG)</small>
                            </div>
                        </div>

                        <!-- Informasi Dasar -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-uppercase text-secondary small mb-3 letter-spacing-1">Informasi
                                Dasar</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label">Nama Lengkap <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                        value="<?= set_value('nama', $siswa['nama'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="nim" class="form-label text-muted">NIS (Readonly)</label>
                                    <input type="text" class="form-control" id="nim"
                                        value="<?= htmlspecialchars($siswa['nim'] ?? '') ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                        value="<?= set_value('tempat_lahir', $siswa['tempat_lahir'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="tgl_lahir" class="form-label">Tanggal Lahir <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir"
                                        value="<?= set_value('tgl_lahir', $siswa['tgl_lahir'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="l" <?= set_select('jenis_kelamin', 'l', ($siswa['jenis_kelamin'] == 'l')) ?>>Laki-laki</option>
                                        <option value="p" <?= set_select('jenis_kelamin', 'p', ($siswa['jenis_kelamin'] == 'p')) ?>>Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="agama" class="form-label">Agama <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="agama" name="agama" required>
                                        <option value="">Pilih Agama</option>
                                        <?php
                                        $agamas = ['Islam', 'Katolik', 'Protestan', 'Hindu', 'Budha', 'Konghucu'];
                                        foreach ($agamas as $rel): ?>
                                            <option value="<?= $rel ?>" <?= set_select('agama', $rel, ($siswa['agama'] ?? '') == $rel) ?>><?= $rel ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="section-divider"></div>

                        <!-- Data Orang Tua & Alamat -->
                        <div class="mb-4">
                            <h6 class="fw-bold text-uppercase text-secondary small mb-3 letter-spacing-1">Kontak & Orang
                                Tua</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                    <input type="text" class="form-control" id="nama_ayah" name="nama_ayah"
                                        value="<?= set_value('nama_ayah', $siswa['nama_ayah'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="nama_ibu" class="form-label">Nama Ibu</label>
                                    <input type="text" class="form-control" id="nama_ibu" name="nama_ibu"
                                        value="<?= set_value('nama_ibu', $siswa['nama_ibu'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Tandai Lokasi Alamat Anda pada Peta</label>
                                    
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" id="searchMapInput" placeholder="Cari kota, jalan, atau area (mis. Tasikmalaya)">
                                        <button class="btn btn-outline-primary" type="button" id="btnSearchMap">
                                            <i class="bi bi-search"></i> Cari
                                        </button>
                                    </div>

                                    <div id="mapEditProfil" style="height: 250px; width: 100%; border-radius: 8px; z-index: 1;"></div>
                                    <small class="text-muted d-block mt-1">Gunakan kotak pencarian atau geser dan klik pada peta untuk menyesuaikan titik lokasi alamat tempat tinggal Anda.</small>
                                    
                                    <input type="hidden" id="latitude" name="latitude" value="<?= htmlspecialchars($siswa['latitude'] ?? '') ?>">
                                    <input type="hidden" id="longitude" name="longitude" value="<?= htmlspecialchars($siswa['longitude'] ?? '') ?>">
                                </div>
                                <div class="col-12 mt-3">
                                    <label for="alamat_lengkap" class="form-label">Alamat Lengkap <span
                                            class="text-danger">*</span></label>
                                    <textarea class="form-control" id="alamat_lengkap" name="alamat_lengkap" rows="3"
                                        required><?= set_value('alamat_lengkap', $siswa['alamat_lengkap'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Info Akademik Readonly -->
                        <div class="alert alert-light border border-secondary border-opacity-25 rounded-3 mb-0">
                            <h6 class="fw-bold text-muted small mb-2"><i class="bi bi-info-circle me-1"></i> Data
                                Akademik (Readonly)</h6>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Kelas</small>
                                    <span class="fw-medium"><?= htmlspecialchars($siswa['rombel_nama'] ?? '-') ?></span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">NISN</small>
                                    <span class="fw-medium"><?= htmlspecialchars($siswa['nisn'] ?? '-') ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end mb-5">
                    <a href="<?= base_url('profile') ?>" class="btn btn-light btn-action me-2 rounded-pill">Batal</a>
                    <button type="submit" class="btn btn-primary btn-action shadow-sm rounded-pill">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    // Preview gambar sebelum upload
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var preview = document.getElementById('preview-foto');
                if (preview) {
                    preview.src = e.target.result;
                } else {
                    const container = document.querySelector('.profile-photo-upload');
                    if (container.tagName !== 'IMG') {
                        const newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.className = 'profile-photo-upload';
                        newImg.id = 'preview-foto';
                        container.parentNode.replaceChild(newImg, container);
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Init Map
        let defaultCenter = [-7.3468, 108.2033]; // Tasikmalaya
        let defaultZoom = 13;
        
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        let initialLat = latInput.value ? parseFloat(latInput.value) : null;
        let initialLng = lngInput.value ? parseFloat(lngInput.value) : null;
        
        let center = (initialLat && initialLng) ? [initialLat, initialLng] : defaultCenter;
        let zoom = (initialLat && initialLng) ? 16 : defaultZoom;

        const mapEditProfil = L.map('mapEditProfil').setView(center, zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(mapEditProfil);

        let marker = null;
        if (initialLat && initialLng) {
            marker = L.marker([initialLat, initialLng]).addTo(mapEditProfil);
        }

        mapEditProfil.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            latInput.value = lat;
            lngInput.value = lng;
            
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(mapEditProfil);
            }
        });

        // Search Map Logic
        const btnSearchMap = document.getElementById('btnSearchMap');
        const searchMapInput = document.getElementById('searchMapInput');
        
        btnSearchMap.addEventListener('click', function() {
            const query = searchMapInput.value.trim();
            if (!query) return;
            
            btnSearchMap.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
            btnSearchMap.disabled = true;

            fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    btnSearchMap.innerHTML = '<i class="bi bi-search"></i> Cari';
                    btnSearchMap.disabled = false;
                    
                    if (data && data.length > 0) {
                        const lat = parseFloat(data[0].lat);
                        const lon = parseFloat(data[0].lon);
                        const newLatLng = new L.LatLng(lat, lon);
                        
                        mapEditProfil.setView(newLatLng, 15);
                        
                        latInput.value = lat;
                        lngInput.value = lon;
                        if (marker) {
                            marker.setLatLng(newLatLng);
                        } else {
                            marker = L.marker(newLatLng).addTo(mapEditProfil);
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tidak Ditemukan',
                            text: 'Lokasi tidak ditemukan, coba kata kunci yang lebih spesifik.',
                            confirmButtonColor: '#3b82f6',
                        });
                    }
                })
                .catch(err => {
                    btnSearchMap.innerHTML = '<i class="bi bi-search"></i> Cari';
                    btnSearchMap.disabled = false;
                    console.error('Error fetching map data:', err);
                });
        });
        
        searchMapInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                btnSearchMap.click();
            }
        });

        // Fix map tile rendering bug inside tabs/cards
        setTimeout(() => { mapEditProfil.invalidateSize(); }, 300);

        // Form Validation & Submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            
            if (!latInput.value || !lngInput.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Lokasi Peta Kosong',
                    text: 'Silakan tandai lokasi rumah Anda di peta terlebih dahulu.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3b82f6',
                });
                return;
            }

            Swal.fire({
                title: 'Simpan Perubahan?',
                text: 'Pastikan data yang Anda masukkan sudah benar.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-4',
                    confirmButton: 'btn btn-primary rounded-pill px-4',
                    cancelButton: 'btn btn-secondary rounded-pill px-4'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>