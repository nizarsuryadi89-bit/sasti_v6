<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Izin Keluar -
        <?= date('d/m/Y', strtotime($tanggal)) ?>
    </title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            position: relative;
        }

        .header img {
            width: 70px;
            position: absolute;
            left: 20px;
            top: 0;
        }

        .header h2,
        .header h3,
        .header p {
            margin: 0;
            line-height: 1.2;
        }

        .header h2 {
            font-size: 18px;
            text-transform: uppercase;
        }

        .header h3 {
            font-size: 14px;
            font-weight: normal;
        }

        .header p {
            font-size: 12px;
            font-style: italic;
        }

        .title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin: 20px 0;
            font-size: 16px;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }

        .signature {
            text-align: center;
            width: 200px;
        }

        @media print {
            @page {
                margin: 10mm;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo">
        <h2>PEMERINTAH DAERAH PROVINSI JAWA BARAT</h2>
        <h2>DINAS PENDIDIKAN</h2>
        <h2>SMA NEGERI 4 TASIKMALAYA</h2>
        <p>Jl. Letkol RE. Djaelani, Cilembang, Kec. Cihideung, Kab. Tasikmalaya, Jawa Barat 46123</p>
    </div>

    <div class="title">
        LAPORAN IZIN KELUAR SISWA<br>
        TANGGAL:
        <?= date('d M Y', strtotime($tanggal)) ?>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">NIS</th>
                <th style="width: 25%;">Nama Siswa</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 10%;">Jam Keluar</th>
                <th style="width: 10%;">Jam Kembali</th>
                <th style="width: 20%;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($izin_keluar)): ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data izin keluar pada tanggal ini.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($izin_keluar as $i => $row): ?>
                    <tr>
                        <td class="text-center">
                            <?= $i + 1 ?>
                        </td>
                        <td class="text-center">
                            <?= $row->nim ?>
                        </td>
                        <td>
                            <?= $row->nama ?>
                        </td>
                        <td class="text-center">
                            <?= $row->kelas ?>
                        </td>
                        <td class="text-center">
                            <?= substr($row->jam_keluar, 0, 5) ?>
                        </td>
                        <td class="text-center">
                            <?= $row->jam_kembali ? substr($row->jam_kembali, 0, 5) : '-' ?>
                        </td>
                        <td class="text-center">
                            <?php
                            if ($row->status == '1') {
                                echo 'SUDAH KEMBALI';
                            } else {
                                echo 'KELUAR';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>Tasikmalaya,
                <?= date('d M Y') ?>
            </p>
            <p>Petugas Piket,</p>
            <br><br><br>
            <p>(_________________________)</p>
        </div>
    </div>

</body>

</html>