<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;
use PhpOffice\PhpSpreadsheet\IOFactory;

$spreadsheet = IOFactory::load('cohtohpdf/data-pegawai-20260924-120259.xlsx');
$sheet = $spreadsheet->getActiveSheet();
$highestRow = $sheet->getHighestDataRow();

for ($row = 6; $row <= $highestRow; $row++) {
    $email = $sheet->getCell('E' . $row)->getValue();
    $roleName = $sheet->getCell('F' . $row)->getValue();
    
    if ($email && $roleName && $roleName !== '-') {
        $user = User::where('email', $email)->first();
        if ($user) {
            $role = Role::firstOrCreate(['name' => trim($roleName)]);
            $user->syncRoles([$role->name]);
            echo "Updated $email with role $role->name\n";
        }
    }
}
echo "Done fixing roles.\n";
