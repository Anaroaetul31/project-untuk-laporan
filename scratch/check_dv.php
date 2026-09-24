<?php
require 'vendor/autoload.php';
$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load('cohtohpdf/data-pegawai-20260924-120259.xlsx');
$sheet = $spreadsheet->getActiveSheet();
$dv = $sheet->getDataValidation('F6');
if ($dv) {
    echo "F6 Has Data Validation: " . $dv->getType() . PHP_EOL;
    echo "Formula1: " . $dv->getFormula1() . PHP_EOL;
} else {
    echo "No data validation on F6" . PHP_EOL;
}
$dvs = $sheet->getDataValidationCollection();
foreach ($dvs as $k => $v) {
    echo $k . " -> " . $v->getFormula1() . PHP_EOL;
}
