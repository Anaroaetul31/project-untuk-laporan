<?php
$files = glob('resources/views/**/**/*.blade.php');
$map = [
    'maxWidth="sm:max-w-sm"'  => 'maxWidth="420px"',
    'maxWidth="sm:max-w-md"'  => 'maxWidth="480px"',
    'maxWidth="sm:max-w-lg"'  => 'maxWidth="560px"',
    'maxWidth="sm:max-w-xl"'  => 'maxWidth="640px"',
    'maxWidth="sm:max-w-2xl"' => 'maxWidth="720px"',
];
foreach ($files as $f) {
    $c = file_get_contents($f);
    $new = str_replace(array_keys($map), array_values($map), $c);
    if ($new !== $c) {
        file_put_contents($f, $new);
        echo "Updated: $f\n";
    }
}
echo "Done\n";
