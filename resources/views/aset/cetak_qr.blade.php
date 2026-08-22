<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label QR Code Aset — Stoknesia</title>
    <!-- FontAwesome CSS (No Emojis) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .popup-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 9999;
        }

        .popup-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
            width: fit-content;
            max-width: 880px;
            min-width: 320px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            animation: popupScale 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes popupScale {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(10px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .popup-header {
            background: #0f172a;
            color: #ffffff;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            border-bottom: 1px solid #334155;
            shrink: 0;
        }

        .header-title-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            border: 1px solid rgba(16, 185, 129, 0.3);
            shrink: 0;
        }

        .header-text strong {
            font-size: 15px;
            font-weight: 800;
            display: block;
            letter-spacing: -0.2px;
            white-space: nowrap;
        }

        .header-text p {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 2px;
            font-weight: 500;
            white-space: nowrap;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            shrink: 0;
        }

        .btn-print {
            background: #10b981;
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
            white-space: nowrap;
        }

        .btn-print:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .btn-close {
            background: rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.15);
            width: 36px;
            height: 36px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s ease;
            shrink: 0;
        }

        .btn-close:hover {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.4);
        }

        .popup-body {
            padding: 24px;
            overflow-y: auto;
            flex: 1;
            background: #f8fafc;
            display: flex;
            justify-content: center;
        }

        .label-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 16px;
            width: 100%;
        }

        .label-card {
            background: #ffffff;
            border: 2px solid #000000;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            page-break-inside: avoid;
            font-family: 'Courier New', Courier, monospace;
            width: 220px;
            flex-shrink: 0;
        }

        .company-header {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
            border-bottom: 1px solid #000;
            width: 100%;
            padding-bottom: 4px;
        }

        .qr-wrapper {
            margin: 8px 0;
            display: flex;
            justify-content: center;
        }

        .kode-aset {
            font-size: 12px;
            font-weight: bold;
            margin-top: 4px;
        }

        .nama-aset {
            font-size: 10px;
            color: #333333;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 180px;
        }

        @media print {
            .popup-backdrop {
                position: static !important;
                background: none !important;
                backdrop-filter: none !important;
                padding: 0 !important;
            }
            .popup-card {
                border: none !important;
                box-shadow: none !important;
                max-width: 100% !important;
                max-height: none !important;
                border-radius: 0 !important;
            }
            .popup-header {
                display: none !important;
            }
            .popup-body {
                background: #ffffff !important;
                padding: 0 !important;
                overflow: visible !important;
            }
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .label-grid {
                grid-template-columns: repeat(3, 1fr) !important;
                gap: 10px !important;
            }
        }
    </style>
</head>
<body>

    <!-- Popup Overlay Modal Container -->
    <div class="popup-backdrop">
        <div class="popup-card">
            <div class="popup-header">
                <div class="header-title-box">
                    <div class="icon-badge">
                        <i class="fa-solid fa-print"></i>
                    </div>
                    <div class="header-text">
                        <strong>Cetak Stiker Label QR Code Aset</strong>
                        <p>Total {{ count($asets) }} label siap dicetak ke printer stiker.</p>
                    </div>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-print" onclick="window.print()">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Sekarang</span>
                    </button>
                    <button type="button" class="btn-close" onclick="window.close()" title="Tutup Layar Popup">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <div class="popup-body">
                <div class="label-grid">
                    @foreach($asets as $aset)
                        <div class="label-card">
                            <div class="company-header">STOKNESIA ASSET TAG</div>
                            <div class="qr-wrapper" id="qr-{{ $aset->id }}"></div>
                            <div class="kode-aset">{{ $aset->kode_aset }}</div>
                            <div class="nama-aset">{{ $aset->nama_aset }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @foreach($asets as $aset)
                new QRCode(document.getElementById("qr-{{ $aset->id }}"), {
                    text: "{{ $aset->qr_code }}",
                    width: 100,
                    height: 100,
                    colorDark: "#000000",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });
            @endforeach
        });
    </script>
</body>
</html>
