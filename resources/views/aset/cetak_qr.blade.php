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
            --bg-canvas: #f8fafc;
            --brand-emerald: #10b981;
            --brand-emerald-dark: #059669;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        body {
            background-color: #f8fafc;
            color: #0f172a;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Hide horizontal scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 0px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        /* Top Header Control Toolbar */
        .studio-header {
            flex-shrink: 0;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            overflow-x: auto;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .brand-text h1 {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: -0.2px;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 4px;
            margin: 0;
            line-height: 1.1;
        }

        .brand-text p {
            font-size: 9px;
            color: #64748b;
            font-weight: 500;
            margin: 0;
        }

        .header-controls {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .control-group {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 3px 8px;
            border-radius: 8px;
            flex-shrink: 0;
        }

        .control-group label {
            font-size: 9px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .control-select {
            background: transparent;
            border: none;
            color: #0f172a;
            font-size: 11px;
            font-weight: 700;
            outline: none;
            cursor: pointer;
            padding: 2px 4px;
        }

        .control-select option {
            background: #ffffff;
            color: #0f172a;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-print {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            box-shadow: 0 2px 10px rgba(16, 185, 129, 0.25);
        }

        .btn-print:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.35);
        }

        .btn-close {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #cbd5e1;
            padding: 6px 9px;
        }

        .btn-close:hover {
            background: #fef2f2;
            color: #ef4444;
            border-color: #fecdd3;
        }

        /* Size Selector Sub-Header Bar */
        .size-toolbar {
            flex-shrink: 0;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .size-title {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .size-buttons {
            display: flex;
            align-items: center;
            gap: 4px;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
        }

        .size-btn {
            background: transparent;
            border: none;
            color: #64748b;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            white-space: nowrap;
        }

        .size-btn:hover {
            color: #0f172a;
            background: rgba(255, 255, 255, 0.7);
        }

        .size-btn.active {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        /* Canvas Workspace Area */
        .studio-canvas {
            flex: 1;
            min-height: 0;
            padding: 14px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            overflow-y: auto;
            overflow-x: hidden;
            touch-action: pan-y;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
        }

        /* Label Grid Layout */
        .label-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            max-width: 1100px;
            width: 100%;
        }

        /* Industrial Asset Sticker Badge */
        .sticker-card {
            background: #ffffff;
            color: #0f172a;
            width: 240px;
            border-radius: 12px;
            border: 2px solid #1e293b;
            box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
            transform: translateZ(0);
            page-break-inside: avoid;
        }

        .sticker-card:hover {
            box-shadow: 0 6px 16px -2px rgba(15, 23, 42, 0.18);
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

        .sticker-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .sticker-actions {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 4px 8px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .unit-badge {
            font-size: 10px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .btn-print-single {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s ease;
        }

        .btn-print-single:hover {
            background: #059669;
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
            .size-toolbar,
            .canvas-notice,
            .sticker-actions,
            .hide-for-print,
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

            .barang-code-tag {
                background: #ffffff !important;
                color: #000000 !important;
                border: 1px solid #000000 !important;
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
                <h1>Stoknesia QR Label Studio <span style="font-size:10px; padding: 2px 6px; border-radius:99px; background:#ecfdf5; color:#047857; border:1px solid #a7f3d0;">PRO</span></h1>
                <p>Cetak QR Code Aset</p>
            </div>
        </div>

        <div class="header-controls">
            <div class="control-group">
                <i class="fa-solid fa-sliders text-emerald-600 text-xs"></i>
                <label for="formatSelect">Format Stiker:</label>
                <select id="formatSelect" class="control-select" onchange="changeFormat(this.value)">
                    <option value="standard">Stiker Termal Standard (60x40 mm)</option>
                    <option value="compact">Stiker Ringkas (50x30 mm)</option>
                    <option value="large">Label Aset Besar (75x50 mm)</option>
                </select>
            </div>

            <div class="control-group">
                <i class="fa-solid fa-eye text-emerald-600 text-xs"></i>
                <label for="zoomSelect">Zoom Preview:</label>
                <select id="zoomSelect" class="control-select" onchange="changeZoom(this.value)">
                    <option value="100" selected>100% (Ukuran Asli)</option>
                    <option value="115">115% (Jelas)</option>
                    <option value="130">130% (Besar)</option>
                </select>
            </div>

            <button type="button" class="btn-action btn-print" onclick="printAndMark()" title="Cetak Kode QR Sekarang (Ctrl+P)">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Kode QR ({{ count($asets) }})</span>
            </button>

            <button type="button" class="btn-action btn-close" onclick="closeStudio()" title="Tutup Studio">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </header>

    <!-- Size Selector Sub-Header Bar -->
    <div class="size-toolbar no-print">
        <div style="display:flex; align-items:center; gap:10px;">
            <span class="size-title"><i class="fa-solid fa-ruler-combined text-emerald-600"></i> Ukuran Stiker:</span>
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

        @if(count($asets) > 1)
        <div style="display:flex; align-items:center; gap:8px; margin-left: 15px; border-left: 1px solid #e2e8f0; padding-left: 15px;">
            <span class="size-title"><i class="fa-solid fa-filter text-emerald-600"></i> Filter Stiker:</span>
            <select id="stickerFilterSelect" onchange="filterSticker(this.value)" class="control-select" style="background:#f1f5f9; padding:4px 10px; border-radius:6px; border:1px solid #cbd5e1;">
                <option value="all">Tampilkan Semua ({{ count($asets) }} Unit)</option>
                @foreach($asets as $index => $aset)
                    <option value="wrapper-{{ $aset->id }}">Unit #{{ $index + 1 }} ({{ $aset->kode_aset }})</option>
                @endforeach
            </select>
        </div>
        @endif
    </div>

    <!-- Studio Workspace Canvas -->
    <main class="studio-canvas">

        <!-- Label Container Sheet -->
        <div class="label-container" id="labelSheet">
            @foreach($asets as $index => $aset)
                <div class="sticker-wrapper" id="wrapper-{{ $aset->id }}">
                    <div class="sticker-actions no-print">
                        <span class="unit-badge"><i class="fa-solid fa-tag text-emerald-600"></i> Unit #{{ $index + 1 }}</span>
                        <button type="button" onclick="printSingleSticker('wrapper-{{ $aset->id }}', {{ $aset->id }})" class="btn-print-single" title="Cetak Stiker Unit Ini">
                            <i class="fa-solid fa-print"></i> Cetak Stiker Ini
                        </button>
                    </div>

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
                                @if($aset->barang?->kode_barang)
                                    <span class="barang-code-tag" style="font-family: 'JetBrains Mono', monospace; font-weight: 800; color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 1px 5px; border-radius: 4px; font-size: 9px; display: inline-flex; align-items: center; gap: 3px;">
                                        <i class="fa-solid fa-barcode text-[8px]"></i> {{ $aset->barang->kode_barang }}
                                    </span>
                                    <span style="color: #cbd5e1;">•</span>
                                @endif
                                <i class="fa-solid fa-warehouse text-[9px] text-emerald-600"></i>
                                <span>{{ $aset->gudang?->nama_gudang ?? 'Gudang Utama' }}</span>
                            </div>
                        </div>

                        <div class="sticker-footer">
                            <span>SCAN UNTUK VERIFIKASI</span>
                            <i class="fa-solid fa-shield-halved text-[9px]"></i>
                        </div>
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

            // Default zoom preview set to 100% for perfect fit in modal
            changeZoom("100");
        });

        function closeStudio() {
            if (window.parent && typeof window.parent.closeCetakBarcodeModal === 'function') {
                window.parent.closeCetakBarcodeModal();
            } else if (window.parent && window.parent !== window) {
                window.parent.postMessage('closeQrModal', '*');
            } else if (window.opener) {
                window.close();
            } else {
                window.history.back();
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

        function filterSticker(targetId) {
            var wrappers = document.querySelectorAll('.sticker-wrapper');
            wrappers.forEach(function(w) {
                if (targetId === 'all' || w.id === targetId) {
                    w.style.display = 'flex';
                } else {
                    w.style.display = 'none';
                }
            });
        }

        function printSingleSticker(wrapperId, asetId) {
            var wrappers = document.querySelectorAll('.sticker-wrapper');
            wrappers.forEach(function(w) {
                if (w.id !== wrapperId) {
                    w.classList.add('hide-for-print');
                }
            });

            fetch("{{ route('aset.mark_qr_printed') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ ids: [asetId] })
            }).finally(function() {
                window.print();
                setTimeout(function() {
                    wrappers.forEach(function(w) {
                        w.classList.remove('hide-for-print');
                    });
                }, 1000);
            });
        }

        function printAndMark() {
            let ids = @json($asets->pluck('id'));
            fetch("{{ route('aset.mark_qr_printed') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ ids: ids })
            }).finally(function() {
                window.print();
            });
        }

        // Keyboard Shortcut Ctrl+P for instant print
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                printAndMark();
            }
        });
    </script>
</body>
</html>
