<?php

function processFile($file) {
    if (!file_exists($file)) return;
    $content = file_get_contents($file);
    
    // Replace items-end with items-start and change grid columns
    $content = str_replace(
        "wrapper.className = 'lampiran-row grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-3 items-end",
        "wrapper.className = 'lampiran-row grid grid-cols-1 md:grid-cols-[1fr_2fr_auto] gap-3 items-start",
        $content
    );
    
    // Add mt-7 to the button to align it vertically with the inputs
    $content = str_replace(
        '<button type="button" onclick="this.closest(\'.lampiran-row\').remove()" class="p-2.5 text-red-500',
        '<button type="button" onclick="this.closest(\'.lampiran-row\').remove()" class="p-2.5 mt-7 text-red-500',
        $content
    );

    file_put_contents($file, $content);
    echo "Updated " . basename($file) . "\n";
}

$files = [
    __DIR__ . '/resources/views/pelanggan_corporate/create.blade.php',
    __DIR__ . '/resources/views/pelanggan_corporate/edit.blade.php',
    __DIR__ . '/resources/views/calon_pelanggan_corporate/create.blade.php',
    __DIR__ . '/resources/views/calon_pelanggan_corporate/edit.blade.php'
];

foreach ($files as $file) {
    processFile($file);
}
echo "Done.\n";
