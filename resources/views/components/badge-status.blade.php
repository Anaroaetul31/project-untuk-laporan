@props([
    'status' => 'optimal'
])

@php
    $key = strtolower(trim($status));
    
    $config = match(true) {
        in_array($key, ['optimal', 'selesai', 'lunas', 'masuk', 'aktif', 'sukses', 'diterima']) => [
            'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dot' => 'bg-emerald-500',
            'label' => in_array($key, ['selesai', 'diterima']) ? ($status === 'diterima' ? 'Sudah Diterima' : ucfirst($status)) : ucfirst($status)
        ],
        in_array($key, ['menunggu_pembayaran', 'menunggu_bayar', 'menunggu_pembayaran_invoice']) => [
            'class' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'dot' => 'bg-amber-500 animate-pulse',
            'label' => 'Menunggu Pembayaran'
        ],
        in_array($key, ['menunggu_barang', 'menunggu_barang_diterima', 'menunggu_diterima']) => [
            'class' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'dot' => 'bg-amber-500 animate-pulse',
            'label' => 'Menunggu Barang Diterima'
        ],
        in_array($key, ['menunggu_supplier', 'disiapkan_toko']) => [
            'class' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'dot' => 'bg-amber-500 animate-pulse',
            'label' => 'Menunggu Supplier'
        ],
        in_array($key, ['stok menipis', 'stok_menipis', 'warning', 'perhatian']) => [
            'class' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'dot' => 'bg-amber-500 animate-pulse',
            'label' => in_array($key, ['stok_menipis', 'stok menipis']) ? 'Stok Menipis' : ucfirst($status)
        ],
        in_array($key, ['kritis', 'bahaya', 'batal', 'dibatalkan', 'rusak', 'critical', 'stok_habis', 'stok habis', 'habis']) => [
            'class' => 'bg-rose-50 text-rose-700 border-rose-200/80',
            'dot' => 'bg-rose-500 animate-pulse',
            'label' => in_array($key, ['stok_habis', 'stok habis', 'habis', 'kritis']) ? 'Stok Habis' : ($status === 'dibatalkan' ? 'Dibatalkan' : ucfirst($status))
        ],
        in_array($key, ['menunggu', 'menunggu_proses', 'draft', 'keluar', 'sedang']) => [
            'class' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'dot' => 'bg-amber-500 animate-pulse',
            'label' => $status === 'menunggu_proses' ? 'Draft' : ($status === 'menunggu' ? 'Menunggu Pembayaran' : ucfirst($status))
        ],
        default => [
            'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dot' => 'bg-emerald-500',
            'label' => ucfirst($status)
        ],
    };
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold border shadow-2xs transition-all {{ $config['class'] }}">
    <span class="relative flex h-2 w-2">
        <span class="w-2 h-2 rounded-full {{ $config['dot'] }}"></span>
    </span>
    {{ $config['label'] }}
</span>

