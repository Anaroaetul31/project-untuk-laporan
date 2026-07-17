<?php

$files = [
    'resources/views/data_master/sub-kategori-tiket/index.blade.php' => ['tableId' => 'subKategoriTable', 'name' => 'sub kategori tiket'],
    'resources/views/data_master/service/index.blade.php' => ['tableId' => 'serviceTable', 'name' => 'service'],
    'resources/views/data_master/prioritas-tiket/index.blade.php' => ['tableId' => 'prioritasTable', 'name' => 'prioritas tiket'],
    'resources/views/data_master/pajak/index.blade.php' => ['tableId' => 'pajakTable', 'name' => 'pajak'],
    'resources/views/data_master/kategori-tiket/index.blade.php' => ['tableId' => 'kategoriTable', 'name' => 'kategori tiket'],
    'resources/views/data_master/flag/index.blade.php' => ['tableId' => 'flagTable', 'name' => 'flag']
];

foreach ($files as $path => $info) {
    $fullPath = 'c:/laragon/www/corp-fbt/' . $path;
    if (!file_exists($fullPath)) continue;
    
    $content = file_get_contents($fullPath);
    
    // Find the URL logic
    // form.action = `/data-master/prioritas-tiket/${id}`;
    preg_match('/form\.action\s*=\s*`([^`]+)`/', $content, $matches);
    $url = $matches[1] ?? '`/data-master/'.$info['name'].'/${id}`';
    
    $search = <<<JS
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `$url`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
JS;

    $replace = <<<JS
                $.ajax({
                    url: `$url`,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                        $('#{$info['tableId']}').DataTable().ajax.reload();
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'success', title: response.message });
                        }
                    },
                    error: function(xhr) {
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'error', title: 'Gagal menghapus data {$info['name']}!' });
                        }
                    }
                });
JS;

    $content = str_replace($search, $replace, $content);
    file_put_contents($fullPath, $content);
    echo "Fixed: $path\n";
}
