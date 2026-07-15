<?php
$dir = new RecursiveDirectoryIterator('C:/laragon/www/corp-fbt/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

foreach($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    // Replace border-b border-primary-50 dark:border-primary-800 or /50 inside <tr ...>
    // Just replace the class string directly.
    $newContent = preg_replace('/border-b\s+border-primary-50\s+dark:border-primary-800(?:\/50)?\s*/', '', $content);
    if ($newContent !== $content) {
        file_put_contents($path, $newContent);
        echo "Updated: $path\n";
    }
}
echo "Done.\n";
