<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stoknesia QR Label Studio — Cetak Stiker Aset</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- QRCode.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        :root {
            --bg-canvas: #0b0f19;
            --brand-emerald: #10b981;
            --brand-emerald-dark: #059669;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--bg-canvas);
            background-image: 
                radial-gradient(circle at 50% 0%, rgba(16, 185, 129, 0.08) 0%, transparent 60%),
                radial-gradient(circle at 50% 50%, rgba(15, 23, 42, 0.5) 0%, rgba(11, 15, 25, 1) 100%);
            min-height: 100vh;
            color: #f1f5f9;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Hide horizontal scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 0px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }

        /* Top Header Control Toolbar */
        .studio-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #0f172a;
            border-bottom: 1px solid #1e293b;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(5, 150, 105, 0.4));
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            shrink: 0;
        }

        .brand-text h1 {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: -0.2px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .brand-text p {
            font-size: 10px;
            color: #94a3b8;
            font-weight: 500;
        }

        .header-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .control-group {
            display: none;
        }

        @media (min-width: 640px) {
            .control-group {
                display: flex;
                align-items: center;
                gap: 6px;
                background: rgba(30, 41, 59, 0.7);
                border: 1px solid rgba(51, 65, 85, 0.8);
                padding: 4px 8px;
                border-radius: 8px;
            }
        }

        .control-group label {
            font-size: 10px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
        }

        .control-select {
            background: transparent;
            border: none;
            color: #f8fafc;
            font-size: 11px;
            font-weight: 600;
            outline: none;
            cursor: pointer;
        }

        .control-select option {
            background: #0f172a;
            color: #ffffff;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-print {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            box-shadow: 0 2px 10px rgba(16, 185, 129, 0.3);
        }

        .btn-print:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.45);
        }

        .btn-close {
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 7px 10px;
        }

        .btn-close:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.4);
        }

        /* Size Selector Sub-Header Bar */
        .size-toolbar {
            background: #090d16;
            border-bottom: 1px solid #1e293b;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .size-title {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .size-buttons {
            display: flex;
            align-items: center;
            gap: 4px;
            background: #1e293b;
            padding: 3px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .size-btn {
            background: transparent;
            border: none;
            color: #94a3b8;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .size-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
        }

        .size-btn.active {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
        }

        /* Canvas Workspace Area */
        .studio-canvas {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            overflow-y: auto;
        }

        .canvas-notice {
            margin-bottom: 14px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: #34d399;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Label Grid Layout */
        .label-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 24px;
            max-width: 1100px;
            width: 100%;
            transition: transform 0.2s ease;
        }

        /* Industrial Asset Sticker Badge */
        .sticker-card {
            background: #ffffff;
            color: #0f172a;
            width: 240px;
            border-radius: 12px;
            border: 2px solid #1e293b;
            box-shadow: 0 20px 30px -10px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            page-break-inside: avoid;
        }

        .sticker-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 25px 35px -10px rgba(0, 0, 0, 0.6), 0 0 0 2px rgba(16, 185, 129, 0.6);
        }

        .sticker-header {
            background: #0f172a;
            color: #ffffff;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid #10b981;
        }

        .sticker-brand {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.8px;
            color: #ffffff;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .sticker-brand i {
            color: #10b981;
            font-size: 10px;
        }

        .sticker-tag {
            font-size: 8px;
            font-weight: 700;
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid rgba(16, 185, 129, 0.3);
            letter-spacing: 0.5px;
        }

        .sticker-body {
            padding: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            background: #ffffff;
        }

        .qr-frame {
            background: #ffffff;
            padding: 6px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .code-badge {
            background: #0f172a;
            color: #10b981;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.8px;
            padding: 4px 10px;
            border-radius: 6px;
            width: 100%;
            margin-bottom: 4px;
            border: 1px solid #334155;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.3);
        }

        .asset-name {
            font-size: 11px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.3;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 2px;
        }

        .asset-meta {
            font-size: 9px;
            color: #64748b;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .sticker-footer {
            background: #f8fafc;
            border-top: 1px dashed #cbd5e1;
            padding: 4px 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 8px;
            color: #64748b;
            font-weight: 600;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff !important;
                color: #000000 !important;
                min-height: auto !important;
                display: block !important;
                padding: 0 !important;
            }

            .studio-header,
            .canvas-notice,
            .no-print {
                display: none !important;
            }

            .studio-canvas {
                padding: 0 !important;
                display: block !important;
            }

            .label-container {
                max-width: 100% !important;
                gap: 8px !important;
                justify-content: flex-start !important;
                transform: none !important;
            }

            .sticker-card {
                box-shadow: none !important;
                border: 1.5px solid #000000 !important;
                transform: none !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                width: 220px !important;
                margin-bottom: 8px !important;
            }

            .sticker-header {
                background: #000000 !important;
                color: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .code-badge {
                background: #000000 !important;
                color: #ffffff !important;
                border: none !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>

    <!-- Executive Control Studio Header -->
    <header class="studio-header no-print">
        <div class="header-brand">
            <div class="brand-icon">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <div class="brand-text">
                <h1>Stoknesia QR Label Studio <span style="font-size:10px; padding: 2px 6px; border-radius:99px; background:rgba(16,185,129,0.2); color:#34d399; border:1px solid rgba(16,185,129,0.3);">PRO</span></h1>
                <p>Cetak stiker barcode & QR Code aset resolusi tinggi</p>
            </div>
        </div>

        <div class="header-controls">
            <div class="control-group">
                <i class="fa-solid fa-sliders text-emerald-400 text-xs"></i>
                <label for="formatSelect">Format Stiker:</label>
                <select id="formatSelect" class="control-select" onchange="changeFormat(this.value)">
                    <option value="standard">Stiker Termal Standard (60x40 mm)</option>
                    <option value="compact">Stiker Ringkas (50x30 mm)</option>
                    <option value="large">Label Aset Besar (75x50 mm)</option>
                </select>
            </div>

            <div class="control-group">
                <i class="fa-solid fa-eye text-emerald-400 text-xs"></i>
                <label for="zoomSelect">Zoom Preview:</label>
                <select id="zoomSelect" class="control-select" onchange="changeZoom(this.value)">
                    <option value="100">100% (Ukuran Asli)</option>
                    <option value="115" selected>115% (Jelas)</option>
                    <option value="130">130% (Besar)</option>
                </select>
            </div>

            <button type="button" class="btn-action btn-print" onclick="window.print()" title="Cetak Label Sekarang (Ctrl+P)">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Label ({{ count($asets) }})</span>
            </button>

            <button type="button" class="btn-action btn-close" onclick="closeStudio()" title="Tutup Studio">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </header>

    <!-- Size Selector Sub-Header Bar -->
    <div class="size-toolbar no-print">
        <span class="size-title"><i class="fa-solid fa-ruler-combined text-emerald-400"></i> Ukuran Stiker:</span>
        <div class="size-buttons">
            <button type="button" class="size-btn active" onclick="changeFormat('standard', this)">
                Standard (60x40)
            </button>
            <button type="button" class="size-btn" onclick="changeFormat('compact', this)">
                Ringkas (50x30)
            </button>
            <button type="button" class="size-btn" onclick="changeFormat('large', this)">
                Besar (75x50)
            </button>
        </div>
    </div>

    <!-- Studio Workspace Canvas -->
    <main class="studio-canvas">
        <div class="canvas-notice no-print">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ count($asets) }} Stiker Siap Dicetak. Siapkan Kertas Label Termal / HVS lalu tekan <strong>Cetak Label</strong>.</span>
        </div>

        <!-- Label Container Sheet -->
        <div class="label-container" id="labelSheet">
            @foreach($asets as $aset)
                <div class="sticker-card" id="card-{{ $aset->id }}">
                    <div class="sticker-header">
                        <div class="sticker-brand">
                            <i class="fa-solid fa-cube"></i>
                            <span>STOKNESIA</span>
                        </div>
                        <div class="sticker-tag">ASSET TAG</div>
                    </div>

                    <div class="sticker-body">
                        <div class="qr-frame">
                            <div id="qr-{{ $aset->id }}"></div>
                        </div>

                        <div class="code-badge">{{ $aset->kode_aset }}</div>
                        <div class="asset-name" title="{{ $aset->nama_aset }}">{{ $aset->nama_aset }}</div>
                        <div class="asset-meta">
                            <i class="fa-solid fa-warehouse text-[9px] text-emerald-600"></i>
                            <span>{{ $aset->gudang?->nama_gudang ?? 'Gudang Utama' }}</span>
                        </div>
                    </div>

                    <div class="sticker-footer">
                        <span>SCAN UNTUK VERIFIKASI</span>
                        <i class="fa-solid fa-shield-halved text-[9px]"></i>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @foreach($asets as $aset)
                new QRCode(document.getElementById("qr-{{ $aset->id }}"), {
                    text: "{{ $aset->qr_code }}",
                    width: 90,
                    height: 90,
                    colorDark: "#0f172a",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });
            @endforeach

            // Default zoom preview
            changeZoom("115");
        });

        function closeStudio() {
            if (window.parent && window.parent !== window) {
                window.parent.postMessage('closeQrModal', '*');
            } else {
                window.close();
            }
        }

        function changeZoom(value) {
            var sheet = document.getElementById('labelSheet');
            if (sheet) {
                sheet.style.transform = 'scale(' + (value / 100) + ')';
                sheet.style.transformOrigin = 'top center';
            }
        }

        function changeFormat(format, btnElement) {
            if (btnElement) {
                var btns = document.querySelectorAll('.size-btn');
                btns.forEach(function(b) { b.classList.remove('active'); });
                btnElement.classList.add('active');
            }

            var cards = document.querySelectorAll('.sticker-card');
            cards.forEach(function(card) {
                if (format === 'compact') {
                    card.style.width = '195px';
                } else if (format === 'large') {
                    card.style.width = '285px';
                } else {
                    card.style.width = '240px';
                }
            });
        }

        // Keyboard Shortcut Ctrl+P for instant print
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>
