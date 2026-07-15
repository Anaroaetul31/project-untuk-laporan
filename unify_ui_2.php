<?php

$modules = [
    'satuan' => ['title' => 'Master Satuan', 'desc' => 'Kelola data master satuan untuk berbagai layanan.', 'btn' => 'Tambah Satuan', 'headers' => ['Nama Satuan']],
    'service' => ['title' => 'Master Layanan', 'desc' => 'Kelola data layanan/service.', 'btn' => 'Tambah Layanan', 'headers' => ['Nama Layanan', 'Harga Dasar', 'PPN', 'Satuan', 'Colocation']],
    'rekening' => ['title' => 'Master Rekening', 'desc' => 'Kelola data rekening bank.', 'btn' => 'Tambah Rekening', 'headers' => ['Nama Bank', 'Atas Nama', 'No. Rekening']],
    'pajak' => ['title' => 'Master Pajak', 'desc' => 'Kelola data persentase pajak.', 'btn' => 'Tambah Pajak', 'headers' => ['Nama Pajak', 'Nilai (%)']],
    'ont' => ['title' => 'Master ONT', 'desc' => 'Kelola data perangkat ONT.', 'btn' => 'Tambah ONT', 'headers' => ['Nama Perangkat ONT']],
    'flag' => ['title' => 'Master Flag', 'desc' => 'Kelola data status flag.', 'btn' => 'Tambah Flag', 'headers' => ['Nama Flag', 'Warna']],
    'vendor' => ['title' => 'Master Vendor', 'desc' => 'Kelola data mitra vendor.', 'btn' => 'Tambah Vendor', 'headers' => ['Nama Vendor', 'Kategori', 'No Telepon', 'Alamat']],
    'kategori-tiket' => ['title' => 'Kategori Tiket', 'desc' => 'Kelola kategori tiket pelanggan.', 'btn' => 'Tambah Kategori', 'headers' => ['Nama Kategori']],
    'sub-kategori-tiket' => ['title' => 'Sub Kategori Tiket', 'desc' => 'Kelola sub-kategori tiket.', 'btn' => 'Tambah Sub Kategori', 'headers' => ['Kategori Induk', 'Nama Sub Kategori']],
    'prioritas-tiket' => ['title' => 'Prioritas Tiket', 'desc' => 'Kelola level prioritas tiket.', 'btn' => 'Tambah Prioritas', 'headers' => ['Nama Prioritas', 'Warna']]
];

foreach ($modules as $mod => $data) {
    $path = __DIR__ . '/resources/views/' . $mod . '/index.blade.php';
    if (!file_exists($path)) continue;
    
    $content = file_get_contents($path);
    
    // Extract table ID
    preg_match('/<table id="([^"]+)"/', $content, $matches);
    $tableId = $matches[1] ?? ($mod . 'Table');
    
    // Replace the entire top section (Header + Button)
    $headerHtml = '<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">' . $data['title'] . '</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">' . $data['desc'] . '</p>
        </div>
        
        <a href="{{ route(\'data-master.' . $mod . '.create\') }}" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            ' . $data['btn'] . '
        </a>
    </div>';

    // Replace the entire table section
    $tableHtml = '<div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="' . $tableId . '" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>';
                        
    foreach ($data['headers'] as $h) {
        $tableHtml .= "\n" . '                        <th class="py-4 px-4">' . $h . '</th>';
    }
    
    $tableHtml .= "\n" . '                        <th class="py-4 px-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                </tbody>
            </table>
        </div>
    </div>';
    
    // Replace content inside <div class="flex flex-col gap-6"> ... </div>
    // First, find the boundaries
    if (preg_match('/<div class="flex flex-col gap-6">(.*?)<\/div>\s*@endsection/is', $content, $matches)) {
        $newContentSection = "\n    " . $headerHtml . "\n\n    " . $tableHtml . "\n";
        $content = preg_replace('/<div class="flex flex-col gap-6">.*?<\/div>\s*@endsection/is', '<div class="flex flex-col gap-6">' . $newContentSection . '</div>' . "\n" . '@endsection', $content);
    }
    
    file_put_contents($path, $content);
    echo "Updated index for $mod\n";
}

echo "Done.\n";
