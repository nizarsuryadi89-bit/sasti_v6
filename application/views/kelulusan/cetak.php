<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Lulus - <?= $siswa['nama'] ?></title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            padding: 40px;
            color: #000;
            line-height: 1.5;
        }

        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }

        .logo-instansi {
            width: 90px;
            height: auto;
            margin-right: 20px;
        }

        .text-kop {
            text-align: center;
            flex-grow: 1;
            margin-right: 110px;
        }

        .text-kop h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .text-kop h1 {
            margin: 2px 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .text-kop p {
            margin: 2px 0;
            font-size: 12px;
        }

        .judul-surat {
            text-align: center;
            margin-bottom: 30px;
        }

        .judul-surat h3 {
            text-decoration: underline;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .judul-surat p {
            margin: 0;
            font-weight: bold;
        }

        .isi-surat {
            margin-bottom: 30px;
            text-align: justify;
        }

        .tabel-data {
            margin: 20px auto;
            width: 80%;
        }

        .tabel-data td {
            padding: 5px;
            vertical-align: top;
        }

        .hasil-lulus {
            text-align: center;
            margin: 30px 0;
            padding: 15px;
            border: 2px solid #000;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .ttd-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 50px;
        }

        .ttd-box {
            text-align: center;
            width: 300px;
            position: relative;
        }

        .stempel {
            position: absolute;
            left: 20px;
            top: 20px;
            width: 120px;
            opacity: 0.7;
            pointer-events: none;
        }

        .signature {
            margin: 20px 0;
            height: 80px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }

        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #000;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <button onclick="window.print()" class="btn-print no-print">Cetak Sekarang</button>

    <div class="kop-surat">
        <img src="<?= base_url('assets/' . $config->logo) ?>" class="logo-instansi" alt="Logo">
        <div class="text-kop">
            <h2><?= $config->lembaga ?></h2>
            <h1><?= $config->sekolah ?></h1>
            <p><?= $config->alamat ?>. Telp: <?= $config->telepon ?></p>
            <p>Website: <?= $config->website ?> | Email: <?= $config->email ?></p>
        </div>
    </div>

    <div class="judul-surat">
        <h3>Surat Keterangan Lulus</h3>
        <p>Nomor: 358/TU.01.02/SMAN4TSM</p>
    </div>

    <div class="isi-surat">
        <p>Yang bertanda tangan di bawah ini, Kepala Sekolah <?= $config->sekolah ?> Kota <?= $config->kota ?>,
            menerangkan bahwa:</p>

        <table class="tabel-data">
            <tr>
                <td width="30%">Nama Lengkap</td>
                <td width="5%">:</td>
                <td fw-bold><strong><?= $siswa['nama'] ?></strong></td>
            </tr>
            <tr>
                <td>Nomor Induk Siswa</td>
                <td>:</td>
                <td><?= $siswa['nim'] ?></td>
            </tr>
            <tr>
                <td>Tempat, Tgl Lahir</td>
                <td>:</td>
                <td><?= $siswa['tempat_lahir'] ?></td>
            </tr>
            <tr>
                <td>Program/Rombel</td>
                <td>:</td>
                <td><?= $siswa['rombel_nama'] ?></td>
            </tr>
        </table>

        <p>Berdasarkan kriteria kelulusan yang telah ditetapkan oleh pihak sekolah, maka siswa tersebut di atas
            dinyatakan:</p>

        <div class="hasil-lulus">
            --- <?= $status->status ?> ---
        </div>

        <p>Demikian surat keterangan ini diberikan agar dapat dipergunakan sebagaimana mestinya.</p>

        <div style="margin-top: 20px; padding: 10px; border-left: 3px solid #000; font-size: 11px; font-style: italic;">
            <strong>Catatan Penting:</strong><br>
            SKL (Surat Keterangan Lulus) fisik dan Rapor akan dibagikan pada kegiatan Kelulusan tanggal <strong>07 Mei
                2026</strong>. Seluruh siswa diwajibkan hadir mengikuti kegiatan tersebut.
        </div>
    </div>

    <div class="ttd-container">
        <div class="ttd-box">
            <p><?= $config->kota ?>, <?= date('d F Y') ?></p>
            <p>Kepala Sekolah,</p>

            <div class="signature">
                <img src="<?= base_url('assets/' . $config->stempel) ?>" class="stempel" alt="Stempel">
                <img src="<?= base_url('assets/' . $config->tanda_tangan) ?>" style="height: 80px;" alt="TTD">
            </div>

            <p><strong><u><?= $config->kepsek ?></u></strong></p>
            <p>NIP. <?= $config->nip ?></p>
        </div>
    </div>

    <script>
        // Auto print when loaded
        // window.print();
    </script>
</body>

</html>