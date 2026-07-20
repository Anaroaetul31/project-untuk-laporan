<?php

$file = __DIR__ . '/resources/views/proposal-teknis/pdf-pelanggan.blade.php';
$content = file_get_contents($file);

// Extract the two columns
$startPattern = '<table class="signature-container">';
$endPattern = '    </table>';

$startPos = strpos($content, $startPattern);
$endPos = strpos($content, $endPattern, $startPos) + strlen($endPattern);

$tableContent = substr($content, $startPos, $endPos - $startPos);

// The table content has two <td class="signature-col">. Let's swap them.
// We'll use a regex or string manipulation.
$tdParts = explode('<td class="signature-col">', $tableContent);

// $tdParts[0] is `<table class="signature-container">\n        <tr>\n            `
// $tdParts[1] is the first column content up to `</td>\n            `
// $tdParts[2] is the second column content up to `</td>\n        </tr>\n    </table>`

if (count($tdParts) === 3) {
    // We want to reconstruct it as $tdParts[0] . '<td class="signature-col">' . $tdParts[2] (but adjusted) . '<td class="signature-col">' . $tdParts[1]
    
    // Clean up $tdParts[1]
    $col1 = $tdParts[1];
    $col1EndPos = strrpos($col1, '</td>');
    $col1Inside = substr($col1, 0, $col1EndPos);
    $col1Tail = substr($col1, $col1EndPos + 5); // "\n            "
    
    // Clean up $tdParts[2]
    $col2 = $tdParts[2];
    $col2EndPos = strrpos($col2, '</td>');
    $col2Inside = substr($col2, 0, $col2EndPos);
    $col2Tail = substr($col2, $col2EndPos + 5); // "\n        </tr>\n    </table>"
    
    // Swap
    $newTableContent = $tdParts[0] . '<td class="signature-col">' . $col2Inside . '</td>' . $col1Tail . '<td class="signature-col">' . $col1Inside . '</td>' . $col2Tail;
    
    $newContent = str_replace($tableContent, $newTableContent, $content);
    file_put_contents($file, $newContent);
    echo "Swapped columns successfully.\n";
} else {
    echo "Error: Could not parse columns correctly.\n";
}
