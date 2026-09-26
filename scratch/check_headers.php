<?php
require 'vendor/autoload.php';
$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load('cohtohpdf/data-pegawai-20260924-120259.xlsx');
$sheet = $spreadsheet->getActiveSheet();
for($i='A'; $i!=='M'; $i++) {
    echo $i . ': ' . $sheet->getCell($i.'5')->getValue() . PHP_EOL;
}
