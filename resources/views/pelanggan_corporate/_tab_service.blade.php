<div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
    @if($pelanggan_services->isEmpty())
    <p class="text-[13px] text-primary-400 text-center py-6">Belum ada service yang dipilih.</p>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-left text-[13px]">
            <thead class="text-primary-400 dark:text-primary-500 uppercase tracking-wider text-[11px] font-bold border-b border-primary-100 dark:border-primary-800">
                <tr>
                    <th class="py-3 px-3">Nama Service</th>
                    <th class="py-3 px-3">Deskripsi / Site</th>
                    <th class="py-3 px-3">Vendor</th>
                    <th class="py-3 px-3">Harga</th>
                    <th class="py-3 px-3">Satuan</th>
                    <th class="py-3 px-3">Pembayaran</th>
                    <th class="py-3 px-3">Pajak</th>
                    <th class="py-3 px-3">Colocation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-primary-50 dark:divide-primary-800/60">
                @foreach($pelanggan_services as $srv)
                <tr>
                    <td class="py-3 px-3 font-semibold text-primary-900 dark:text-white">{{ optional($srv->service)->nama_service ?? '-' }}</td>
                    <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->deskripsi ?? '-' }}</td>
                    <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->vendor ?? '-' }}</td>
                    <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->harga ? 'Rp ' . number_format($srv->harga, 0, ',', '.') : '-' }}</td>
                    <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ $srv->unit ?? optional(optional($srv->service)->satuan)->nama_satuan ?? '-' }}</td>
                    <td class="py-3 px-3 text-primary-700 dark:text-primary-300">{{ ['bulanan' => 'Bulanan', 'tahunan' => 'Tahunan', 'one_time_payment' => 'One Time Payment'][$srv->pembayaran] ?? ucfirst($srv->pembayaran ?? '-') }}</td>
                    <td class="py-3 px-3">
                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md {{ $srv->ppn ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' }}">{{ $srv->ppn ? 'Ya' : 'Tidak' }}</span>
                    </td>
                    <td class="py-3 px-3">
                        <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md {{ $srv->colocation ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' }}">{{ $srv->colocation ? 'Ya' : 'Tidak' }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
