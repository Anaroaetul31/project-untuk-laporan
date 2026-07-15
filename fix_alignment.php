<?php

$files = [
    'resources/views/flag/index.blade.php',
    'resources/views/kategori-tiket/index.blade.php',
    'resources/views/ont/index.blade.php',
    'resources/views/pajak/index.blade.php',
    'resources/views/prioritas-tiket/index.blade.php',
    'resources/views/rekening/index.blade.php',
    'resources/views/satuan/index.blade.php',
    'resources/views/service/index.blade.php',
    'resources/views/sub-kategori-tiket/index.blade.php',
    'resources/views/vendor/index.blade.php',
];

$baseDir = __DIR__ . '/';

foreach ($files as $file) {
    $path = $baseDir . $file;
    if (!file_exists($path)) continue;

    $content = file_get_contents($path);
    
    // 1. Fix the thead th tags
    // Remove text-center from all <th>
    $content = preg_replace('/(<th[^>]+)text-center([^>]*>)(?!Aksi)/i', '$1$2', $content);
    // Ensure "Aksi" <th> has text-center w-32
    $content = preg_replace('/<th[^>]*>Aksi<\/th>/i', '<th class="py-4 px-4 text-center w-32">Aksi</th>', $content);
    
    // Clean up multiple spaces in th class just in case
    $content = preg_replace('/class="([^"]*)\s{2,}([^"]*)"/', 'class="$1 $2"', $content);
    $content = str_replace('class=" "', 'class=""', $content);

    // 2. Fix the DataTables columns block
    if (preg_match('/columns:\s*\[(.*?)\]/is', $content, $match)) {
        $columnsBlock = $match[1];
        
        $lines = explode("\n", $columnsBlock);
        
        foreach ($lines as &$line) {
            if (trim($line) === '') continue;
            
            // If it's the action column, it keeps text-center
            if (strpos($line, "'action'") !== false || strpos($line, "'aksi'") !== false) {
                // Ensure it has text-center
                if (strpos($line, "'text-center'") === false) {
                    $line = preg_replace('/className:\s*\'([^\']*)\'/', "className: '$1 text-center'", $line);
                }
            } else {
                // Remove text-center from any other column
                if (strpos($line, 'text-center') !== false) {
                    $line = str_replace(' text-center', '', $line);
                    $line = str_replace('text-center ', '', $line);
                    $line = str_replace('text-center', '', $line);
                }
            }
        }
        
        $newColumnsBlock = implode("\n", $lines);
        $content = str_replace($columnsBlock, $newColumnsBlock, $content);
    }
    
    file_put_contents($path, $content);
    echo "Fixed alignment in: $file\n";
}
