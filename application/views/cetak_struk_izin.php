<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Izin Keluar -
        <?= $izin->nama ?>
    </title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
            background-color: #fff;
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .header img {
            width: 40px;
            margin-bottom: 5px;
        }

        .header h3 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
        }

        .header p {
            margin: 2px 0;
            font-size: 10px;
        }

        .content {
            font-size: 12px;
        }

        .row {
            display: flex;
            margin-bottom: 5px;
        }

        .label {
            width: 80px;
        }

        .separator {
            width: 10px;
            text-align: center;
        }

        .value {
            flex: 1;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }

        .status-box {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
            margin: 10px 0;
            font-weight: bold;
            font-size: 14px;
        }

        @media print {
            body {
                margin: 0;
            }

            @page {
                margin: 0;
                size: 80mm auto;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo">
        <h3>SMAN 4 TASIKMALAYA</h3>
        <p>Jl. Letkol RE. Djaelani, Cilembang</p>
        <p>BUKTI IZIN KELUAR</p>
    </div>

    <div class="content">
        <div class="row">
            <span class="label">TANGGAL</span>
            <span class="separator">:</span>
            <span class="value">
                <?= date('d/m/Y', strtotime($izin->tanggal)) ?>
            </span>
        </div>
        <div class="row">
            <span class="label">NAMA</span>
            <span class="separator">:</span>
            <span class="value">
                <?= strtoupper($izin->nama) ?>
            </span>
        </div>
        <div class="row">
            <span class="label">NIS</span>
            <span class="separator">:</span>
            <span class="value">
                <?= $izin->nim ?>
            </span>
        </div>
        <div class="row">
            <span class="label">KELAS</span>
            <span class="separator">:</span>
            <span class="value">
                <?= $izin->kelas ?>
            </span>
        </div>

        <hr style="border:none; border-top:1px dashed #000; margin: 10px 0;">

        <div class="row">
            <span class="label">KELUAR</span>
            <span class="separator">:</span>
            <span class="value">
                <?= substr($izin->jam_keluar, 0, 5) ?> WIB
            </span>
        </div>
        <?php if ($izin->jam_kembali): ?>
            <div class="row">
                <span class="label">KEMBALI</span>
                <span class="separator">:</span>
                <span class="value">
                    <?= substr($izin->jam_kembali, 0, 5) ?> WIB
                </span>
            </div>
        <?php endif; ?>

        <div class="status-box">
            <?= $izin->status == '1' ? 'SUDAH KEMBALI' : 'SEDANG KELUAR' ?>
        </div>
    </div>

    <div class="footer">
        <p>Simpan struk ini sebagai bukti izin keluar.</p>
        <p>
            <?= date('d/m/Y H:i:s') ?>
        </p>
        <br>
        <p>( Petugas Piket )</p>
    </div>

</body>

</html>