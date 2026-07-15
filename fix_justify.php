<?php

$dir = __DIR__ . '/app/Http/Controllers';

function fixJustifyStart($dir) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    
    $count = 0;
    foreach ($iterator as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $content = file_get_contents($file->getPathname());
            
            // Replace <div class="flex items-center justify-center gap-2">
            // with <div class="flex items-center justify-start gap-2">
            if (strpos($content, 'justify-center') !== false && (strpos($content, '$editBtn') !== false || strpos($content, 'addColumn') !== false)) {
                $newContent = str_replace('justify-center', 'justify-start', $content);
                
                if ($newContent !== $content) {
                    file_put_contents($file->getPathname(), $newContent);
                    echo "Fixed justify in: " . $file->getPathname() . "\n";
                    $count++;
                }
            }
        }
    }
    echo "Total fixed: $count\n";
}

fixJustifyStart($dir);
