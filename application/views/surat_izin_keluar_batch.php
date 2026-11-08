<?php 
    if ($keterangan_absen == 'i') {
        $keterangan_absen = 'Izin';
    } elseif ($keterangan_absen == 's') {
        $keterangan_absen = 'Sakit';
    } elseif ($keterangan_absen == 'a') {
        $keterangan_absen = 'Alfa';
    } elseif ($keterangan_absen == 'd') {
        $keterangan_absen = 'Dispensasi';
    }
?>
    <div style="width:88mm;margin:20px auto;padding:16px;border:1px solid #ccc;background:#fff;font-family:'Courier New', Courier, monospace;">
        <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo" style="display:block;margin:auto;width:60px;height:auto;margin-bottom:10px;">
        
        <h2 style="text-align:center;font-size:1em;">SMA NEGERI 4 TASIKMALAYA</h2>
        <p style="font-size:0.85em; text-align:center;">Jl. Letkol RE Djaelani</p>
        <hr style="margin:8px 0;">
        <h2 style="text-align:center;font-size:1em;">Surat Izin Keluar / Masuk</h2>
        <hr style="margin:8px 0;">
        <p style="font-size:0.85em;">Kepada Yth.<br>Bapak/Ibu Guru /Wali kelas<br>Di Tempat</p>
        <p style="font-size:0.85em;">Dengan hormat,</p>
        <p style="font-size:0.85em;">Yang bertanda tangan di bawah ini, Memberikan Izin Kepada:</p>
        <table style="margin-left:10px;font-size:0.85em;width:100%;">
            <?php foreach ($siswa_list as $index => $siswa): ?>
                <tr>
                    <td style="padding:2px 0;">
                        <strong><?= ($index + 1) ?>.</strong> <?= htmlspecialchars($siswa['nama']) ?> 
                        (NIS: <?= htmlspecialchars($siswa['nim']) ?>) - 
                        Kelas: <?= htmlspecialchars($siswa['rombel_nama']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p style="font-size:0.85em;">Tidak Dapat Hadir di Pembelajaran Bapak/Ibu Pada : </p>
        <table style="margin-left:10px;font-size:0.85em;">
            <tr><td>Tanggal</td><td>:</td><td><?= date('d M Y', strtotime($tanggal_absen)) ?></td></tr>
            <tr><td>Alasan</td><td>:</td><td><?= $keterangan_absen ?> - <?= htmlspecialchars($alasan) ?></td></tr>
        </table>
        <p style="font-size:0.85em;">Demikian, Surat ini dapat dipergunakan sebagaimana mestinya</p>
    <hr style="margin:8px 0;">
        <div style="text-align:right;font-size:0.85em;">
            <span>Tasikmalaya, <?= date('d M Y') ?></span><br>
            <span>Koordinator Piket,</span><br><br><br>
            <span style="font-weight:bold; text-decoration:underline;">________________________</span>
            <p style="font-size:0.85em;text-align:center;">* Surat ini hanya berlaku untuk hari ini</p>
        </div>
         <hr style="margin:8px 0;">

        <p style="font-size:0.85em; text-align:center; font-weight:bold;">Form Isian Orang Tua / Penerima</p>
        <div style="text-align:right;font-size:0.85em;">
            <table style="margin-left:10px;font-size:0.85em;width:100%;">
                <?php foreach ($siswa_list as $index => $siswa): ?>
                    <tr>
                        <td style="padding:2px 0;">
                            <strong><?= ($index + 1) ?>.</strong> <?= htmlspecialchars($siswa['nama']) ?> 
                            <!-- (NIS: <?= htmlspecialchars($siswa['nim']) ?>) -  -->
                             <!--<?= htmlspecialchars($siswa['rombel_nama']) ?> -->
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <table style="margin-left:10px;font-size:0.85em;">
                <tr><td>Tanggal</td><td>:</td><td><?= date('d M Y', strtotime($tanggal_absen)) ?></td></tr>
                <tr><td>Alasan</td><td>:</td><td><?= $keterangan_absen ?> - <?= htmlspecialchars($alasan) ?></td></tr>
            </table>
        <p style="font-size:0.85em;">Orang Tua / Wali / Yang Bertanggung Jawab</p>
            <br><br>
            <span style="font-weight:bold; text-decoration:underline;">(..............................)</span>
        </div>
        </div>      
    </div>

    
<script>
    window.onload = function() {
        window.print();
        // window.history.back();
    };
</script>

