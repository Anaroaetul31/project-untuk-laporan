<?php

function processDirectory($dir) {
    $files = glob($dir . '/*');
    foreach ($files as $file) {
        if (is_dir($file)) {
            processDirectory($file);
        } else if (pathinfo($file, PATHINFO_EXTENSION) == 'php') {
            $content = file_get_contents($file);
            if (strpos($content, 'class="flex flex-col sm:flex-row sm:items-center justify-between gap-4') !== false) {
                $content = str_replace(
                    'class="flex flex-col sm:flex-row sm:items-center justify-between gap-4',
                    'class="flex items-center justify-between gap-4',
                    $content
                );
                file_put_contents($file, $content);
                echo "Updated " . basename($file) . "\n";
            }
        }
    }
}

processDirectory(__DIR__ . '/resources/views');
echo "Done.\n";
