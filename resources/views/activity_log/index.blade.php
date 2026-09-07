@extends('layouts.app')

@section('title', 'Log Aktivitas - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Log Aktivitas Sistem" 
    subtitle="Pantau seluruh riwayat aktivitas penambahan, perubahan, dan penghapusan data di dalam sistem.">
</x-page-header>

<!-- Table Card Component (Full Width Master Table Card) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden">
    <!-- Search Bar Section -->
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Riwayat Aktivitas</h3>
        </div>

        <form action="{{ route('activity_log.index') }}" method="GET" class="relative w-full sm:w-72">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama barang, modul, aksi..." class="w-full h-9 pl-9 pr-3 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 transition-all shadow-2xs">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </div>
            @if(!empty($search))
                <a href="{{ route('activity_log.index') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500 transition-colors">
                    <i class="fa-solid fa-circle-xmark text-xs"></i>
                </a>
            @endif
        </form>
    </div>

    <x-table :headers="['WAKTU (KAPAN)', 'USER (SIAPA)', 'AKSI', 'MODUL DATA (APA)', 'DESKRIPSI']">
        @forelse($logs as $log)
            @php
                $subject = $log->subject;
                $itemName = '';
                $nameKeys = ['nama', 'name', 'nama_barang', 'nama_pemasok', 'nama_gudang', 'nomor_po', 'no_faktur', 'nomor_transaksi', 'kode_barang'];
                
                if ($subject) {
                    if (class_basename($subject) === 'GudangBarang') {
                        $namaBarang = method_exists($subject, 'barang') && $subject->barang ? $subject->barang->nama_barang : 'Barang';
                        $namaGudang = method_exists($subject, 'gudang') && $subject->gudang ? $subject->gudang->nama_gudang : '';
                        $itemName = $namaGudang ? "$namaBarang (di $namaGudang)" : $namaBarang;
                    } else {
                        if (empty($itemName) && method_exists($subject, 'barang') && $subject->barang) {
                            $itemName = $subject->barang->nama_barang ?? '';
                        }
                        if (empty($itemName) && method_exists($subject, 'pemasok') && $subject->pemasok) {
                            $itemName = $subject->pemasok->nama_pemasok ?? '';
                        }
                        if (empty($itemName) && method_exists($subject, 'gudang') && $subject->gudang) {
                            $itemName = $subject->gudang->nama_gudang ?? '';
                        }
                        
                        if (empty($itemName)) {
                            foreach ($nameKeys as $k) {
                                if (!empty($subject->{$k})) {
                                    $itemName = $subject->{$k};
                                    break;
                                }
                            }
                        }
                    }
                }
                
                $logProps = (is_countable($log->attribute_changes) ? count($log->attribute_changes) : 0) > 0 ? $log->attribute_changes : $log->properties;
                
                if (empty($itemName) && isset($logProps['attributes'])) {
                    foreach ($nameKeys as $k) {
                        if (!empty($logProps['attributes'][$k])) {
                            $itemName = $logProps['attributes'][$k];
                            break;
                        }
                    }
                }
                
                if (empty($itemName) && isset($logProps['old'])) {
                    foreach ($nameKeys as $k) {
                        if (!empty($logProps['old'][$k])) {
                            $itemName = $logProps['old'][$k];
                            break;
                        }
                    }
                }

                // Fallback khusus untuk GudangBarang yang dihapus (subject null)
                if (empty($itemName) && class_basename($log->subject_type) === 'GudangBarang') {
                    $bId = $logProps['old']['barang_id'] ?? $logProps['attributes']['barang_id'] ?? null;
                    $gId = $logProps['old']['gudang_id'] ?? $logProps['attributes']['gudang_id'] ?? null;
                    if ($bId) {
                        $bName = \App\Models\Barang::find($bId)?->nama_barang ?? 'Barang';
                        $gName = $gId ? \App\Models\Gudang::find($gId)?->nama_gudang : '';
                        $itemName = $gName ? "$bName (di $gName)" : $bName;
                    }
                }
            @endphp
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-slate-900">{{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}</span>
                        <span class="text-[11px] font-medium text-slate-500">{{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('H:i:s') }} ({{ $log->created_at->diffForHumans() }})</span>
                    </div>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($log->causer)
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 font-extrabold text-[10px] flex items-center justify-center border border-emerald-200">
                                {{ strtoupper(substr($log->causer->name, 0, 2)) }}
                            </div>
                            <span class="text-xs font-bold text-slate-800">{{ $log->causer->name }}</span>
                        </div>
                    @else
                        <span class="text-xs font-bold text-slate-400 italic">Sistem (Otomatis)</span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @php
                        $badgeClass = 'bg-slate-100 text-slate-600 border-slate-200/60';
                        if ($log->event === 'created') $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        if ($log->event === 'updated') $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200';
                        if ($log->event === 'deleted') $badgeClass = 'bg-rose-50 text-rose-700 border-rose-200';
                    @endphp
                    <span class="px-2.5 py-1 rounded-lg {{ $badgeClass }} font-mono text-[10px] font-bold border shadow-2xs uppercase">
                        {{ $log->event ?? 'N/A' }}
                    </span>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @php
                        $rawModel = class_basename($log->subject_type);
                        $humanModel = preg_replace('/(?<!^)([A-Z])/', ' $1', $rawModel);
                        
                        // Custom friendly names for specific models
                        if ($rawModel === 'GudangBarang') $humanModel = 'Stok Gudang';
                        elseif ($rawModel === 'User') $humanModel = 'Pengguna';
                    @endphp
                    <span class="text-xs font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-md border border-indigo-100 shadow-2xs inline-flex items-center gap-1">
                        <i class="fa-solid fa-cube text-[10px] opacity-70"></i>
                        {{ $humanModel }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    @php
                        $customDescription = $log->description;
                        
                        $formattedSubject = $humanModel; // Menggunakan nama ramah manusia (Stok Gudang, bukan GudangBarang)
                        if (!empty($itemName) && class_basename($log->subject_type) !== 'TransaksiGudang') {
                            $formattedSubject .= " <span class='font-bold text-slate-800 italic'>\"{$itemName}\"</span>";
                        }

                        if (strtolower($log->description) === 'created') {
                            $customDescription = "Menambahkan data $formattedSubject baru";
                        } elseif (strtolower($log->description) === 'updated') {
                            $customDescription = "Mengubah data $formattedSubject";
                            
                            // Ekstrak atribut yang diubah untuk memperjelas log
                            if (isset($logProps['attributes']) && is_iterable($logProps['attributes'])) {
                                $keys = collect($logProps['attributes'])->keys()->toArray();
                                // Abaikan field sistem
                                $keys = array_diff($keys, ['updated_at', 'created_at', 'deleted_at', 'tanggal_cetak_qr', 'tanggal_pemasangan', 'password', 'remember_token']);
                                
                                if (!empty($keys)) {
                                    $isCetakQr = in_array('is_qr_printed', $keys) && count($keys) <= 3;
                                    
                                    if ($isCetakQr && !empty($logProps['attributes']['is_qr_printed'])) {
                                        $customDescription = "Mencetak label QR Code untuk $formattedSubject";
                                    } else {
                                        $detailsHtml = "<div class='mt-2 flex flex-col gap-1.5 text-[10.5px] text-slate-500'>";
                                        foreach ($keys as $key) {
                                            $humanKey = ucwords(str_replace('_', ' ', $key));
                                            $oldVal = $logProps['old'][$key] ?? '-';
                                            $newVal = $logProps['attributes'][$key] ?? '-';
                                            
                                            $isImageField = preg_match('/foto|gambar|image|file|path/i', $key);
                                            
                                            $formatVal = function($val) use ($isImageField) {
                                                if ($val === '' || $val === null) return 'Kosong';
                                                
                                                if ($isImageField) {
                                                    // Jika string JSON, decode dulu
                                                    if (is_string($val) && (str_starts_with(trim($val), '[') || str_starts_with(trim($val), '{'))) {
                                                        $decoded = json_decode($val, true);
                                                        if (json_last_error() === JSON_ERROR_NONE) $val = $decoded;
                                                    }
                                                    
                                                    if (is_array($val)) {
                                                        if (empty($val)) return 'Kosong';
                                                        $html = '<div class="flex gap-1.5 flex-wrap">';
                                                        foreach($val as $path) {
                                                            if (is_string($path)) {
                                                                $url = asset('storage/' . $path);
                                                                $html .= '<a href="'.$url.'" target="_blank" class="inline-block relative group shrink-0"><img src="'.$url.'" class="h-10 w-10 object-cover rounded-md border border-slate-200 shadow-sm" alt="img" onerror="this.style.display=\'none\'" /><div class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center rounded-md transition-all"><i class="fa-solid fa-eye text-white text-[10px]"></i></div></a>';
                                                            }
                                                        }
                                                        $html .= '</div>';
                                                        return $html;
                                                    } elseif (is_string($val) && $val !== 'Kosong') {
                                                        $url = asset('storage/' . $val);
                                                        return '<div class="flex"><a href="'.$url.'" target="_blank" class="inline-block relative group shrink-0"><img src="'.$url.'" class="h-10 w-10 object-cover rounded-md border border-slate-200 shadow-sm" alt="img" onerror="this.style.display=\'none\'" /><div class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center rounded-md transition-all"><i class="fa-solid fa-eye text-white text-[10px]"></i></div></a></div>';
                                                    }
                                                }
                                                
                                                if (is_array($val) || is_object($val)) return json_encode($val);
                                                return htmlspecialchars((string)$val);
                                            };
                                            
                                            $formattedOld = $formatVal($oldVal);
                                            $formattedNew = $formatVal($newVal);
                                            
                                            // Format currency if needed
                                            if (!$isImageField && preg_match('/harga|biaya|total|nominal|bayar/i', $key)) {
                                                if (is_numeric($oldVal)) $formattedOld = 'Rp ' . number_format((float)$oldVal, 0, ',', '.');
                                                if (is_numeric($newVal)) $formattedNew = 'Rp ' . number_format((float)$newVal, 0, ',', '.');
                                            }

                                            // Format date if needed
                                            if (!$isImageField && preg_match('/tanggal|waktu|date|time/i', $key)) {
                                                try {
                                                    if ($oldVal !== '-' && $oldVal !== 'Kosong' && strtotime($oldVal)) {
                                                        $parsedOld = \Carbon\Carbon::parse($oldVal)->timezone('Asia/Jakarta');
                                                        $formattedOld = $parsedOld->format('H:i:s') === '00:00:00' ? $parsedOld->translatedFormat('d M Y') : $parsedOld->translatedFormat('d M Y, H:i');
                                                    }
                                                    if ($newVal !== '-' && $newVal !== 'Kosong' && strtotime($newVal)) {
                                                        $parsedNew = \Carbon\Carbon::parse($newVal)->timezone('Asia/Jakarta');
                                                        $formattedNew = $parsedNew->format('H:i:s') === '00:00:00' ? $parsedNew->translatedFormat('d M Y') : $parsedNew->translatedFormat('d M Y, H:i');
                                                    }
                                                } catch (\Exception $e) {
                                                    // ignore format errors
                                                }
                                            }
                                        
                                            $detailsHtml .= "<div class='flex items-start gap-1.5 leading-tight'>
                                                <i class='fa-solid fa-pen-clip text-slate-300 w-3 mt-0.5 text-center'></i>
                                                <div class='flex-1'><b>{$humanKey}:</b> ";
                                                
                                            if ($isImageField && ($formattedOld !== 'Kosong' || $formattedNew !== 'Kosong')) {
                                                $detailsHtml .= "<div class='flex items-center gap-2.5 mt-1.5 mb-1.5'>";
                                                if ($formattedOld !== 'Kosong') {
                                                    $detailsHtml .= "<div class='opacity-60 relative group'>
                                                        <div class='absolute inset-0 bg-white/40 z-10 pointer-events-none rounded-md'></div>
                                                        <div class='absolute top-1/2 left-0 right-0 h-0.5 bg-rose-500/80 z-20 pointer-events-none -translate-y-1/2'></div>
                                                        {$formattedOld}
                                                    </div>";
                                                } else {
                                                    $detailsHtml .= "<span class='text-slate-400 italic'>Kosong</span>";
                                                }
                                                
                                                $detailsHtml .= "<i class='fa-solid fa-arrow-right-long text-[9px] text-slate-300'></i>";
                                                
                                                if ($formattedNew !== 'Kosong') {
                                                    $detailsHtml .= "<div>{$formattedNew}</div>";
                                                } else {
                                                    $detailsHtml .= "<span class='text-slate-400 italic'>Kosong</span>";
                                                }
                                                $detailsHtml .= "</div>";
                                            } else {
                                                $detailsHtml .= "<span class='line-through decoration-rose-400/60 opacity-60 text-rose-600'>{$formattedOld}</span> <i class='fa-solid fa-arrow-right-long mx-1 text-[9px] text-slate-300'></i> <b class='text-emerald-600'>{$formattedNew}</b>";
                                            }
                                            
                                            $detailsHtml .= "</div></div>";
                                        }
                                        $detailsHtml .= "</div>";
                                        $customDescription .= $detailsHtml;
                                    }
                                }
                            }
                        } elseif (strtolower($log->description) === 'deleted') {
                            $customDescription = "Menghapus data $formattedSubject";
                        }

                        // Menambahkan detail tambahan khusus untuk Transaksi Gudang
                        if (class_basename($log->subject_type) === 'TransaksiGudang' && $log->subject) {
                            $trx = $log->subject;
                            $gudangName = $trx->gudang ? $trx->gudang->nama_gudang : 'Gudang';
                            $qty = $trx->detailItems()->sum('jumlah') ?: 0;
                            
                            // Re-write main description for ultimate clarity
                            if (strtolower($log->description) === 'created') {
                                if ($trx->jenis_transaksi === 'KELUAR') $customDescription = "Mencatat Pengeluaran Barang dari Gudang";
                                elseif ($trx->jenis_transaksi === 'MASUK') $customDescription = "Mencatat Penerimaan Barang Masuk ke Gudang";
                                elseif ($trx->jenis_transaksi === 'PINDAH') $customDescription = "Mencatat Pemindahan Barang Antar Gudang";
                            }
                            
                            $extraHtml = "<div class='mt-2.5 flex flex-col gap-1.5 border-l-2 border-indigo-200 pl-3 py-0.5'>";
                            
                            if ($trx->jenis_transaksi === 'KELUAR') {
                                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-arrow-right-from-bracket text-rose-400 w-3 text-center mt-0.5'></i><span class='text-slate-500'>Dikeluarkan dari <b class='text-slate-700'>{$gudangName}</b></span></div>";
                            } elseif ($trx->jenis_transaksi === 'MASUK') {
                                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-arrow-right-to-bracket text-emerald-400 w-3 text-center mt-0.5'></i><span class='text-slate-500'>Dimasukkan ke <b class='text-slate-700'>{$gudangName}</b></span></div>";
                            } elseif ($trx->jenis_transaksi === 'PINDAH') {
                                $gudangTujuan = $trx->gudangTujuan ? $trx->gudangTujuan->nama_gudang : 'Tujuan';
                                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-truck-fast text-blue-400 w-3 text-center mt-0.5'></i><span class='text-slate-500'>Asal <b class='text-slate-700'>{$gudangName}</b> <i class='fa-solid fa-arrow-right mx-1 opacity-50 text-[9px]'></i> Tujuan <b class='text-slate-700'>{$gudangTujuan}</b></span></div>";
                            }
                            
                            $extraHtml .= "<div class='flex items-center gap-1.5 text-[10.5px]'><i class='fa-solid fa-box-open text-orange-400 w-3 text-center'></i><span class='text-slate-500'>Total <b class='text-slate-700'>{$qty}</b> item barang</span></div>";
                            
                            // Ambil list nama barang (maks 3)
                            $details = $trx->detailItems()->with('barang')->take(3)->get();
                            $totalUniqueItems = $trx->detailItems()->count();
                            
                            if ($details->isNotEmpty()) {
                                $extraHtml .= "<div class='flex flex-col gap-1 mt-0.5 mb-1'>";
                                foreach ($details as $detail) {
                                    $namaBarang = $detail->barang ? $detail->barang->nama_barang : 'Barang tidak diketahui';
                                    $extraHtml .= "<div class='text-[10px] text-slate-500 flex items-center gap-1.5 ml-4'>
                                        <div class='w-1 h-1 rounded-full bg-slate-300'></div>
                                        <b class='text-slate-700'>{$detail->jumlah}</b> x {$namaBarang}
                                    </div>";
                                }
                                if ($totalUniqueItems > 3) {
                                    $sisa = $totalUniqueItems - 3;
                                    $extraHtml .= "<div class='text-[9px] text-slate-400 italic ml-4'>+ {$sisa} barang lainnya...</div>";
                                }
                                $extraHtml .= "</div>";
                            }
                            
                            // Tambahan Khusus: Tampilkan QR Code Aset yang dikeluarkan
                            if ($trx->jenis_transaksi === 'KELUAR') {
                                $riwayatAsets = \App\Models\RiwayatAset::with('aset')
                                    ->where('keterangan', 'like', '%' . $trx->kode_transaksi . '%')
                                    ->get();
                                
                                if ($riwayatAsets->isNotEmpty()) {
                                    $extraHtml .= "<div class='flex flex-col gap-1 mt-1.5 mb-1.5'>";
                                    $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-qrcode text-indigo-400 w-3 text-center mt-0.5'></i><span class='text-slate-500 font-bold'>Daftar QR Code Aset:</span></div>";
                                    $extraHtml .= "<div class='flex flex-wrap gap-1.5 ml-4 mt-0.5'>";
                                    $count = 0;
                                    foreach ($riwayatAsets as $ra) {
                                        if ($ra->aset) {
                                            if ($count < 15) {
                                                $extraHtml .= "<span class='px-1.5 py-0.5 bg-indigo-50 text-indigo-600 border border-indigo-200 rounded text-[9.5px] font-mono font-semibold shadow-sm'>{$ra->aset->qr_code}</span>";
                                            }
                                            $count++;
                                        }
                                    }
                                    if ($count > 15) {
                                        $sisaQr = $count - 15;
                                        $extraHtml .= "<span class='px-1.5 py-0.5 bg-slate-50 text-slate-500 border border-slate-200 rounded text-[9.5px] italic shadow-sm'>+{$sisaQr} lainnya</span>";
                                    }
                                    $extraHtml .= "</div></div>";
                                }
                            }
                            
                            if ($trx->keterangan) {
                                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-regular fa-comment-dots text-slate-400 w-3 text-center mt-0.5'></i><span class='text-slate-500 italic'>\"{$trx->keterangan}\"</span></div>";
                            }
                            
                            $extraHtml .= "</div>";
                            
                            $customDescription .= $extraHtml;
                        }
                    @endphp
                    <div class="text-xs text-slate-600 font-medium leading-relaxed block max-w-sm">{!! $customDescription !!}</div>
                </td>

            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                    <div class="max-w-xs mx-auto text-center space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-400 border border-slate-200 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Riwayat Aktivitas</h4>
                        <p class="text-xs text-slate-500">Log aktivitas akan otomatis terisi saat ada perubahan data di sistem.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>
    
    @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
