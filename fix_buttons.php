<?php
$dir = new RecursiveDirectoryIterator('resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

foreach($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    $orig = $content;
    
    // Specifically remove spans inside buttons that have w-8 h-8
    // We match the opening a/button tag with w-8 h-8, then anything until the <span>...</span>
    
    $content = preg_replace_callback('/(<(?:a|button)[^>]*w-8 h-8[^>]*>.*?)(<span>.*?<\/span>)/is', function($m) {
        return $m[1]; // keep the button and icon, drop the span
    }, $content);
    
    // Also there might be cases where it's <span>Text</span>
    // Let's just do a greedy replace for any <span> inside w-8 h-8 buttons
    $content = preg_replace_callback('/(<(?:a|button)[^>]*w-8 h-8[^>]*>.*?<\/i>\s*)(<span>.*?<\/span>)/is', function($m) {
        return $m[1];
    }, $content);
    
    if ($content !== $orig) {
        file_put_contents($path, $content);
        echo "Updated: $path\n";
    }
}
