<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Buku Induk Masal</title>
    <style>
        @page {
            size: A4; /* Potrait */
            margin: 1.5cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            line-height: 1.3;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header-box {
            width: 70%;
            margin: 0 auto 20px auto;
        }
        .header-box table {
            width: 100%;
        }
        .header-box td {
            padding: 2px;
            font-weight: bold;
        }
        .header-box td:first-child {
            width: 35%;
        }
        .header-box td:nth-child(2) {
            width: 2%;
        }
        h3.section-title {
            font-size: 11pt;
            font-weight: bold;
            margin: 15px 0 5px 0;
            text-transform: uppercase;
        }
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .form-table td {
            padding: 2px 4px;
            vertical-align: top;
        }
        .form-table td.num {
            width: 3%;
            text-align: right;
            padding-right: 8px;
        }
        .form-table td.label {
            width: 35%;
        }
        .form-table td.sep {
            width: 2%;
            text-align: center;
        }
        .form-table td.val {
            width: 60%;
        }
        
        .bordered-table {
            width: 100%;
            border-collapse: collapse;
            margin: 5px 0 10px 0;
            font-size: 10pt;
        }
        .bordered-table th, .bordered-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
        }
        .bordered-table th {
            font-weight: bold;
        }
        
        .text-left { text-align: left !important; }
        .text-center { text-align: center !important; }
        
        .no-print {
            display: block;
            text-align: center;
            margin: 20px 0;
        }
        .btn-print {
            background: #4f46e5;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }
        .page-break {
            page-break-before: always;
        }
        @media print {
            .no-print { display: none !important; }
            body { font-size: 10.5pt; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak Buku Induk</button>
    </div>

        <?php foreach ($siswa_list as $index => $siswa): ?>
<div class="container">
        <!-- Header -->
        <div class="header-box">
            <table>
                <tr>
                    <td>Nama Peserta Didik</td>
                    <td>:</td>
                    <td><?= isset($siswa->nama) ? htmlspecialchars($siswa->nama) : '..........................................................' ?></td>
                </tr>
                <tr>
                    <td>Nomor Induk</td>
                    <td>:</td>
                    <td><?= isset($siswa->nim) ? htmlspecialchars($siswa->nim) : '..............' ?> / <?= isset($siswa->nisn) ? htmlspecialchars($siswa->nisn) : '..............' ?></td>
                </tr>
                <tr>
                    <td>Nama Sekolah</td>
                    <td>:</td>
                    <td><?= isset($sekolah->sekolah) ? htmlspecialchars($sekolah->sekolah) : '..........................................................' ?></td>
                </tr>
                <tr>
                    <td>Alamat Sekolah</td>
                    <td>:</td>
                    <td style="font-weight: normal;"><?= isset($sekolah->alamat) ? htmlspecialchars($sekolah->alamat) : '..........................................................' ?></td>
                </tr>
            </table>
        </div>

        <!-- A. KETERANGAN PRIBADI -->
        <h3 class="section-title">A. KETERANGAN PRIBADI</h3>
        <table class="form-table">
            <tr><td class="num">1.</td><td class="label">Nama Lengkap peserta didik</td><td class="sep">:</td><td class="val"><?= isset($siswa->nama) ? htmlspecialchars($siswa->nama) : '..........................................................' ?></td></tr>
            <tr><td class="num">2.</td><td class="label">Jenis kelamin</td><td class="sep">:</td><td class="val"><?= isset($siswa->jenis_kelamin) && strtolower($siswa->jenis_kelamin) == 'l' ? 'Laki-laki' : (isset($siswa->jenis_kelamin) && strtolower($siswa->jenis_kelamin) == 'p' ? 'Perempuan' : '..........................................................') ?></td></tr>
            <tr><td class="num">3.</td><td class="label">Tempat Tanggal Lahir</td><td class="sep">:</td><td class="val"><?= isset($siswa->tempat_lahir) ? htmlspecialchars($siswa->tempat_lahir) : '................' ?>, <?= isset($siswa->tgl_lahir) ? date('d F Y', strtotime($siswa->tgl_lahir)) : '................' ?></td></tr>
            <tr><td class="num">4.</td><td class="label">Agama</td><td class="sep">:</td><td class="val"><?= isset($siswa->agama) ? htmlspecialchars($siswa->agama) : '..........................................................' ?></td></tr>
            <tr><td class="num">5.</td><td class="label">Kewarganegaraan</td><td class="sep">:</td><td class="val">Indonesia</td></tr>
            <tr><td class="num">6.</td><td class="label">Anak ke berapa</td><td class="sep">:</td><td class="val"><?= isset($siswa->anak_ke) ? htmlspecialchars($siswa->anak_ke) : '......' ?> Dari <?= isset($siswa->dari_saudara) ? htmlspecialchars($siswa->dari_saudara) : '......' ?> Saudara</td></tr>
            <tr><td class="num">7.</td><td class="label">Jumlah saudara kandung</td><td class="sep">:</td><td class="val"><?= isset($siswa->jml_saudara_kandung) ? htmlspecialchars($siswa->jml_saudara_kandung) : '......' ?></td></tr>
            <tr><td class="num">8.</td><td class="label">Jumlah saudara tiri</td><td class="sep">:</td><td class="val"><?= isset($siswa->jml_saudara_tiri) ? htmlspecialchars($siswa->jml_saudara_tiri) : '-' ?></td></tr>
            <tr><td class="num">9.</td><td class="label">Jumlah saudara angkat</td><td class="sep">:</td><td class="val"><?= isset($siswa->jml_saudara_angkat) ? htmlspecialchars($siswa->jml_saudara_angkat) : '-' ?></td></tr>
            <tr><td class="num">10.</td><td class="label">Anak yatim/piatu/yatim piatu</td><td class="sep">:</td><td class="val"><?= isset($siswa->status_yatim) ? htmlspecialchars($siswa->status_yatim) : '-' ?></td></tr>
            <tr><td class="num">11.</td><td class="label">Bahasa sehari-hari di rumah</td><td class="sep">:</td><td class="val">Bhs. Indonesia - Bhs. Sunda</td></tr>
        </table>

        <!-- B. KETERANGAN TEMPAT TINGGAL -->
        <h3 class="section-title">B. KETERANGAN TEMPAT TINGGAL</h3>
        <table class="form-table">
            <tr><td class="num">12.</td><td class="label">Alamat</td><td class="sep">:</td><td class="val"><?= isset($siswa->alamat_lengkap) ? htmlspecialchars($siswa->alamat_lengkap) : '..........................................................' ?></td></tr>
            <tr><td class="num">13.</td><td class="label">Nomor telepon</td><td class="sep">:</td><td class="val"><?= isset($siswa->no_hp_ortu) ? htmlspecialchars($siswa->no_hp_ortu) : '..........................................................' ?></td></tr>
            <tr><td class="num">14.</td><td class="label">Tempat tinggal tersebut adalah</td><td class="sep">:</td><td class="val"><?= isset($siswa->jenis_tinggal) ? htmlspecialchars($siswa->jenis_tinggal) : '..........................................................' ?></td></tr>
            <tr><td class="num">15.</td><td class="label">Jarak dari tempat tinggal ke sekolah</td><td class="sep">:</td><td class="val"><?= isset($siswa->jarak_ke_sekolah) ? htmlspecialchars($siswa->jarak_ke_sekolah) : '......' ?> km</td></tr>
            <tr><td class="num">16.</td><td class="label">Ke sekolah dengan kendaraan/jalan kaki</td><td class="sep">:</td><td class="val"><?= isset($siswa->alat_transportasi) ? htmlspecialchars($siswa->alat_transportasi) : '..........................................................' ?></td></tr>
        </table>

        <!-- C. KETERANGAN KESEHATAN -->
        <h3 class="section-title">C. KETERANGAN KESEHATAN</h3>
        <table class="form-table">
            <tr><td class="num">17.</td><td class="label">Berat badan</td><td class="sep">:</td><td class="val"><?= isset($siswa->berat_badan) ? htmlspecialchars($siswa->berat_badan) : '......' ?> kg</td></tr>
            <tr><td class="num">18.</td><td class="label">Tinggi</td><td class="sep">:</td><td class="val"><?= isset($siswa->tinggi_badan) ? htmlspecialchars($siswa->tinggi_badan) : '......' ?> cm</td></tr>
            <tr><td class="num">19.</td><td class="label">Golongan darah</td><td class="sep">:</td><td class="val"><?= isset($siswa->golongan_darah) ? htmlspecialchars($siswa->golongan_darah) : '......' ?></td></tr>
            <tr><td class="num" colspan="4">20. Penyakit yang pernah diderita (contoh: TBC, cacar, dll)</td></tr>
        </table>
        <table class="bordered-table" style="width: 90%; margin-left: 5%;">
            <tr>
                <th width="10%">No. Urut</th>
                <th width="35%">Jenis Penyakit</th>
                <th width="15%">Kelas</th>
                <th width="15%">Tahun</th>
                <th width="15%">Lama Sakit</th>
                <th width="10%">Keterangan</th>
            </tr>
            <tr><td>1.</td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td>2.</td><td></td><td></td><td></td><td></td><td></td></tr>
        </table>
        <table class="form-table">
            <tr><td class="num">21.</td><td class="label" style="width: 35%;">Kelainan jasmani/lainnya</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
        </table>

        <!-- D. KETERANGAN PENDIDIKAN SEBELUMNYA -->
        <h3 class="section-title">D. KETERANGAN PENDIDIKAN SEBELUMNYA</h3>
        <table class="form-table">
            <tr><td class="num">22.</td><td class="label" colspan="3">Asal sekolah</td></tr>
            <tr><td></td><td class="label">a. SMP</td><td class="sep">:</td><td class="val"><?= isset($siswa->sekolah_asal) ? htmlspecialchars($siswa->sekolah_asal) : '..........................................................' ?></td></tr>
            <tr><td></td><td class="label" style="padding-left: 15px;">Tanggal dan No. STL</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            <tr><td></td><td class="label" style="padding-left: 15px;">Diterima di Sekolah ini</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            <tr><td></td><td class="label" style="padding-left: 15px;">Lamanya belajar</td><td class="sep">:</td><td class="val">3 Tahun</td></tr>
            <tr><td></td><td class="label">b. SMP lainnya</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            
            <tr><td class="num">23.</td><td class="label">a. Pindahan dari sekolah</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            <tr><td></td><td class="label" style="padding-left: 15px;">Diterima di sekolah ini</td><td class="sep">:</td><td class="val">............................. di Kelas: .................</td></tr>
            <tr><td></td><td class="label">b. Alasan Pindah</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
        </table>

        <!-- E. KETERANGAN TENTANG ORANG TUA KANDUNG -->
        <h3 class="section-title">E. KETERANGAN TENTANG ORANG TUA KANDUNG</h3>
        <table class="bordered-table">
            <tr>
                <th colspan="2" width="30%">Orang tua kandung</th>
                <th width="35%">Ayah</th>
                <th width="35%">Ibu</th>
            </tr>
            <tr>
                <td width="5%">24.</td>
                <td class="text-left">Nama</td>
                <td class="text-left"><?= isset($siswa->nama_ayah) ? htmlspecialchars($siswa->nama_ayah) : '..........................................' ?></td>
                <td class="text-left"><?= isset($siswa->nama_ibu) ? htmlspecialchars($siswa->nama_ibu) : '..........................................' ?></td>
            </tr>
            <tr>
                <td>25.</td>
                <td class="text-left">NIK</td>
                <td class="text-left"><?= isset($siswa->nik_ayah) ? htmlspecialchars($siswa->nik_ayah) : '..........................................' ?></td>
                <td class="text-left"><?= isset($siswa->nik_ibu) ? htmlspecialchars($siswa->nik_ibu) : '..........................................' ?></td>
            </tr>
            <tr>
                <td>26.</td>
                <td class="text-left">Tahun lahir</td>
                <td class="text-left"><?= isset($siswa->tahun_lahir_ayah) ? htmlspecialchars($siswa->tahun_lahir_ayah) : '..........................................' ?></td>
                <td class="text-left"><?= isset($siswa->tahun_lahir_ibu) ? htmlspecialchars($siswa->tahun_lahir_ibu) : '..........................................' ?></td>
            </tr>
            <tr>
                <td>27.</td>
                <td class="text-left">Kewarganegaraan</td>
                <td class="text-left">Indonesia</td>
                <td class="text-left">Indonesia</td>
            </tr>
            <tr>
                <td>28.</td>
                <td class="text-left">Ijazah tertinggi</td>
                <td class="text-left"><?= isset($siswa->pendidikan_ayah) ? htmlspecialchars($siswa->pendidikan_ayah) : '..........................................' ?></td>
                <td class="text-left"><?= isset($siswa->pendidikan_ibu) ? htmlspecialchars($siswa->pendidikan_ibu) : '..........................................' ?></td>
            </tr>
            <tr>
                <td>29.</td>
                <td class="text-left">Pekerjaan</td>
                <td class="text-left"><?= isset($siswa->pekerjaan_ayah) ? htmlspecialchars($siswa->pekerjaan_ayah) : '..........................................' ?></td>
                <td class="text-left"><?= isset($siswa->pekerjaan_ibu) ? htmlspecialchars($siswa->pekerjaan_ibu) : '..........................................' ?></td>
            </tr>
            <tr>
                <td>30.</td>
                <td class="text-left">Penghasilan/bulan/tahun</td>
                <td class="text-left"><?= isset($siswa->penghasilan_ayah) ? htmlspecialchars($siswa->penghasilan_ayah) : '..........................................' ?></td>
                <td class="text-left"><?= isset($siswa->penghasilan_ibu) ? htmlspecialchars($siswa->penghasilan_ibu) : '..........................................' ?></td>
            </tr>
            <tr>
                <td>31.</td>
                <td class="text-left">Alamat</td>
                <td class="text-left"><?= isset($siswa->alamat_ortu) ? htmlspecialchars($siswa->alamat_ortu) : (isset($siswa->alamat_lengkap) ? htmlspecialchars($siswa->alamat_lengkap) : '..........................................') ?></td>
                <td class="text-left"><?= isset($siswa->alamat_ortu) ? htmlspecialchars($siswa->alamat_ortu) : (isset($siswa->alamat_lengkap) ? htmlspecialchars($siswa->alamat_lengkap) : '..........................................') ?></td>
            </tr>
        </table>
        
        <div class="page-break"></div>

        <!-- F. KETERANGAN TENTANG WALI -->
        <h3 class="section-title">F. KETERANGAN TENTANG WALI :</h3>
        <table class="bordered-table">
            <tr>
                <th colspan="2" width="30%">Wali</th>
                <th width="35%">Laki-laki</th>
                <th width="35%">Perempuan</th>
            </tr>
            <tr>
                <td width="5%">32.</td>
                <td class="text-left">Nama</td>
                <td class="text-left"><?= isset($siswa->nama_wali) ? htmlspecialchars($siswa->nama_wali) : '..........................................' ?></td>
                <td class="text-left"></td>
            </tr>
            <tr>
                <td>33.</td>
                <td class="text-left">Tempat&Tanggal lahir</td>
                <td class="text-left"><?= isset($siswa->tahun_lahir_wali) ? htmlspecialchars($siswa->tahun_lahir_wali) : '..........................................' ?></td>
                <td class="text-left"></td>
            </tr>
            <tr>
                <td>34.</td>
                <td class="text-left">Kewarganegaraan</td>
                <td class="text-left">Indonesia</td>
                <td class="text-left">Indonesia</td>
            </tr>
            <tr>
                <td>35.</td>
                <td class="text-left">Pendidikan tertinggi</td>
                <td class="text-left"><?= isset($siswa->pendidikan_wali) ? htmlspecialchars($siswa->pendidikan_wali) : '..........................................' ?></td>
                <td class="text-left"></td>
            </tr>
            <tr>
                <td>36.</td>
                <td class="text-left">Pekerjaan</td>
                <td class="text-left"><?= isset($siswa->pekerjaan_wali) ? htmlspecialchars($siswa->pekerjaan_wali) : '..........................................' ?></td>
                <td class="text-left"></td>
            </tr>
            <tr>
                <td>37.</td>
                <td class="text-left">Penghasilan/bulan/tahun</td>
                <td class="text-left"><?= isset($siswa->penghasilan_wali) ? htmlspecialchars($siswa->penghasilan_wali) : '..........................................' ?></td>
                <td class="text-left"></td>
            </tr>
            <tr>
                <td>38.</td>
                <td class="text-left">Alamat</td>
                <td class="text-left"><?= isset($siswa->alamat_wali) ? htmlspecialchars($siswa->alamat_wali) : '..........................................' ?></td>
                <td class="text-left"></td>
            </tr>
            <tr>
                <td>39.</td>
                <td class="text-left">Hubungan keluarga dengan peserta didik</td>
                <td class="text-left" colspan="2">....................................................................................................</td>
            </tr>
        </table>

        <!-- G. KETERANGAN INTELEGENSI DAN KEGEMARAN -->
        <h3 class="section-title">G. KETERANGAN INTELEGENSI DAN KEGEMARAN</h3>
        <table class="form-table">
            <tr>
                <td class="num">40.</td>
                <td colspan="3">Intelegensi (IQ) : .............................................................. Berdasarkan tes pada tanggal .............................................. bulan .............................................. tahun ..............................................</td>
            </tr>
            <tr>
                <td class="num" style="padding-top: 10px;">41.</td>
                <td colspan="3" style="padding-top: 10px;">Kepribadian :</td>
            </tr>
        </table>
        <table class="bordered-table" style="width: 85%; margin-left: 5%;">
            <tr>
                <th width="10%">No.</th>
                <th width="45%">Aspek yang dinilai</th>
                <th width="15%">Baik</th>
                <th width="15%">Cukup</th>
                <th width="15%">Kurang</th>
            </tr>
            <tr><td>1.</td><td class="text-left">Disiplin/Ketertiban</td><td></td><td></td><td></td></tr>
            <tr><td>2.</td><td class="text-left">Prakarsa/Kreatifitas</td><td></td><td></td><td></td></tr>
            <tr><td>3.</td><td class="text-left">Tanggung Jawab</td><td></td><td></td><td></td></tr>
            <tr><td>4.</td><td class="text-left">Penyesuaian Diri</td><td></td><td></td><td></td></tr>
            <tr><td>5.</td><td class="text-left">Kemantapan Emosi</td><td></td><td></td><td></td></tr>
            <tr><td>6.</td><td class="text-left">Kerjasama</td><td></td><td></td><td></td></tr>
        </table>
        
        <table class="form-table">
            <tr>
                <td class="num">42.</td>
                <td colspan="3">Bakat khusus dan prestasi yang menonjol dalam bidang :</td>
            </tr>
            <tr><td></td><td class="label">a. Kesenian</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            <tr><td></td><td class="label">b. Olah Raga</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            <tr><td></td><td class="label">c. Kemasyarakatan/Organisasi</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            <tr><td></td><td class="label">d. Pramuka</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
            <tr><td></td><td class="label">e. Karya Tulis</td><td class="sep">:</td><td class="val">..........................................................</td></tr>
        </table>

        <!-- H. KETERANGAN KEHADIRAN -->
        <h3 class="section-title">H. KETERANGAN KEHADIRAN</h3>
        <table class="form-table">
            <tr><td class="num">43.</td><td colspan="3">Jumlah kehadiran tiap semester :</td></tr>
        </table>
        <table class="bordered-table" style="width: 95%; margin-left: 5%;">
            <tr>
                <th rowspan="2" width="25%">Semester / Kelas</th>
                <th colspan="2">Hadir</th>
                <th colspan="4">Tidak hadir karena</th>
                <th rowspan="2" width="25%">Jumlah hari belajar efektif</th>
            </tr>
            <tr>
                <th width="8%">Jumlah</th><th width="8%">%</th>
                <th width="8%">Sakit</th><th width="8%">Izin</th><th width="8%">Alpa</th><th width="8%">Jumlah</th>
            </tr>
            <tr><td class="text-left">Semester....... Kls...........</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td class="text-left">Semester....... Kls...........</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td class="text-left">Semester....... Kls...........</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td class="text-left">Semester....... Kls...........</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td class="text-left">Semester....... Kls...........</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td class="text-left">Semester....... Kls...........</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        </table>

        <!-- I. KETERANGAN SEKITAR PERKEMBANGAN PESERTA DIDIK -->
        <h3 class="section-title">I. KETERANGAN SEKITAR PERKEMBANGAN PESERTA DIDIK</h3>
        <table class="form-table">
            <tr><td class="num">44.</td><td class="label">Tahun masuk terdaftar</td><td class="sep">:</td><td class="val"><?= isset($siswa->tahun_masuk) ? htmlspecialchars($siswa->tahun_masuk) : '..........................' ?></td></tr>
            <tr><td class="num">45.</td><td colspan="3">Prestasi Peserta Didik :</td></tr>
        </table>
        <table class="bordered-table" style="width: 95%; margin-left: 5%;">
            <tr>
                <th width="10%">Tahun Ajaran</th>
                <th width="10%">Kelas</th>
                <th width="15%">Semester</th>
                <th width="15%">Program Umum/Pilihan</th>
                <th width="10%">Jumlah Mat. Pel</th>
                <th width="25%">Untuk Pilihan Program</th>
                <th width="15%">Naik/ Tinggal Kelas</th>
            </tr>
            <tr><td style="height: 25px;">20...../20.....</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td style="height: 25px;">20...../20.....</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr><td style="height: 25px;">20...../20.....</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        </table>
        <table class="form-table">
            <tr><td class="num">46.</td><td class="label" colspan="3">Tahun meninggalkan sekolah : .....................................................................................................................................</td></tr>
            <tr><td></td><td class="label" colspan="3" style="padding-left: 15px;">Dengan alasan : .....................................................................................................................................</td></tr>
            <tr><td class="num">47.</td><td class="label" colspan="3">Pindah sekolah ke : .....................................................................................................................................</td></tr>
            <tr><td class="num">48.</td><td class="label" colspan="3">Melanjutkan pendidikan ke : .....................................................................................................................................</td></tr>
        </table>

        <!-- J. PENERIMAAN BEASISWA -->
        <h3 class="section-title">J. PENERIMAAN BEASISWA</h3>
        <table class="form-table" style="margin-left: 3%;">
            <tr>
                <td style="width: 100%;">Tahun ................................................................................................................ dari .......................................................................</td>
            </tr>
            <tr>
                <td style="width: 100%;">Tahun ................................................................................................................ dari .......................................................................</td>
            </tr>
        </table>
        
    </div>
        <?php if ($index < count($siswa_list) - 1): ?>
            <div class="page-break"></div>
        <?php endif; ?>
    <?php endforeach; ?>
</body>
</html>
