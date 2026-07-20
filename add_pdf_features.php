<?php

$files = [
    __DIR__ . '/resources/views/proposal-teknis/pdf-pelanggan.blade.php',
    __DIR__ . '/resources/views/proposal-teknis/pdf-internal.blade.php'
];

foreach ($files as $file) {
    $content = file_get_contents($file);

    // 1. Add CSS for @page, header, footer, watermark
    $cssToAdd = <<<CSS
        @page {
            margin: 120px 50px 80px 50px;
        }
        header {
            position: fixed;
            top: -90px;
            left: 0px;
            right: 0px;
            height: 70px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        footer {
            position: fixed;
            bottom: -50px;
            left: 0px;
            right: 0px;
            height: 30px;
            text-align: right;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
        .pagenum:before {
            content: counter(page);
        }
        .pagecount:before {
            content: counter(pages);
        }
        .watermark {
            position: fixed;
            top: 25%;
            left: 15%;
            width: 70%;
            opacity: 0.05;
            z-index: -1000;
            text-align: center;
        }
        .watermark img {
            width: 100%;
        }
CSS;

    // Insert CSS before </style>
    if (strpos($content, $cssToAdd) === false) {
        $content = str_replace('    </style>', $cssToAdd . "\n    </style>", $content);
    }

    // 2. Add HTML for header, footer, watermark, main
    $htmlToAdd = <<<HTML
    <header>
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 50%; vertical-align: middle;">
                    <?php 
                        \$logoPath = public_path('images/fbt.png');
                        \$logoData = file_exists(\$logoPath) ? base64_encode(file_get_contents(\$logoPath)) : '';
                    ?>
                    @if(!empty(\$logoData))
                        <img src="data:image/png;base64,{{ \$logoData }}" style="height: 45px;">
                    @else
                        <h2 style="margin: 0; color: #1e293b;">PT. FIBER TRUST</h2>
                    @endif
                </td>
                <td style="width: 50%; text-align: right; vertical-align: middle; font-size: 10px; color: #64748b; line-height: 1.4;">
                    <strong>PT. FIBER TRUST</strong><br>
                    IT & Telecommunication Solution<br>
                    contact@fibertrust.co.id
                </td>
            </tr>
        </table>
    </header>

    <footer>
        <i>Dokumen resmi diterbitkan oleh PT. FIBER TRUST</i> &nbsp;|&nbsp; Halaman <span class="pagenum"></span> dari <span class="pagecount"></span>
    </footer>

    <div class="watermark">
        @if(!empty(\$logoData))
            <img src="data:image/png;base64,{{ \$logoData }}">
        @endif
    </div>

    <main>
HTML;

    // Insert HTML right after <body>
    // First, remove the existing plain text Kop Surat if any
    $content = preg_replace('/<!-- Header \/ Kop Surat -->.*?<div[^>]*>.*?<\/div>\s*<hr[^>]*>/s', '', $content);
    
    // Also remove the old simple company name block
    $content = preg_replace('/<!-- Header \/ Kop Surat -->.*?<\/hr>/s', '', $content);
    $content = preg_replace('/<!-- Header \/ Kop Surat -->.*?<hr style="border: 1px solid #cbd5e1; margin-bottom: 15px;">/s', '', $content);

    // Some versions might have:
    /*
    <!-- Header / Kop Surat -->
    @php
        $companyName = 'PT. FIBER TRUST';
        $clientName = $proposal->pelangganCorporate->nama_corporate ?? 'Pelanggan';
    @endphp
    <div style="text-align: center; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #1e293b; font-size: 18px; text-transform: uppercase;">{{ $companyName }}</h2>
        <div style="font-size: 11px; color: #64748b; margin-top: 5px;">Proposal Penawaran Harga Layanan & Infrastruktur Jaringan</div>
    </div>
    <hr style="border: 1px solid #cbd5e1; margin-bottom: 15px;">
    */
    $content = preg_replace('/<!-- Header \/ Kop Surat -->.*?<hr[^>]*>/s', '', $content);

    // Insert the new HTML after <body>
    if (strpos($content, '<main>') === false) {
        $content = str_replace('<body>', "<body>\n" . $htmlToAdd, $content);
        $content = str_replace('</body>', "</main>\n</body>", $content);
    }

    file_put_contents($file, $content);
    echo "Updated " . basename($file) . "\n";
}
