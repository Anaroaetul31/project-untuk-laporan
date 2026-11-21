@extends('layouts.app')

@section('title', 'Detail Kebutuhan Barang')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white">Detail Kebutuhan Barang</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Informasi kebutuhan barang pelanggan</p>
        </div>
        <a href="{{ route('kebutuhan_barang.index') }}" class="px-4 py-2 text-sm font-medium text-primary-700 dark:text-primary-300 bg-primary-100 dark:bg-primary-700 hover:bg-primary-200 dark:hover:bg-primary-600 rounded-lg transition-colors inline-flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6 mb-6">
        <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4">Informasi Pelanggan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div>
                <span class="block text-xs uppercase tracking-wider text-primary-500 dark:text-primary-400">Kode Pelanggan</span>
                <span class="font-medium text-primary-900 dark:text-white">{{ $pelanggan->kode_pelanggan_corporate ?? '-' }}</span>
            </div>
            <div>
                <span class="block text-xs uppercase tracking-wider text-primary-500 dark:text-primary-400">Nama Pelanggan</span>
                <span class="font-medium text-primary-900 dark:text-white">{{ $pelanggan->nama_corporate }}</span>
            </div>
            <div>
                <span class="block text-xs uppercase tracking-wider text-primary-500 dark:text-primary-400">Kontak</span>
                <span class="font-medium text-primary-900 dark:text-white">{{ $pelanggan->kontak_corporate ?? '-' }}</span>
            </div>
            <div>
                <span class="block text-xs uppercase tracking-wider text-primary-500 dark:text-primary-400">Alamat</span>
                <span class="font-medium text-primary-900 dark:text-white">{{ $pelanggan->alamat_corporate ?? '-' }}</span>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white">Kebutuhan Barang</h2>
                <p class="text-sm text-primary-500 dark:text-primary-400">Berdasarkan data barang pelanggan saat ini</p>
            </div>
            <div class="flex items-center gap-2">
                @if ($allCukup)
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Stok Aman
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        Stok Kurang
                    </span>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs text-primary-500 uppercase bg-primary-50 dark:bg-primary-700/50 dark:text-primary-400">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode Barang</th>
                        <th class="px-4 py-3 text-left">Nama Barang</th>
                        <th class="px-4 py-3 text-center">Dibutuhkan</th>
                        <th class="px-4 py-3 text-center">Stok Tersedia</th>
                        <th class="px-4 py-3 text-center">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-100 dark:divide-primary-700">
                    @forelse($items as $item)
                    <tr class="hover:bg-primary-50/50 dark:hover:bg-primary-700/30 transition-colors">
                        <td class="px-4 py-3 font-mono text-xs text-primary-600 dark:text-primary-400">{{ $item->kode_barang }}</td>
                        <td class="px-4 py-3 font-medium text-primary-900 dark:text-white">{{ $item->nama_barang }}</td>
                        <td class="px-4 py-3 text-center font-semibold text-primary-900 dark:text-white">{{ $item->butuh }}</td>
                        <td class="px-4 py-3 text-center {{ $item->stok > 0 ? 'text-primary-900 dark:text-white' : 'text-red-500' }}">{{ $item->stok }}</td>
                        <td class="px-4 py-3 text-center">
                            @if ($item->cukup)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Aman</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">Kurang {{ abs($item->selisih) }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-primary-500 dark:text-primary-400">Tidak ada data barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            @if ($allSudahDialokasikan)
                <div class="w-full p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium text-emerald-700 dark:text-emerald-300">Semua barang telah dialokasikan untuk pelanggan ini.</span>
                </div>
            @elseif ($allCukup)
                <button onclick="alokasiSemua()" class="px-6 py-3 text-sm font-bold text-white bg-accent hover:bg-accent/90 rounded-xl shadow-md transition-all inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Setujui & Alokasikan
                </button>
            @else
                <button onclick="notifStokKurang()" class="px-6 py-3 text-sm font-bold text-white bg-red-500 hover:bg-red-600 rounded-xl shadow-md transition-all inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                    Setujui & Lanjutkan
                </button>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function alokasiSemua() {
        Swal.fire({
            title: 'Setujui Kebutuhan Barang?',
            html: 'Semua barang akan dialokasikan ke pelanggan <b>{{ $pelanggan->nama_corporate }}</b>. Stok akan berkurang sesuai kebutuhan.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (!result.isConfirmed) return;

            var items = @json($items);
            var promises = [];
            var errors = [];

            $.each(items, function(i, item) {
                if (!item.cukup) return;
                promises.push(
                    $.ajax({
                        url: '{{ route("kebutuhan_barang.alokasi") }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            barang_id: item.barang_id,
                            pelanggan_id: '{{ $pelanggan->id }}',
                            jumlah: item.butuh,
                        },
                        error: function(xhr) {
                            errors.push(item.nama_barang + ': ' + (xhr.responseJSON?.message || 'Gagal'));
                        }
                    })
                );
            });

            if (promises.length === 0) {
                Swal.fire({ icon: 'info', title: 'Tidak Ada', text: 'Tidak ada barang yang bisa dialokasikan.' });
                return;
            }

            $.when.apply($, promises).done(function() {
                if (errors.length > 0) {
                    Swal.fire({ icon: 'warning', title: 'Sebagian Berhasil', html: errors.join('<br>') });
                } else {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Semua barang berhasil dialokasikan.', timer: 1500, showConfirmButton: false })
                        .then(function() { window.location.href = '{{ route("kebutuhan_barang.index") }}'; });
                }
            }).fail(function() {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat alokasi.' });
            });
        });
    }

    function notifStokKurang() {
        var items = @json($items);
        var kurangHtml = '<div class="text-left text-sm mt-2 space-y-1">';
        $.each(items, function(i, item) {
            if (!item.cukup) {
                kurangHtml += '<div class="flex justify-between text-red-600"><span>' + item.nama_barang + '</span><span class="font-semibold">Kurang ' + Math.abs(item.selisih) + '</span></div>';
            }
        });
        kurangHtml += '</div>';

        Swal.fire({
            title: 'Stok Tidak Mencukupi',
            html: '<p class="text-sm text-primary-600">Beberapa barang tidak dapat dialokasikan karena stok kurang:</p>' + kurangHtml +
                   '<hr class="my-3"><p class="text-sm text-primary-500">Silakan lakukan pembelian untuk melengkapi kekurangan stok.</p>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f97316',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Buat Purchase Order',
            cancelButtonText: 'Kembali'
        }).then(function(result) {
            if (result.isConfirmed) {
                window.location.href = '{{ route("pre_purchase_order.create", ["pelanggan_id" => $pelanggan->id]) }}';
            }
        });
    }
</script>
@endpush
