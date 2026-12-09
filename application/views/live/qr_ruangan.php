<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code Ruangan — SASTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: #e2e8f0;
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .print-toolbar-wrap {
            max-width: 210mm;
            margin: 16px auto 14px;
            padding: 0 8px;
        }

        .a4-page-wrapper {
            max-width: 210mm;
            margin: 0 auto 24px;
            padding: 0 8px;
        }

        .page-caption {
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .a4-page {
            width: 100%;
            max-width: 210mm;
            min-height: 277mm;
            background: #ffffff;
            padding: 10mm;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-template-rows: repeat(2, minmax(0, 1fr));
            gap: 7mm;
        }

        .qr-item {
            min-width: 0;
            min-height: 0;
            display: flex;
        }

        .qr-card {
            width: 100%;
            height: 100%;
            background: #ffffff;
            border: 1.5px dashed #64748b;
            border-radius: 14px;
            padding: 14px 12px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
        }

        .qr-school {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #1d4ed8;
            text-transform: uppercase;
        }

        .qr-room-name {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f172a;
            margin: 4px 0 2px;
            line-height: 1.15;
            word-break: break-word;
        }

        .qr-room-meta {
            font-size: 0.8rem;
            color: #64748b;
        }

        .qr-img {
            width: 52mm;
            height: 52mm;
            max-width: 100%;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            padding: 6px;
            background: #ffffff;
        }

        .qr-scan-badge {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.74rem;
            font-weight: 700;
        }

        @media print {
            html, body {
                width: 210mm;
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .a4-page-wrapper {
                width: 100% !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                break-inside: avoid;
                page-break-inside: avoid;
                break-after: page;
                page-break-after: always;
            }

            .a4-page-wrapper:last-child {
                break-after: auto;
                page-break-after: auto;
            }

            .a4-page {
                width: 190mm !important;
                max-width: none !important;
                height: 273mm !important;
                min-height: 0 !important;
                padding: 0 !important;
                margin: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                gap: 7mm !important;
            }

            .qr-card {
                border: 1.5px dashed #475569;
                padding: 6mm 5mm;
                border-radius: 4mm;
            }

            .qr-img {
                width: 50mm;
                height: 50mm;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar-wrap no-print">
        <div class="bg-white rounded-4 shadow-sm border p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="fw-bold mb-0"><i class="bi bi-qr-code text-primary me-2"></i>Cetak QR Code Pintu Ruangan</h5>
                <div class="small text-muted" id="qrSummaryText">
                    <?= htmlspecialchars($sekolah->sekolah ?? 'SMAN 4 Tasikmalaya') ?> • <?= count($rooms) ?> ruangan • Format A4 (4 ruangan / kertas)
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <input type="text" id="qrSearch" class="form-control form-control-sm" style="width: 210px;" placeholder="Cari ruangan / kelas..." oninput="filterQrCards(this.value)">
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold" onclick="window.print()">
                    <i class="bi bi-printer-fill me-1"></i> Cetak A4 / PDF
                </button>
                <a href="<?= base_url('sarpras/ruangan') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Kembali ke Sarpras</a>
            </div>
        </div>
    </div>

    <div id="qrPagesRoot"></div>

    <!-- Template sumber seluruh item ruangan untuk dipaginasi tepat 4 ruangan per lembar A4 -->
    <div id="qrItemPool" class="d-none">
        <?php foreach ($rooms as $rm): ?>
            <?php $qr_src = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($rm['url']); ?>
            <div class="qr-item" data-name="<?= htmlspecialchars(strtolower($rm['nama'] . ' ' . $rm['kategori'])) ?>">
                <div class="qr-card">
                    <div>
                        <div class="qr-school">
                            <?= htmlspecialchars($sekolah->sekolah ?? 'SMAN 4 TASIKMALAYA') ?>
                        </div>
                        <div class="qr-room-name"><?= htmlspecialchars($rm['nama']) ?></div>
                        <div class="qr-room-meta">
                            <?= htmlspecialchars($rm['kategori']) ?> • Lt. <?= (int) $rm['lantai'] ?>
                        </div>
                    </div>
                    <img src="<?= $qr_src ?>" alt="QR <?= htmlspecialchars($rm['nama']) ?>" class="qr-img">
                    <div>
                        <span class="qr-scan-badge">
                            <i class="bi bi-qr-code-scan me-1"></i>Scan untuk Check-in Ruangan
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        const schoolName = <?= json_encode($sekolah->sekolah ?? 'SMAN 4 Tasikmalaya') ?>;
        const allQrItems = Array.from(document.querySelectorAll('#qrItemPool .qr-item'));
        const pagesRoot = document.getElementById('qrPagesRoot');
        const summaryEl = document.getElementById('qrSummaryText');

        function renderA4Pages(query) {
            const q = (query || '').toLowerCase().trim();
            const matched = allQrItems.filter(el => {
                const hay = el.getAttribute('data-name') || '';
                return !q || hay.includes(q);
            });

            pagesRoot.innerHTML = '';
            const perPage = 4;
            const totalPages = Math.max(1, Math.ceil(matched.length / perPage));

            if (matched.length === 0) {
                pagesRoot.innerHTML = '<div class="a4-page-wrapper no-print"><div class="bg-white rounded-4 p-5 text-center text-muted shadow-sm">Tidak ada ruangan yang cocok dengan pencarian.</div></div>';
                summaryEl.textContent = schoolName + ' • 0 ruangan cocok • Format A4 (4 ruangan / kertas)';
                return;
            }

            for (let i = 0; i < matched.length; i += perPage) {
                const pageNo = Math.floor(i / perPage) + 1;
                const chunk = matched.slice(i, i + perPage);

                const wrapper = document.createElement('div');
                wrapper.className = 'a4-page-wrapper';

                const caption = document.createElement('div');
                caption.className = 'page-caption no-print';
                caption.innerHTML = '<span>Halaman A4 #' + pageNo + ' dari ' + totalPages + '</span><span>' + chunk.length + ' ruangan</span>';

                const page = document.createElement('div');
                page.className = 'a4-page';
                chunk.forEach(item => page.appendChild(item));

                wrapper.appendChild(caption);
                wrapper.appendChild(page);
                pagesRoot.appendChild(wrapper);
            }

            summaryEl.textContent = schoolName + ' • ' + matched.length + ' ruangan (' + totalPages + ' lembar A4 • maks. 4 ruangan/kertas)';
        }

        function filterQrCards(val) {
            renderA4Pages(val);
        }

        renderA4Pages('');
    </script>
</body>
</html>
