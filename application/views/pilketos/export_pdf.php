<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Berita Acara Pilketos</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            line-height: 1.5;
            font-size: 12pt;
            margin: 0;
            padding: 20px;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 2px;
        }
        .kop-surat-2 {
            border-bottom: 1px solid #000;
            margin-bottom: 20px;
        }
        .kop-title {
            font-size: 16pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-subtitle {
            font-size: 14pt;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }
        .kop-address {
            font-size: 10pt;
            margin: 0;
        }
        .doc-title-container {
            text-align: center;
            margin: 25px 0;
        }
        .doc-title {
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
        }
        .doc-number {
            font-size: 11pt;
            margin-top: 5px;
        }
        .content {
            text-align: justify;
        }
        .list-data {
            margin-left: 20px;
        }
        .list-data table {
            border: none;
            width: 100%;
        }
        .list-data table td {
            padding: 3px 5px;
            vertical-align: top;
        }
        .table-hasil {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table-hasil th, .table-hasil td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        .table-hasil th {
            text-align: center;
            font-weight: bold;
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
        .ttd-container {
            width: 100%;
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .ttd-box {
            width: 33%;
            float: left;
            text-align: center;
        }
        .signature-line {
            display: inline-block;
            width: 80%;
            border-bottom: 1px solid #000;
            margin-top: 70px;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <?php
        // Helper Tanggal Bahasa Indonesia
        $hari_array = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
        $bulan_array = array(
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        );
        $hari = $hari_array[date('w')];
        $tgl = date('d');
        $bln = $bulan_array[(int)date('m')];
        $thn = date('Y');

        $total_suara = array_sum(array_column($results, 'jumlah_suara'));
        // Mencari pemenang (Asumsi array $results sudah terurut dari suara terbanyak)
        $pemenang = !empty($results) ? $results[0] : null;
        
        // Cek nama sekolah (Jika ada library sekolah)
        $nama_sekolah = "SEKOLAH";
        $CI =& get_instance();
        if($CI->db->table_exists('tbl_sekolah')) {
            $sekolah_data = $CI->db->select('sekolah')->get('tbl_sekolah')->row();
            if($sekolah_data) {
                $nama_sekolah = strtoupper($sekolah_data->sekolah);
            }
        }
    ?>

    <div class="kop-surat">
        <h1 class="kop-title">PANITIA PEMILIHAN KETUA OSIS</h1>
        <h2 class="kop-subtitle"><?= $nama_sekolah ?></h2>
        <p class="kop-address">Tahun Ajaran <?= date('Y') ?> / <?= date('Y')+1 ?></p>
    </div>
    <div class="kop-surat-2"></div>

    <div class="doc-title-container">
        <h3 class="doc-title">BERITA ACARA PELAKSANAAN</h3>
        <p class="doc-number">Nomor : ...... / PAN-OSIS / <?= date('m') ?> / <?= date('Y') ?></p>
    </div>

    <div class="content">
        <p>Pada hari ini <b><?= $hari ?></b>, tanggal <b><?= $tgl ?></b> bulan <b><?= $bln ?></b> tahun <b><?= $thn ?></b>, bertempat di lingkungan <?= ucwords(strtolower($nama_sekolah)) ?>, telah dilaksanakan kegiatan Pemilihan Ketua Organisasi Siswa Intra Sekolah (OSIS) periode <?= date('Y') ?>/<?= date('Y')+1 ?> berbasis digital.</p>
        
        <p>Adapun rincian statistik partisipasi pemilih adalah sebagai berikut:</p>
        
        <div class="list-data">
            <table>
                <tr>
                    <td width="30%">1. Total Pemilih Terdaftar</td>
                    <td width="2%">:</td>
                    <td width="68%"><b><?= number_format(isset($total_eligible) ? $total_eligible : $total_voters) ?></b> Siswa & Guru</td>
                </tr>
                <tr>
                    <td>2. Total Suara Masuk</td>
                    <td>:</td>
                    <td><b><?= number_format($total_suara) ?></b> Suara</td>
                </tr>
                <tr>
                    <td>3. Tingkat Partisipasi</td>
                    <td>:</td>
                    <td><b><?= number_format($voting_percentage, 1) ?> %</b></td>
                </tr>
            </table>
        </div>

        <p>Berikut adalah rincian perolehan suara masing-masing calon ketua OSIS:</p>

        <table class="table-hasil">
            <thead>
                <tr>
                    <th width="10%">No. Urut</th>
                    <th width="50%">Nama Calon</th>
                    <th width="20%">Perolehan Suara</th>
                    <th width="20%">Persentase</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($results)): ?>
                    <?php foreach ($results as $candidate): 
                        $persentase = $total_suara > 0 ? ($candidate->jumlah_suara / $total_suara) * 100 : 0;
                    ?>
                    <tr>
                        <td class="text-center"><?= $candidate->no_urut ?></td>
                        <td><?= htmlspecialchars($candidate->nama) ?></td>
                        <td class="text-center"><b><?= number_format($candidate->jumlah_suara) ?></b> Suara</td>
                        <td class="text-center"><?= number_format($persentase, 1) ?> %</td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data hasil pemilihan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" style="text-align: right;">TOTAL SUARA SAH:</th>
                    <th class="text-center"><?= number_format($total_suara) ?> Suara</th>
                    <th class="text-center">100 %</th>
                </tr>
            </tfoot>
        </table>

        <?php if($pemenang && $total_suara > 0): ?>
        <p>Berdasarkan hasil pemungutan suara di atas, maka Calon Ketua OSIS nomor urut <b><?= $pemenang->no_urut ?></b> atas nama <b><?= strtoupper($pemenang->nama) ?></b> memperoleh suara terbanyak.</p>
        <?php endif; ?>

        <p>Demikian Berita Acara ini dibuat dengan sebenar-benarnya dalam keadaan sadar tanpa paksaan dari pihak manapun, untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="ttd-container">
        <div class="ttd-box">
            <p>Saksi / Waka Kesiswaan</p>
            <span class="signature-line"></span>
            <p style="margin-top: 5px;">( NIP. ......................... )</p>
        </div>
        <div class="ttd-box">
            <p>Pembina OSIS</p>
            <span class="signature-line"></span>
            <p style="margin-top: 5px;">( NIP. ......................... )</p>
        </div>
        <div class="ttd-box">
            <p>Ketua Panitia / Admin</p>
            <span class="signature-line"></span>
            <p style="margin-top: 5px;">( NIP / NIS. ......................... )</p>
        </div>
        <div class="clear"></div>
        
        <div class="ttd-box" style="width: 100%; margin-top: 30px;">
            <p>Mengetahui,<br>Kepala <?= ucwords(strtolower($nama_sekolah)) ?></p>
            <span class="signature-line" style="width: 30%;"></span>
            <p style="margin-top: 5px;">( NIP. ......................... )</p>
        </div>
    </div>

</body>
</html>
