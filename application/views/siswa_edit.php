<style>
    /* Styling for the edit page */
    .edit-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        margin-bottom: 24px;
        background: #ffffff;
    }
    .edit-card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        border-radius: 12px 12px 0 0;
        padding: 1rem 1.5rem;
    }
    .edit-card-title {
        margin: 0;
        font-weight: 700;
        color: #1e293b;
        font-size: 1.1rem;
    }
    .edit-card-body {
        padding: 1.5rem;
    }
    .form-label {
        font-weight: 600;
        color: #475569;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0.6rem 1rem;
        font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    .page-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: white;
        padding: 2rem 1.5rem;
        border-radius: 16px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .btn-action {
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .btn-action:hover {
        transform: translateY(-2px);
    }
    .leaflet-container { z-index: 1 !important; }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>

<div class="container-fluid py-4">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-1"><i class="bi bi-person-lines-fill me-2"></i>Edit Data Siswa</h3>
            <p class="text-white-50 mb-0">Lengkapi data Buku Induk siswa secara menyeluruh</p>
        </div>
        <div>
            <a href="<?= site_url('siswa') ?>" class="btn btn-light btn-action text-dark">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Gunakan form tradisional atau AJAX, di sini kita gunakan AJAX seperti sebelumnya agar konsisten -->
    <form id="formEditSiswa" enctype="multipart/form-data">
        <input type="hidden" id="edit_nim_old" name="nim_old" value="<?= htmlspecialchars($siswa->nim) ?>">
        <input type="hidden" id="edit_latitude" name="latitude" value="<?= htmlspecialchars($siswa->latitude) ?>">
        <input type="hidden" id="edit_longitude" name="longitude" value="<?= htmlspecialchars($siswa->longitude) ?>">

        <div class="row">
            <!-- Kolom Kiri: Data Utama -->
            <div class="col-xl-4 col-lg-5 mb-4">
                <div class="edit-card h-100">
                    <div class="edit-card-header">
                        <h5 class="edit-card-title"><i class="bi bi-person-badge me-2 text-primary"></i>Data Utama</h5>
                    </div>
                    <div class="edit-card-body">
                        <div class="mb-3">
                            <label class="form-label">NIS (NIM) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nim" required maxlength="20" value="<?= htmlspecialchars($siswa->nim) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NIK (e-KTP)</label>
                            <input type="text" class="form-control" name="nik" maxlength="16" value="<?= htmlspecialchars($siswa->nik) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NISN</label>
                            <input type="text" class="form-control" name="nisn" maxlength="20" placeholder="Nomor Induk Siswa Nasional" value="<?= htmlspecialchars($siswa->nisn ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" required maxlength="100" value="<?= htmlspecialchars($siswa->nama) ?>">
                        </div>

                        <!-- Akun Pembelajaran Belajar.id -->
                        <div class="mb-3 p-3 rounded-3 bg-light border border-primary-subtle position-relative shadow-none">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <label class="form-label fw-bold mb-0 text-primary d-flex align-items-center gap-1.5" style="font-size: 0.85rem;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-1">
                                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
                                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
                                    </svg>
                                    Akun Belajar.id
                                </label>
                                <span class="badge rounded-pill <?= !empty($siswa->belajarid_email) ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' ?>" style="font-size: 0.7rem;">
                                    <?= !empty($siswa->belajarid_status) ? htmlspecialchars($siswa->belajarid_status) : (!empty($siswa->belajarid_email) ? 'Aktif' : 'Belum Ada') ?>
                                </span>
                            </div>

                            <div class="mb-2">
                                <label class="form-label extra-small text-muted mb-1" style="font-size: 0.72rem;">Email Belajar.id</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i class="bi bi-envelope-at text-primary"></i></span>
                                    <input type="email" class="form-control font-monospace" name="belajarid_email" placeholder="nama.siswa@sma.belajar.id" value="<?= htmlspecialchars($siswa->belajarid_email ?? '') ?>">
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-7">
                                    <label class="form-label extra-small text-muted mb-1" style="font-size: 0.72rem;">Password Belajar.id</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-white"><i class="bi bi-key text-muted"></i></span>
                                        <input type="text" class="form-control font-monospace" name="belajarid_password" placeholder="Password akun" value="<?= htmlspecialchars($siswa->belajarid_password ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-5">
                                    <label class="form-label extra-small text-muted mb-1" style="font-size: 0.72rem;">Status Akun</label>
                                    <select class="form-select form-select-sm" name="belajarid_status">
                                        <option value="Aktif" <?= (($siswa->belajarid_status ?? '') == 'Aktif' || (empty($siswa->belajarid_status) && !empty($siswa->belajarid_email))) ? 'selected' : '' ?>>Aktif</option>
                                        <option value="Tidak Aktif" <?= (($siswa->belajarid_status ?? '') == 'Tidak Aktif') ? 'selected' : '' ?>>Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" name="jenis_kelamin" required>
                                <option value="l" <?= $siswa->jenis_kelamin == 'l' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="p" <?= $siswa->jenis_kelamin == 'p' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="tempat_lahir" required maxlength="100" value="<?= htmlspecialchars($siswa->tempat_lahir) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tgl_lahir" required value="<?= htmlspecialchars($siswa->tgl_lahir) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rombel / Kelas <span class="text-danger">*</span></label>
                            <select class="form-select" name="rombel_id" required>
                                <?php if (!empty($rombel)): ?>
                                    <?php foreach ($rombel as $r): ?>
                                        <option value="<?= $r->rombel_id ?>" <?= $siswa->rombel_id == $r->rombel_id ? 'selected' : '' ?>><?= htmlspecialchars($r->rombel_nama) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Agama</label>
                            <input type="text" class="form-control" name="agama" value="<?= htmlspecialchars($siswa->agama) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No HP/WA Ortu Aktif</label>
                            <input type="text" class="form-control" name="no_hp_ortu" maxlength="20" value="<?= htmlspecialchars($siswa->no_hp_ortu) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" name="alamat_lengkap" rows="3"><?= htmlspecialchars($siswa->alamat_lengkap) ?></textarea>
                        </div>
                        
                        
                        <!-- Map Location -->
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Pin Lokasi di Peta</label>
                            <div id="mapEdit" style="height: 250px; width: 100%; border-radius: 8px; z-index: 1; border: 1px solid #cbd5e1;"></div>
                            <small class="text-muted">Klik pada peta untuk mengubah koordinat lintang/bujur siswa.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ganti Foto Profil (Opsional)</label>
                            <input type="file" class="form-control" name="foto" accept="image/*">
                            <?php if(!empty($siswa->foto) && $siswa->foto != 'default.jpg'): ?>
                                <div class="mt-2 text-center">
                                    <img src="<?= base_url('assets/foto_siswa/'.$siswa->foto) ?>" alt="Foto" class="img-thumbnail" style="max-height:100px;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Data Pelengkap -->
            <div class="col-xl-8 col-lg-7">
                
                <!-- Card 2: Pribadi & Fisik -->
                <div class="edit-card mb-4">
                    <div class="edit-card-header">
                        <h5 class="edit-card-title"><i class="bi bi-heart-pulse me-2 text-danger"></i>Pribadi, Tempat Tinggal & Kesehatan</h5>
                    </div>
                    <div class="edit-card-body">
                        <div class="row g-3">
                            <!-- Keluarga -->
                            <div class="col-md-3">
                                <label class="form-label">Anak ke</label>
                                <input type="text" class="form-control" name="anak_ke" value="<?= htmlspecialchars($siswa->anak_ke) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Dari x Saudara</label>
                                <input type="text" class="form-control" name="dari_saudara" value="<?= htmlspecialchars($siswa->dari_saudara) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status Yatim</label>
                                <select class="form-select" name="status_yatim">
                                    <option value="" <?= empty($siswa->status_yatim) ? 'selected' : '' ?>>-- Pilih --</option>
                                    <option value="Yatim" <?= $siswa->status_yatim == 'Yatim' ? 'selected' : '' ?>>Yatim</option>
                                    <option value="Piatu" <?= $siswa->status_yatim == 'Piatu' ? 'selected' : '' ?>>Piatu</option>
                                    <option value="Yatim Piatu" <?= $siswa->status_yatim == 'Yatim Piatu' ? 'selected' : '' ?>>Yatim Piatu</option>
                                    <option value="Lengkap" <?= $siswa->status_yatim == 'Lengkap' ? 'selected' : '' ?>>Lengkap</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jml. Saudara Kandung</label>
                                <input type="text" class="form-control" name="jml_saudara_kandung" value="<?= htmlspecialchars($siswa->jml_saudara_kandung) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jml. Saudara Tiri</label>
                                <input type="text" class="form-control" name="jml_saudara_tiri" value="<?= htmlspecialchars($siswa->jml_saudara_tiri) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jml. Saudara Angkat</label>
                                <input type="text" class="form-control" name="jml_saudara_angkat" value="<?= htmlspecialchars($siswa->jml_saudara_angkat) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bahasa Sehari-hari</label>
                                <input type="text" class="form-control" name="bahasa_sehari_hari" value="<?= htmlspecialchars($siswa->bahasa_sehari_hari) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Sekolah Asal</label>
                                <input type="text" class="form-control" name="sekolah_asal" value="<?= htmlspecialchars($siswa->sekolah_asal) ?>">
                            </div>
                            
                            <div class="col-12"><hr class="my-2"></div>
                            
                            <!-- Tempat Tinggal -->
                            <div class="col-md-4">
                                <label class="form-label">Jenis Tinggal</label>
                                <input type="text" class="form-control" name="jenis_tinggal" value="<?= htmlspecialchars($siswa->jenis_tinggal) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jarak ke Sekolah (km)</label>
                                <input type="text" class="form-control" name="jarak_ke_sekolah" value="<?= htmlspecialchars($siswa->jarak_ke_sekolah) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Alat Transportasi</label>
                                <input type="text" class="form-control" name="alat_transportasi" value="<?= htmlspecialchars($siswa->alat_transportasi) ?>">
                            </div>
                            
                            <div class="col-12"><hr class="my-2"></div>
                            
                            <!-- Fisik & Kesehatan -->
                            <div class="col-md-4">
                                <label class="form-label">Berat Badan (kg)</label>
                                <input type="text" class="form-control" name="berat_badan" value="<?= htmlspecialchars($siswa->berat_badan) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tinggi Badan (cm)</label>
                                <input type="text" class="form-control" name="tinggi_badan" value="<?= htmlspecialchars($siswa->tinggi_badan) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Golongan Darah</label>
                                <input type="text" class="form-control" name="golongan_darah" value="<?= htmlspecialchars($siswa->golongan_darah) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Riwayat Penyakit</label>
                                <textarea class="form-control" name="riwayat_penyakit" rows="2"><?= htmlspecialchars($siswa->riwayat_penyakit) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kelainan Jasmani</label>
                                <textarea class="form-control" name="kelainan_jasmani" rows="2"><?= htmlspecialchars($siswa->kelainan_jasmani) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Orang Tua & Wali -->
                <div class="edit-card">
                    <div class="edit-card-header">
                        <h5 class="edit-card-title"><i class="bi bi-people-fill me-2 text-success"></i>Data Orang Tua & Wali</h5>
                    </div>
                    <div class="edit-card-body">
                        <div class="row g-3">
                            <div class="col-12"><h6 class="fw-bold text-primary mb-1 border-bottom pb-2">Data Ayah</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" class="form-control" name="nama_ayah" value="<?= htmlspecialchars($siswa->nama_ayah) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK Ayah</label>
                                <input type="text" class="form-control" name="nik_ayah" value="<?= htmlspecialchars($siswa->nik_ayah) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tahun Lahir</label>
                                <input type="text" class="form-control" name="tahun_lahir_ayah" value="<?= htmlspecialchars($siswa->tahun_lahir_ayah) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Pendidikan</label>
                                <input type="text" class="form-control" name="pendidikan_ayah" value="<?= htmlspecialchars($siswa->pendidikan_ayah) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control" name="pekerjaan_ayah" value="<?= htmlspecialchars($siswa->pekerjaan_ayah) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Penghasilan</label>
                                <input type="text" class="form-control" name="penghasilan_ayah" value="<?= htmlspecialchars($siswa->penghasilan_ayah) ?>">
                            </div>
                            
                            <div class="col-12 mt-4"><h6 class="fw-bold text-primary mb-1 border-bottom pb-2">Data Ibu</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" class="form-control" name="nama_ibu" value="<?= htmlspecialchars($siswa->nama_ibu) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIK Ibu</label>
                                <input type="text" class="form-control" name="nik_ibu" value="<?= htmlspecialchars($siswa->nik_ibu) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tahun Lahir</label>
                                <input type="text" class="form-control" name="tahun_lahir_ibu" value="<?= htmlspecialchars($siswa->tahun_lahir_ibu) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Pendidikan</label>
                                <input type="text" class="form-control" name="pendidikan_ibu" value="<?= htmlspecialchars($siswa->pendidikan_ibu) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control" name="pekerjaan_ibu" value="<?= htmlspecialchars($siswa->pekerjaan_ibu) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Penghasilan</label>
                                <input type="text" class="form-control" name="penghasilan_ibu" value="<?= htmlspecialchars($siswa->penghasilan_ibu) ?>">
                            </div>

                            <div class="col-12 mt-3">
                                <label class="form-label">Alamat Orang Tua (Jika berbeda dengan siswa)</label>
                                <textarea class="form-control" name="alamat_ortu" rows="2"><?= htmlspecialchars($siswa->alamat_ortu) ?></textarea>
                            </div>

                            <div class="col-12 mt-4"><h6 class="fw-bold text-secondary mb-1 border-bottom pb-2">Data Wali (Opsional)</h6></div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Wali</label>
                                <input type="text" class="form-control" name="nama_wali" value="<?= htmlspecialchars($siswa->nama_wali) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tahun Lahir Wali</label>
                                <input type="text" class="form-control" name="tahun_lahir_wali" value="<?= htmlspecialchars($siswa->tahun_lahir_wali) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pendidikan Wali</label>
                                <input type="text" class="form-control" name="pendidikan_wali" value="<?= htmlspecialchars($siswa->pendidikan_wali) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pekerjaan Wali</label>
                                <input type="text" class="form-control" name="pekerjaan_wali" value="<?= htmlspecialchars($siswa->pekerjaan_wali) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Penghasilan Wali</label>
                                <input type="text" class="form-control" name="penghasilan_wali" value="<?= htmlspecialchars($siswa->penghasilan_wali) ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat Wali</label>
                                <textarea class="form-control" name="alamat_wali" rows="2"><?= htmlspecialchars($siswa->alamat_wali) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-end mb-5">
                    <a href="<?= site_url('siswa') ?>" class="btn btn-light btn-action me-2">Batal</a>
                    <button type="submit" class="btn btn-primary btn-action" id="btnSubmitEdit">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan Data
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // --- MAP INITIALIZATION ---
    let mapEdit;
    let markerEdit;
    const defaultCenter = [-7.3274, 108.2207]; // Tasikmalaya
    const defaultZoom = 13;

    function initMap(mapId, latInputId, lngInputId) {
        let map = L.map(mapId).setView(defaultCenter, defaultZoom);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = null;
        const latInput = document.getElementById(latInputId);
        const lngInput = document.getElementById(lngInputId);

        // Initial marker if value exists
        if (latInput.value && lngInput.value) {
            const latlng = [parseFloat(latInput.value), parseFloat(lngInput.value)];
            map.setView(latlng, 16);
            marker = L.marker(latlng).addTo(map);
        }

        map.on('click', function(e) {
            if (marker) {
                map.removeLayer(marker);
            }
            marker = L.marker(e.latlng).addTo(map);
            latInput.value = e.latlng.lat;
            lngInput.value = e.latlng.lng;
        });

        return { map, marker };
    }

    // Initialize Map
    setTimeout(() => {
        const res = initMap('mapEdit', 'edit_latitude', 'edit_longitude');
        mapEdit = res.map;
        markerEdit = res.marker;
    }, 500);


    const formEdit = document.getElementById('formEditSiswa');
    if (formEdit) {
        formEdit.addEventListener('submit', function (e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('btnSubmitEdit');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Menyimpan...';

            const formData = new FormData(this);

            fetch('<?= site_url('siswa/update_siswa') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data siswa berhasil diupdate.',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = '<?= site_url('siswa') ?>';
                    });
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-save me-2"></i>Simpan Perubahan Data';
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: data.message, // Gunakan html agar tag error dari CI terbaca
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-save me-2"></i>Simpan Perubahan Data';
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan sistem',
                    confirmButtonText: 'OK'
                });
            });
        });
    }
});
</script>