<div class="p-3">
    <div class="row g-4 align-items-center mb-4">
        <div class="col-md-4 text-center">
            <?php
            $foto = !empty($siswa['foto'])
                ? 'https://siaga.sman4-tsm.sch.id/assets/foto_siswa/' . rawurlencode($siswa['foto'])
                : 'https://ui-avatars.com/api/?name=' . urlencode($siswa['nama']) . '&background=002366&color=fff&size=200';
            ?>
            <img src="<?= $foto ?>" class="img-fluid rounded-4 shadow-sm border border-3 border-white" style="max-width: 180px; object-fit: cover;" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?= urlencode($siswa['nama']) ?>&background=002366&color=fff&size=200';">
        </div>
        <div class="col-md-8">
            <h4 class="fw-bold outfit text-dark mb-1"><?= htmlspecialchars($siswa['nama']) ?></h4>
            <p class="text-muted mb-3">NIS: <?= $siswa['nim'] ?> | Alumni Angkatan <?= substr($siswa['nim'], 0, 2) ?></p>
            
            <div class="d-flex gap-2 mb-4">
                <?php 
                    $status = $siswa['status_alumni'] ?? 'mencari_kerja';
                    $badge_class = 'bg-secondary';
                    $status_text = 'Mencari Kerja';
                    $icon = 'briefcase';
                    if($status == 'kuliah') { $badge_class = 'bg-primary'; $status_text = 'Kuliah'; $icon = 'mortarboard'; }
                    elseif($status == 'kerja') { $badge_class = 'bg-success'; $status_text = 'Bekerja'; $icon = 'building'; }
                    elseif($status == 'wirausaha') { $badge_class = 'bg-warning text-dark'; $status_text = 'Berwirausaha'; $icon = 'shop'; }
                ?>
                <span class="badge <?= $badge_class ?> bg-opacity-10 <?= strpos($badge_class, 'text-dark') !== false ? '' : 'text-'.substr($badge_class, 3) ?> px-3 py-2 rounded-pill fw-bold">
                    <i class="bi bi-<?= $icon ?> me-1"></i> <?= $status_text ?>
                </span>
            </div>
            
            <div class="p-3 bg-light rounded-4">
                <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.65rem;">Instansi / Keterangan</small>
                <div class="fw-bold text-dark">
                    <?= !empty($siswa['detail_alumni']) ? nl2br(htmlspecialchars($siswa['detail_alumni'])) : '<span class="text-muted fw-normal italic">Belum mengisi detail karir</span>' ?>
                </div>
            </div>
        </div>
    </div>

    <hr class="opacity-10 my-4">

    <div class="row g-3">
        <div class="col-6">
            <small class="text-muted d-block">Jenis Kelamin</small>
            <div class="fw-bold text-dark"><?= $siswa['jenis_kelamin'] == 'l' ? 'Laki-laki' : 'Perempuan' ?></div>
        </div>
        <div class="col-6">
            <small class="text-muted d-block">Rombel Terakhir</small>
            <div class="fw-bold text-dark"><?= $siswa['rombel_nama'] ?></div>
        </div>
        <div class="col-6">
            <small class="text-muted d-block">Tempat, Tgl Lahir</small>
            <div class="fw-bold text-dark"><?= $siswa['tempat_lahir'] ?>, <?= date('d/m/Y', strtotime($siswa['tgl_lahir'])) ?></div>
        </div>
        <div class="col-6">
            <small class="text-muted d-block">Terakhir Diperbarui</small>
            <div class="fw-bold text-dark"><?= !empty($siswa['updated_at']) ? date('d/m/Y H:i', strtotime($siswa['updated_at'])) : '-' ?></div>
        </div>
    </div>
</div>
