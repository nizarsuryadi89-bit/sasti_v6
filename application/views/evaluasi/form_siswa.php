<div class="container mt-5 pt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-4">
                <div class="card-header bg-primary text-white p-4 rounded-top-4 d-flex align-items-center">
                    <img src="<?php echo base_url('assets/foto_guru/' . (!empty($guru->foto) ? $guru->foto : 'default.png')); ?>" 
                         class="rounded-circle object-fit-cover border border-2 border-white me-3 bg-white" 
                         width="60" height="60" alt="Foto Guru"
                         onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'%2394a3b8\'%3E%3Cpath d=\'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z\'/%3E%3C/svg%3E';">
                    <div>
                        <h4 class="mb-1 fw-bold text-white">Evaluasi Guru</h4>
                        <p class="mb-0 text-white-50">Menilai <?php echo htmlspecialchars($guru->guru_namalengkap); ?></p>
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <div class="alert alert-info rounded-3 mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Sifat Rahasia (Anonim)</strong><br>
                        Identitas Anda disamarkan. Nama atau NIM Anda tidak akan ditautkan ke ulasan ini. Mohon berikan penilaian secara objektif, jujur, dan bertanggung jawab.
                    </div>

                    <form action="<?php echo site_url('evaluasi/submit'); ?>" method="post">
                        <input type="hidden" name="guru_id" value="<?php echo $guru->guru_id; ?>">
                        
                        <div class="mb-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-1-circle text-primary me-2"></i>1. Kedisiplinan & Kehadiran</h5>
                            <p class="text-muted small">Seberapa sering guru hadir tepat waktu dan tidak meninggalkan kelas tanpa alasan yang jelas?</p>
                            <div class="d-flex justify-content-between text-center mt-2 px-2">
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_1_skor" value="1" required class="form-check-input mb-2">
                                    <div class="small fw-bold">1</div>
                                    <div class="small text-muted">Sangat Kurang</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_1_skor" value="2" required class="form-check-input mb-2">
                                    <div class="small fw-bold">2</div>
                                    <div class="small text-muted">Kurang</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_1_skor" value="3" required class="form-check-input mb-2">
                                    <div class="small fw-bold">3</div>
                                    <div class="small text-muted">Cukup</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_1_skor" value="4" required class="form-check-input mb-2">
                                    <div class="small fw-bold">4</div>
                                    <div class="small text-muted">Baik</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_1_skor" value="5" required class="form-check-input mb-2">
                                    <div class="small fw-bold">5</div>
                                    <div class="small text-muted">Sangat Baik</div>
                                </label>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25 my-4">

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-2-circle text-primary me-2"></i>2. Profesionalisme & Kualitas Mengajar</h5>
                            <p class="text-muted small">Apakah guru menjelaskan materi dengan baik, mudah dipahami, dan menguasai bahan ajar?</p>
                            <div class="d-flex justify-content-between text-center mt-2 px-2">
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_2_skor" value="1" required class="form-check-input mb-2">
                                    <div class="small fw-bold">1</div>
                                    <div class="small text-muted">Sangat Kurang</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_2_skor" value="2" required class="form-check-input mb-2">
                                    <div class="small fw-bold">2</div>
                                    <div class="small text-muted">Kurang</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_2_skor" value="3" required class="form-check-input mb-2">
                                    <div class="small fw-bold">3</div>
                                    <div class="small text-muted">Cukup</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_2_skor" value="4" required class="form-check-input mb-2">
                                    <div class="small fw-bold">4</div>
                                    <div class="small text-muted">Baik</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_2_skor" value="5" required class="form-check-input mb-2">
                                    <div class="small fw-bold">5</div>
                                    <div class="small text-muted">Sangat Baik</div>
                                </label>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25 my-4">

                        <div class="mb-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-3-circle text-primary me-2"></i>3. Keadilan & Etika Berkomunikasi</h5>
                            <p class="text-muted small">Apakah guru bersikap adil (tidak pilih kasih) dan berkomunikasi dengan baik/sopan kepada siswa?</p>
                            <div class="d-flex justify-content-between text-center mt-2 px-2">
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_3_skor" value="1" required class="form-check-input mb-2">
                                    <div class="small fw-bold">1</div>
                                    <div class="small text-muted">Sangat Kurang</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_3_skor" value="2" required class="form-check-input mb-2">
                                    <div class="small fw-bold">2</div>
                                    <div class="small text-muted">Kurang</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_3_skor" value="3" required class="form-check-input mb-2">
                                    <div class="small fw-bold">3</div>
                                    <div class="small text-muted">Cukup</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_3_skor" value="4" required class="form-check-input mb-2">
                                    <div class="small fw-bold">4</div>
                                    <div class="small text-muted">Baik</div>
                                </label>
                                <label class="w-100 p-2 border rounded-3 mx-1 cursor-pointer hover-bg-light">
                                    <input type="radio" name="aspek_3_skor" value="5" required class="form-check-input mb-2">
                                    <div class="small fw-bold">5</div>
                                    <div class="small text-muted">Sangat Baik</div>
                                </label>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25 my-4">

                        <div class="mb-4">
                            <label class="fw-bold mb-2"><i class="bi bi-chat-text text-primary me-2"></i>Ulasan Tertulis (Opsional)</label>
                            <p class="text-muted small">Berikan masukan konstruktif untuk guru. Kata-kata tidak senonoh atau ujaran kebencian tidak diperkenankan.</p>
                            <textarea name="komentar" class="form-control rounded-3" rows="4" placeholder="Tulis masukan atau pesan positif Anda di sini..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between mt-5">
                            <a href="<?php echo site_url('evaluasi/siswa'); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4" onclick="return confirm('Anda yakin ulasan sudah sesuai? Evaluasi bersifat final dan tidak bisa diubah.')">
                                Kirim Evaluasi <i class="bi bi-send ms-1"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .cursor-pointer { cursor: pointer; }
    .hover-bg-light:hover { background-color: #f8f9fa; }
    input[type="radio"]:checked + div { color: #0d6efd; }
    input[type="radio"]:checked ~ div.text-muted { color: #0d6efd !important; font-weight: 500; }
    label:has(input[type="radio"]:checked) { border-color: #0d6efd !important; background-color: rgba(13, 110, 253, 0.05); }
</style>
