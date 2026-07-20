<?php

$file = __DIR__ . '/resources/views/proposal-teknis/edit.blade.php';
$content = file_get_contents($file);

// 1. Wrap form contents with fieldset
$content = str_replace(
    "@method('PUT')",
    "@method('PUT')\n        <fieldset @if(\$proposal->status == 'Approved') disabled @endif>",
    $content
);

// Close fieldset before the button div
$content = str_replace(
    '<div class="pt-6 border-t border-primary-100 dark:border-primary-800 flex justify-end gap-3">',
    "</fieldset>\n        <div class=\"pt-6 border-t border-primary-100 dark:border-primary-800 flex justify-end gap-3\">",
    $content
);

// 2. Hide the submit button if Approved
$content = str_replace(
    "@else\n                <button type=\"submit\"",
    "@elseif(\$proposal->status != 'Approved')\n                <button type=\"submit\"",
    $content
);

file_put_contents($file, $content);
echo "Updated edit.blade.php\n";
