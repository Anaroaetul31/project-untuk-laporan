<?php
$dir = new RecursiveDirectoryIterator('C:/laragon/www/corp-fbt/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

foreach($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    // Replace divide-y divide-primary-50 dark:divide-primary-800/60
    $newContent = str_replace('divide-y divide-primary-50 dark:divide-primary-800/60', '', $content);
    // also without /60 if there is any
    $newContent = str_replace('divide-y divide-primary-50 dark:divide-primary-800', '', $newContent);
    // clean up any extra spaces
    $newContent = str_replace('class="text-[14px] text-primary-700 dark:text-primary-300  "', 'class="text-[14px] text-primary-700 dark:text-primary-300"', $newContent);
    $newContent = str_replace('class="text-[14px] text-primary-700 dark:text-primary-300 "', 'class="text-[14px] text-primary-700 dark:text-primary-300"', $newContent);
    
    if ($newContent !== $content) {
        file_put_contents($path, $newContent);
        echo "Updated: $path\n";
    }
}
echo "Done.\n";
