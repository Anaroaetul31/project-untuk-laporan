<?php

$css = <<<CSS
<style>
    .dark .dt-search input, .dark .dt-length select {
        background-color: var(--color-primary-950) !important;
        border-color: var(--color-primary-800) !important;
        color: white !important;
    }
    .dt-search input:focus, .dt-length select:focus {
        border-color: var(--color-accent) !important;
        outline: none !important;
        box-shadow: 0 0 0 1px var(--color-accent) !important;
    }
    div.dt-container .dt-paging .dt-paging-button.current {
        background-color: var(--color-accent) !important;
        color: white !important;
        border-color: var(--color-accent) !important;
        font-weight: bold;
    }
    .dark div.dt-container .dt-info, .dark div.dt-container .dt-length label, .dark div.dt-container .dt-search label {
        color: var(--color-primary-400) !important;
    }

    .dark table.dataTable thead th,
    .dark table.dataTable thead td {
        color: var(--color-primary-300) !important;
    }
    .dark table.dataTable thead th:hover {
        color: white !important;
    }

    div.dt-container > div.grid:first-of-type,
    div.dt-container > div.grid:last-of-type {
        display: flex !important;
        flex-direction: column !important;
        gap: 1rem !important;
        width: 100% !important;
    }
    div.dt-container > div.grid:nth-of-type(2) {
        display: block !important;
        width: 100% !important;
        overflow-x: auto !important;
    }
    div.dt-container > div.grid:first-of-type > div,
    div.dt-container > div.grid:last-of-type > div {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.75rem !important;
    }
    div.dt-container > div.grid:last-of-type {
        margin-top: 1rem !important;
        padding-top: 1.5rem !important;
        border-top: 1px solid var(--color-primary-100) !important;
    }
    .dark div.dt-container > div.grid:last-of-type {
        border-top-color: var(--color-primary-800) !important;
    }
    .dt-search {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: stretch !important;
        gap: 0.75rem !important;
    }
    .dt-search input { 
        width: 100% !important; 
    }
    .dt-search label { 
        display: none !important; 
    }

    @media (min-width: 640px) {
        div.dt-container > div.grid:first-of-type,
        div.dt-container > div.grid:last-of-type {
            flex-direction: row !important;
            justify-content: space-between !important;
        }
        div.dt-container > div.grid:first-of-type > div,
        div.dt-container > div.grid:last-of-type > div {
            width: auto !important;
            flex-direction: row !important;
        }
        div.dt-container > div.grid:last-of-type > div:first-child {
            justify-content: flex-start !important;
            margin-right: auto !important;
            gap: 1.5rem !important;
        }
        div.dt-container > div.grid:last-of-type > div:last-child {
            justify-content: flex-end !important;
            margin-left: auto !important;
        }
        .dt-search {
            flex-direction: row !important;
            align-items: center !important;
            width: auto !important;
        }
        .dt-search input { 
            width: auto !important; 
        }
    }
    .dt-info { 
        padding-top: 0 !important; 
        margin-top: 0 !important; 
    }
</style>
CSS;

$app = file_get_contents(__DIR__ . '/resources/views/layouts/app.blade.php');
if (strpos($app, 'div.dt-container') === false) {
    $app = str_replace('@stack(\'styles\')', "@stack('styles')\n" . $css, $app);
    file_put_contents(__DIR__ . '/resources/views/layouts/app.blade.php', $app);
    echo "Added CSS to app.blade.php\n";
}

// Remove CSS from Jabatan and Permission
$filesToRemoveCss = ['jabatan/index.blade.php', 'permission/index.blade.php'];
foreach ($filesToRemoveCss as $f) {
    $path = __DIR__ . '/resources/views/data_master/' . $f;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        // Replace from <style> to </style>
        $content = preg_replace('/<style>[\s\S]*?\.dt-info\s*{[\s\S]*?}\n<\/style>\s*/', '', $content);
        file_put_contents($path, $content);
        echo "Removed CSS from $f\n";
    }
}

// Update the 10 modules
$modules = [
    'satuan' => ['No', 'Nama Satuan', 'Aksi'],
    'service' => ['No', 'Nama Layanan', 'Harga Dasar', 'PPN', 'Satuan', 'Colocation', 'Aksi'],
    'rekening' => ['No', 'Nama Bank', 'Atas Nama', 'No. Rekening', 'Aksi'],
    'pajak' => ['No', 'Nama Pajak', 'Nilai (%)', 'Aksi'],
    'ont' => ['No', 'Nama Perangkat ONT', 'Aksi'],
    'flag' => ['No', 'Nama Flag', 'Warna', 'Aksi'],
    'vendor' => ['No', 'Nama Vendor', 'Kategori', 'No Telepon', 'Alamat', 'Aksi'],
    'kategori-tiket' => ['No', 'Nama Kategori', 'Aksi'],
    'sub-kategori-tiket' => ['No', 'Kategori Induk', 'Nama Sub Kategori', 'Aksi'],
    'prioritas-tiket' => ['No', 'Nama Prioritas', 'Warna', 'Aksi']
];

foreach ($modules as $mod => $headers) {
    $path = __DIR__ . '/resources/views/' . $mod . '/index.blade.php';
    if (!file_exists($path)) continue;
    
    $content = file_get_contents($path);
    
    // 1. Update the table HTML to match Jabatan wrapper and table classes
    // Jabatan uses:
    // <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300 p-2 sm:p-4">
    //     <div class="overflow-x-auto">
    //         <table id="..." class="w-full text-sm text-left text-primary-500 dark:text-primary-400">
    //             <thead class="text-xs text-primary-700 uppercase bg-primary-50 dark:bg-primary-800/50 dark:text-primary-300">
    //                 <tr> ... </tr>
    
    $wrapperPattern = '/<div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">\s*<div class="overflow-x-auto">\s*<table id="([^"]+)" class="[^"]+">\s*<thead>\s*<tr>\s*(<th[^>]*>.*?<\/th>\s*)+\s*<\/tr>\s*<\/thead>/is';
    
    if (preg_match('/<table id="([^"]+)"/', $content, $matches)) {
        $tableId = $matches[1];
        
        $newHtml = '<div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300 p-2 sm:p-4">
        <div class="overflow-x-auto">
            <table id="' . $tableId . '" class="w-full text-sm text-left text-primary-500 dark:text-primary-400">
                <thead class="text-xs text-primary-700 uppercase bg-primary-50 dark:bg-primary-800/50 dark:text-primary-300">
                    <tr>' . "\n";
                    
        foreach ($headers as $idx => $h) {
            $class = 'px-6 py-4';
            if ($idx === 0) $class .= ' rounded-tl-xl w-16';
            if ($idx === count($headers) - 1) $class .= ' rounded-tr-xl w-24 text-center';
            $newHtml .= '                        <th scope="col" class="' . $class . '">' . $h . '</th>' . "\n";
        }
        
        $newHtml .= '                    </tr>
                </thead>';
                
        $content = preg_replace($wrapperPattern, $newHtml, $content);
    }
    
    // 2. Remove dom:, language: {...}, drawCallback: {...} from DataTables JS
    $content = preg_replace('/dom:\s*\'[^\']+\',\s*language:\s*{[^}]+(}[, \n\t]+})?,[ \n\t]*drawCallback:\s*function\(\)\s*{[^}]+}/is', '', $content);
    
    // Just in case there's leftover commas before language or something
    $content = preg_replace('/dom:.*drawCallback: function\(\) {[^}]+}/is', '', $content);
    // Remove extra trailing commas if any
    $content = preg_replace('/,\s*}/is', "\n        }", $content);
    
    file_put_contents($path, $content);
    echo "Updated UI for $mod\n";
}

echo "Done.\n";
