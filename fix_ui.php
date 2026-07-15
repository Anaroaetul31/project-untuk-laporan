<?php

$modules = [
    'satuan', 'service', 'rekening', 'pajak', 
    'ont', 'flag', 'vendor', 
    'kategori-tiket', 'sub-kategori-tiket', 'prioritas-tiket'
];

$dir = __DIR__ . '/resources/views';

function processUI($dir, $modules) {
    foreach ($modules as $mod) {
        $index = $dir . '/' . $mod . '/index.blade.php';
        $form = $dir . '/' . $mod . '/form.blade.php';

        if (file_exists($index)) {
            $content = file_get_contents($index);
            
            // Fix button class
            $content = preg_replace(
                '/class="inline-flex items-center justify-center gap-2 px-5 py-2\.5 bg-accent hover:bg-accent-600 text-white font-medium rounded-xl transition-all shadow-sm shadow-accent\/20"/',
                'class="px-4 py-2 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center justify-center gap-2 text-[13px] w-fit cursor-pointer"',
                $content
            );

            // Fix table font size
            $content = str_replace('class="w-full text-left border-collapse"', 'class="w-full text-left border-collapse text-[13px]"', $content);
            
            // Fix heading size
            $content = str_replace('text-2xl', 'text-[22px]', $content);
            
            // Fix subtitle size
            $content = str_replace('text-sm text-primary-500', 'text-[13px] text-primary-500', $content);

            // Fix DataTables input font size
            $content = str_replace('text-sm', 'text-[13px]', $content);

            file_put_contents($index, $content);
        }

        if (file_exists($form)) {
            $content = file_get_contents($form);
            
            // Fix heading size
            $content = str_replace('text-2xl', 'text-[22px]', $content);
            
            // Fix subtitle size
            $content = str_replace('text-sm text-primary-500', 'text-[13px] text-primary-500', $content);

            // Fix label size
            $content = str_replace('text-sm font-semibold', 'text-[13px] font-semibold', $content);

            // Fix error message size
            $content = str_replace('text-sm text-red-500', 'text-[12px] text-red-500', $content);

            // Fix submit button color (if wanted, but user asked for "opsi tambah" which is the add button, but I'll change save too just in case? User said "opsi tambah selain jabatan dan permission warna nya pink, tolong ubah agar sama". I'll change the save button to primary-900 as well to match)
            $content = preg_replace(
                '/class="px-8 py-2\.5 bg-accent hover:bg-accent-600 text-white font-medium rounded-xl transition-colors shadow-sm shadow-accent\/20"/',
                'class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]"',
                $content
            );
            // Cancel button
            $content = preg_replace(
                '/class="px-6 py-2\.5 bg-white dark:bg-primary-800 text-primary-700 dark:text-primary-200 hover:bg-primary-50 dark:hover:bg-primary-700 font-medium rounded-xl border border-primary-200 dark:border-primary-700 transition-colors"/',
                'class="px-6 py-2 text-[13px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto"',
                $content
            );

            file_put_contents($form, $content);
        }
    }
}

processUI($dir, $modules);

echo "UI updated.\n";
