<?php

function fixModals($dir) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file == '.' || $file == '..') continue;
        $path = $dir . '/' . $file;
        if (is_dir($path)) {
            fixModals($path);
        } else if (substr($path, -10) === '.blade.php') {
            $content = file_get_contents($path);
            
            $replacements = [
                'maxWidth="sm:max-w-sm"' => 'maxWidth="400px"',
                "maxWidth='sm:max-w-sm'" => 'maxWidth="400px"',
                
                'maxWidth="sm:max-w-md"' => 'maxWidth="450px"',
                "maxWidth='sm:max-w-md'" => 'maxWidth="450px"',
                
                'maxWidth="sm:max-w-lg"' => 'maxWidth="500px"',
                "maxWidth='sm:max-w-lg'" => 'maxWidth="500px"',
                
                'maxWidth="sm:max-w-xl"' => 'maxWidth="600px"',
                "maxWidth='sm:max-w-xl'" => 'maxWidth="600px"',
                
                'maxWidth="sm:max-w-2xl"' => 'maxWidth="680px"',
                "maxWidth='sm:max-w-2xl'" => 'maxWidth="680px"',
            ];
            
            $newContent = strtr($content, $replacements);
            
            if ($newContent !== $content) {
                file_put_contents($path, $newContent);
                echo "Fixed modals in: $path\n";
            }
        }
    }
}

fixModals(__DIR__ . '/resources/views');
echo "Done.\n";
