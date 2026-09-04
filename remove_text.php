<?php
$dir = new RecursiveDirectoryIterator('resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

foreach($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    $orig = $content;
    
    // Replace action button class
    $content = str_replace('inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg', 'inline-flex items-center justify-center w-8 h-8 rounded-lg', $content);
    
    // Pattern to remove <span>...</span> that follows an icon
    // <i class="fa-solid fa-eye text-xs"></i>\n<span>Detail</span>
    $content = preg_replace('/(<i class="[^"]+"><\/i>)\s*<span>(?:Detail|Edit|Hapus|Cetak PDF|Supplier Invoice|Cetak QR|Cetak|Unduh PDF|Terima)<\/span>/i', '$1', $content);
    
    if ($content !== $orig) {
        file_put_contents($path, $content);
        echo "Updated: $path\n";
    }
}
