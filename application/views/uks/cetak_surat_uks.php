<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan UKS -
        <?= $kunjungan->nama ?>
    </title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #333;
            line-height: 1.5;
        }

        .surat-container {
            width: 148mm;
            height: 210mm;
            margin: auto;
            padding: 20px;
            border: 1px solid #eee;
            background: white;
        }

        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-surat h2 {
            margin: 0;
            font-size: 1.2rem;
            text-transform: uppercase;
        }

        .kop-surat p {
            margin: 2px 0;
            font-size: 0.85rem;
        }

        .judul-surat {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul-surat h3 {
            text-decoration: underline;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .judul-surat p {
            margin: 0;
            font-size: 0.9rem;
        }

        .isi-surat {
            font-size: 0.95rem;
            margin-bottom: 30px;
        }

        .data-siswa {
            margin: 15px 0 15px 30px;
        }

        .data-siswa td {
            padding: 3px 5px;
        }

        .footer-surat {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            font-size: 0.9rem;
        }

        .tanda-tangan {
            text-align: center;
            width: 200px;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }

            .surat-container {
                border: none;
                margin: 0;
                width: 100%;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="no-print" style="text-align:center; padding: 10px; background: #f8f9fa; border-bottom: 1px solid #ddd;">
        <button onclick="window.print()"
            style="padding: 8px 20px; cursor: pointer; background: #dc3545; color: white; border: none; border-radius: 5px; font-weight: bold;">
            Cetak Sekarang
        </button>
    </div>

    <div class="surat-container">
        <div class="kop-surat">
            <h2>Pemerintah Provinsi Jawa Barat</h2>
            <h2>Dinas Pendidikan Wilayah XII</h2>
            <h2>SMA Negeri 4 Tasikmalaya</h2>
            <p>Jl. Letkol RE. Djaelani No. 13, Kota Tasikmalaya, Jawa Barat</p>
            <p>Email: sman4tasikmalaya@gmail.com | Telp: (0265) 331445</p>
        </div>

        <div class="judul-surat">
            <h3>Surat Keterangan Sakit / <?= $kunjungan->tindakan == 'Rujuk' ? 'Rekomendasi Pulang' : 'Izin UKS' ?></h3>
            <p>Nomor:
                <?= date('Ymd') ?>/UKS/SMAN4/
                <?= $kunjungan->id_kunjungan ?>
            </p>
        </div>

        <div class="isi-surat">
            <p>Yang bertanda tangan di bawah ini, Petugas Unit Kesehatan Sekolah (UKS) SMA Negeri 4 Tasikmalaya,
                menerangkan bahwa siswa tersebut di bawah ini:</p>

            <table class="data-siswa">
                <tr>
                    <td width="100">Nama</td>
                    <td width="10">:</td>
                    <td style="font-weight: bold;">
                        <?= $kunjungan->nama ?>
                    </td>
                </tr>
                <tr>
                    <td>NIS/NIM</td>
                    <td>:</td>
                    <td>
                        <?= $kunjungan->nim ?>
                    </td>
                </tr>
                <tr>
                    <td>Kelas</td>
                    <td>:</td>
                    <td>
                        <?= $kunjungan->rombel_nama ?>
                    </td>
                </tr>
                <tr>
                    <td>Keluhan</td>
                    <td>:</td>
                    <td>
                        <?= $kunjungan->keluhan ?>
                    </td>
                </tr>
                <tr>
                    <td>Hasil Tindakan</td>
                    <td>:</td>
                    <td style="font-weight: bold; color: #d32f2f;">
                        <?= $kunjungan->tindakan ?>
                    </td>
                </tr>
            </table>

            <p style="text-indent: 30px;">
                Berdasarkan hasil pemeriksaan medis sederhana di Ruang UKS, siswa di atas dinyatakan benar-benar sedang
                dalam kondisi kurang sehat dan memerlukan penanganan lebih lanjut sesuai dengan hasil tindakan yang
                tercantum.
                <?php if ($kunjungan->tindakan == 'Rujuk'): ?>
                Oleh karena itu, kami merekomendasikan agar siswa yang bersangkutan <strong>diizinkan pulang</strong> untuk beristirahat di rumah atau mendapatkan perawatan medis lebih lanjut.
                <?php endif; ?>
            </p>

            <p>
                Mohon kiranya Bapak/Ibu Guru Mata Pelajaran / Wali Kelas memberikan permakluman atas ketidakhadiran
                siswa tersebut di dalam kelas pada hari ini, <strong>
                    <?= date('d F Y', strtotime($kunjungan->tgl_kunjungan)) ?>
                </strong>.
            </p>

            <p>Demikian surat keterangan ini kami sampaikan untuk dipergunakan sebagaimana mestinya.</p>
        </div>

        <div class="footer-surat">
            <div class="tanda-tangan">
                <!-- Spasi kosong kiri -->
            </div>
            <div class="tanda-tangan">
                <p>Tasikmalaya,
                    <?= date('d F Y') ?>
                </p>
                <p>Petugas UKS / Pemeriksa,</p>
                <br><br><br>
                <p><strong>( ____________________ )</strong></p>
                <p style="font-size: 0.8rem; color: #666;">Dicetak melalui Sistem SASTI v5</p>
            </div>
        </div>
    </div>

    <script>
        // Otomatis cetak saat load
        window.onload = function () {
            // setTimeout(function() { window.print(); }, 500);
        };
    </script>
</body>

</html>