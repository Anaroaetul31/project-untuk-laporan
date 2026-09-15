<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request)
    {
        return view('activity_log.index');
    }

    /**
     * Return activity logs data in JSON format for DataTables Server-Side.
     */
    public function getDataJson(Request $request)
    {
        try {
            $draw = intval($request->input('draw', 1));
            $start = max(0, intval($request->input('start', 0)));
            $length = intval($request->input('length', 15));
            if ($length <= 0) $length = 15;

            $searchParam = $request->input('search');
            $searchValue = '';
            if (is_array($searchParam) && isset($searchParam['value'])) {
                $searchValue = trim((string)$searchParam['value']);
            } elseif (is_string($searchParam)) {
                $searchValue = trim($searchParam);
            }

            if (!$searchValue && $request->filled('q') && is_string($request->input('q'))) {
                $searchValue = trim($request->input('q'));
            }

            $query = Activity::with(['causer', 'subject']);

            if ($searchValue !== '') {
                $query->where(function($q) use ($searchValue) {
                    $q->where('description', 'like', "%{$searchValue}%")
                      ->orWhere('subject_type', 'like', "%{$searchValue}%")
                      ->orWhere('properties', 'like', "%{$searchValue}%")
                      ->orWhere('attribute_changes', 'like', "%{$searchValue}%")
                      ->orWhere('event', 'like', "%{$searchValue}%")
                      ->orWhereHasMorph('causer', [\App\Models\User::class], function($qUser) use ($searchValue) {
                          $qUser->where('name', 'like', "%{$searchValue}%");
                      })
                      ->orWhereHasMorph('subject', [
                          \App\Models\TransaksiGudang::class,
                          \App\Models\PurchaseOrder::class,
                          \App\Models\FakturPemasok::class,
                          \App\Models\Barang::class,
                          \App\Models\Aset::class,
                          \App\Models\Gudang::class,
                          \App\Models\GudangBarang::class,
                      ], function($qSub, $type) use ($searchValue) {
                          if ($type === \App\Models\TransaksiGudang::class) {
                              $qSub->where('kode_transaksi', 'like', "%{$searchValue}%")
                                   ->orWhere('keterangan', 'like', "%{$searchValue}%")
                                   ->orWhereHas('gudang', fn($g) => $g->where('nama_gudang', 'like', "%{$searchValue}%"))
                                   ->orWhereHas('gudangTujuan', fn($g) => $g->where('nama_gudang', 'like', "%{$searchValue}%"))
                                   ->orWhereHas('detailItems.barang', fn($b) => $b->where('nama_barang', 'like', "%{$searchValue}%"))
                                   ->orWhereHas('userPenerima', fn($u) => $u->where('name', 'like', "%{$searchValue}%"));
                          } elseif ($type === \App\Models\PurchaseOrder::class) {
                              $qSub->where('kode_po', 'like', "%{$searchValue}%")
                                   ->orWhereHas('pemasok', fn($p) => $p->where('nama_pemasok', 'like', "%{$searchValue}%"))
                                   ->orWhereHas('gudang', fn($g) => $g->where('nama_gudang', 'like', "%{$searchValue}%"));
                          } elseif ($type === \App\Models\FakturPemasok::class) {
                              $qSub->where('kode_faktur', 'like', "%{$searchValue}%")
                                   ->orWhere('nomor_faktur_toko', 'like', "%{$searchValue}%")
                                   ->orWhereHas('gudang', fn($g) => $g->where('nama_gudang', 'like', "%{$searchValue}%"))
                                   ->orWhereHas('purchaseOrder.pemasok', fn($p) => $p->where('nama_pemasok', 'like', "%{$searchValue}%"));
                          } elseif ($type === \App\Models\Barang::class) {
                              $qSub->where('nama_barang', 'like', "%{$searchValue}%")
                                   ->orWhere('kode_barang', 'like', "%{$searchValue}%");
                          } elseif ($type === \App\Models\Aset::class) {
                              $qSub->where('nama_aset', 'like', "%{$searchValue}%")
                                   ->orWhere('kode_aset', 'like', "%{$searchValue}%")
                                   ->orWhere('qr_code', 'like', "%{$searchValue}%")
                                   ->orWhere('nama_pelanggan', 'like', "%{$searchValue}%");
                          } elseif ($type === \App\Models\Gudang::class) {
                              $qSub->where('nama_gudang', 'like', "%{$searchValue}%")
                                   ->orWhere('kode_gudang', 'like', "%{$searchValue}%");
                          } elseif ($type === \App\Models\GudangBarang::class) {
                              $qSub->whereHas('barang', fn($b) => $b->where('nama_barang', 'like', "%{$searchValue}%"))
                                   ->orWhereHas('gudang', fn($g) => $g->where('nama_gudang', 'like', "%{$searchValue}%"));
                          }
                      });
                });
            }

            $totalRecords = Activity::count();
            $totalFiltered = $query->count();

            $logs = $query->latest('id')->skip($start)->take($length)->get();

            $data = [];
            foreach ($logs as $log) {
                $data[] = $this->formatLogRow($log);
            }

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalFiltered,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'draw' => intval($request->input('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format a single log record into DataTables columns.
     */
    private function formatLogRow(Activity $log): array
    {
        $subject = $log->subject;
        $itemName = '';
        $nameKeys = ['nama', 'name', 'nama_barang', 'nama_pemasok', 'nama_gudang', 'nomor_po', 'no_faktur', 'nomor_transaksi', 'kode_barang', 'kode_po', 'kode_faktur', 'kode_transaksi'];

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

        if (empty($itemName) && class_basename($log->subject_type) === 'GudangBarang') {
            $bId = $logProps['old']['barang_id'] ?? $logProps['attributes']['barang_id'] ?? null;
            $gId = $logProps['old']['gudang_id'] ?? $logProps['attributes']['gudang_id'] ?? null;
            if ($bId) {
                $bName = \App\Models\Barang::find($bId)?->nama_barang ?? 'Barang';
                $gName = $gId ? \App\Models\Gudang::find($gId)?->nama_gudang : '';
                $itemName = $gName ? "$bName (di $gName)" : $bName;
            }
        }

        // Col 0: Waktu
        $tgl = $log->created_at ? $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') : '-';
        $jam = $log->created_at ? $log->created_at->timezone('Asia/Jakarta')->translatedFormat('H:i:s') : '-';
        $diff = $log->created_at ? $log->created_at->diffForHumans() : '';
        $col0 = '<div class="flex flex-col">'
              . '<span class="text-xs font-bold text-slate-900 dark:text-slate-100">' . e($tgl) . '</span>'
              . '<span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">' . e($jam) . ' (' . e($diff) . ')</span>'
              . '</div>';

        // Col 1: User
        if ($log->causer) {
            $initials = strtoupper(substr($log->causer->name ?? 'U', 0, 2));
            $userName = e($log->causer->name ?? 'User');
            $col1 = '<div class="flex items-center gap-2.5">'
                  . '<div class="w-7 h-7 rounded-full bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400 font-extrabold text-[10px] flex items-center justify-center border border-emerald-200 dark:border-emerald-800">' . $initials . '</div>'
                  . '<span class="text-xs font-bold text-slate-800 dark:text-slate-200">' . $userName . '</span>'
                  . '</div>';
        } else {
            $col1 = '<span class="text-xs font-bold text-slate-400 dark:text-slate-500 italic">Sistem (Otomatis)</span>';
        }

        // Col 2: Aksi
        $badgeClass = 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200/60 dark:border-slate-700';
        if ($log->event === 'created') $badgeClass = 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800';
        if ($log->event === 'updated') $badgeClass = 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-800';
        if ($log->event === 'deleted') $badgeClass = 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 border-rose-200 dark:border-rose-800';
        $col2 = '<span class="px-2.5 py-1 rounded-lg ' . $badgeClass . ' font-mono text-[10px] font-bold border shadow-2xs uppercase">'
              . e($log->event ?? 'N/A')
              . '</span>';

        // Col 3: Modul Data
        $rawModel = class_basename($log->subject_type);
        $humanModel = preg_replace('/(?<!^)([A-Z])/', ' $1', $rawModel);
        if ($rawModel === 'GudangBarang') $humanModel = 'Stok Gudang';
        elseif ($rawModel === 'User') $humanModel = 'Pengguna';

        $col3 = '<span class="text-xs font-bold text-indigo-700 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 px-2.5 py-1 rounded-md border border-indigo-100 dark:border-indigo-800 shadow-2xs inline-flex items-center gap-1">'
              . '<i class="fa-solid fa-cube text-[10px] opacity-70"></i> '
              . e($humanModel)
              . '</span>';

        // Col 4: Deskripsi
        $formattedSubject = $humanModel;
        if (!empty($itemName) && class_basename($log->subject_type) !== 'TransaksiGudang') {
            $formattedSubject .= " <span class='font-bold text-slate-800 dark:text-slate-200 italic'>\"" . e($itemName) . "\"</span>";
        }

        $customDescription = $log->description;
        if (strtolower($log->description) === 'created') {
            $customDescription = "Menambahkan data $formattedSubject baru";
        } elseif (strtolower($log->description) === 'updated') {
            $customDescription = "Mengubah data $formattedSubject";

            if (isset($logProps['attributes']) && is_iterable($logProps['attributes'])) {
                $keys = collect($logProps['attributes'])->keys()->toArray();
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
                                                $html .= '<a href="'.$url.'" target="_blank" class="inline-block relative group shrink-0"><img src="'.$url.'" class="h-10 w-10 object-cover rounded-md border border-slate-200 dark:border-slate-700 shadow-sm" alt="img" onerror="this.style.display=\'none\'" /><div class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center rounded-md transition-all"><i class="fa-solid fa-eye text-white text-[10px]"></i></div></a>';
                                            }
                                        }
                                        $html .= '</div>';
                                        return $html;
                                    } elseif (is_string($val) && $val !== 'Kosong') {
                                        $url = asset('storage/' . $val);
                                        return '<div class="flex"><a href="'.$url.'" target="_blank" class="inline-block relative group shrink-0"><img src="'.$url.'" class="h-10 w-10 object-cover rounded-md border border-slate-200 dark:border-slate-700 shadow-sm" alt="img" onerror="this.style.display=\'none\'" /><div class="absolute inset-0 bg-black/40 hidden group-hover:flex items-center justify-center rounded-md transition-all"><i class="fa-solid fa-eye text-white text-[10px]"></i></div></a></div>';
                                    }
                                }

                                if (is_array($val) || is_object($val)) return json_encode($val);
                                return htmlspecialchars((string)$val);
                            };

                            $formattedOld = $formatVal($oldVal);
                            $formattedNew = $formatVal($newVal);

                            if (!$isImageField && preg_match('/harga|biaya|total|nominal|bayar/i', $key)) {
                                if (is_numeric($oldVal)) $formattedOld = 'Rp ' . number_format((float)$oldVal, 0, ',', '.');
                                if (is_numeric($newVal)) $formattedNew = 'Rp ' . number_format((float)$newVal, 0, ',', '.');
                            }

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
                                } catch (\Exception $e) {}
                            }

                            $detailsHtml .= "<div class='flex items-start gap-1.5 leading-tight'>
                                <i class='fa-solid fa-pen-clip text-slate-300 dark:text-slate-600 w-3 mt-0.5 text-center'></i>
                                <div class='flex-1'><b class='dark:text-slate-300'>{$humanKey}:</b> ";

                            if ($isImageField && ($formattedOld !== 'Kosong' || $formattedNew !== 'Kosong')) {
                                $detailsHtml .= "<div class='flex items-center gap-2.5 mt-1.5 mb-1.5'>";
                                if ($formattedOld !== 'Kosong') {
                                    $detailsHtml .= "<div class='opacity-60 relative group'>
                                        <div class='absolute inset-0 bg-white/40 dark:bg-slate-900/40 z-10 pointer-events-none rounded-md'></div>
                                        <div class='absolute top-1/2 left-0 right-0 h-0.5 bg-rose-500/80 z-20 pointer-events-none -translate-y-1/2'></div>
                                        {$formattedOld}
                                    </div>";
                                } else {
                                    $detailsHtml .= "<span class='text-slate-400 dark:text-slate-500 italic'>Kosong</span>";
                                }
                                $detailsHtml .= "<i class='fa-solid fa-arrow-right-long text-[9px] text-slate-300 dark:text-slate-600'></i>";
                                if ($formattedNew !== 'Kosong') {
                                    $detailsHtml .= "<div>{$formattedNew}</div>";
                                } else {
                                    $detailsHtml .= "<span class='text-slate-400 dark:text-slate-500 italic'>Kosong</span>";
                                }
                                $detailsHtml .= "</div>";
                            } else {
                                $detailsHtml .= "<span class='line-through decoration-rose-400/60 opacity-60 text-rose-600 dark:text-rose-400'>{$formattedOld}</span> <i class='fa-solid fa-arrow-right-long mx-1 text-[9px] text-slate-300 dark:text-slate-600'></i> <b class='text-emerald-600 dark:text-emerald-400'>{$formattedNew}</b>";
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

        // Detail Transaksi Gudang
        if (class_basename($log->subject_type) === 'TransaksiGudang' && $log->subject) {
            $trx = $log->subject;
            $gudangName = $trx->gudang ? $trx->gudang->nama_gudang : 'Gudang';
            $qty = $trx->detailItems()->sum('jumlah') ?: 0;

            if (strtolower($log->description) === 'created') {
                if ($trx->jenis_transaksi === 'KELUAR') $customDescription = "Mencatat Pengeluaran Barang dari Gudang";
                elseif ($trx->jenis_transaksi === 'MASUK') $customDescription = "Mencatat Penerimaan Barang Masuk ke Gudang";
                elseif ($trx->jenis_transaksi === 'PINDAH') $customDescription = "Mencatat Pemindahan Barang Antar Gudang";
            }

            $extraHtml = "<div class='mt-2.5 flex flex-col gap-1.5 border-l-2 border-indigo-200 dark:border-indigo-800 pl-3 py-0.5'>";

            if ($trx->jenis_transaksi === 'KELUAR') {
                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-arrow-right-from-bracket text-rose-400 w-3 text-center mt-0.5'></i><span class='text-slate-500 dark:text-slate-400'>Dikeluarkan dari <b class='text-slate-700 dark:text-slate-300'>{$gudangName}</b></span></div>";
            } elseif ($trx->jenis_transaksi === 'MASUK') {
                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-arrow-right-to-bracket text-emerald-400 w-3 text-center mt-0.5'></i><span class='text-slate-500 dark:text-slate-400'>Dimasukkan ke <b class='text-slate-700 dark:text-slate-300'>{$gudangName}</b></span></div>";
            } elseif ($trx->jenis_transaksi === 'PINDAH') {
                $gudangTujuan = $trx->gudangTujuan ? $trx->gudangTujuan->nama_gudang : 'Tujuan';
                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-truck-fast text-blue-400 w-3 text-center mt-0.5'></i><span class='text-slate-500 dark:text-slate-400'>Asal <b class='text-slate-700 dark:text-slate-300'>{$gudangName}</b> <i class='fa-solid fa-arrow-right mx-1 opacity-50 text-[9px]'></i> Tujuan <b class='text-slate-700 dark:text-slate-300'>{$gudangTujuan}</b></span></div>";
            }

            $extraHtml .= "<div class='flex items-center gap-1.5 text-[10.5px]'><i class='fa-solid fa-box-open text-orange-400 w-3 text-center'></i><span class='text-slate-500 dark:text-slate-400'>Total <b class='text-slate-700 dark:text-slate-300'>{$qty}</b> item barang</span></div>";

            $details = $trx->detailItems()->with('barang')->take(3)->get();
            $totalUniqueItems = $trx->detailItems()->count();

            if ($details->isNotEmpty()) {
                $extraHtml .= "<div class='flex flex-col gap-1 mt-0.5 mb-1'>";
                foreach ($details as $detail) {
                    $namaBarang = $detail->barang ? $detail->barang->nama_barang : 'Barang tidak diketahui';
                    $extraHtml .= "<div class='text-[10px] text-slate-500 dark:text-slate-400 flex items-center gap-1.5 ml-4'>
                        <div class='w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600'></div>
                        <b class='text-slate-700 dark:text-slate-300'>{$detail->jumlah}</b> x " . e($namaBarang) . "
                    </div>";
                }
                if ($totalUniqueItems > 3) {
                    $sisa = $totalUniqueItems - 3;
                    $extraHtml .= "<div class='text-[9px] text-slate-400 dark:text-slate-500 italic ml-4'>+ {$sisa} barang lainnya...</div>";
                }
                $extraHtml .= "</div>";
            }

            if ($trx->jenis_transaksi === 'KELUAR') {
                $riwayatAsets = \App\Models\RiwayatAset::with('aset')
                    ->where('keterangan', 'like', '%' . $trx->kode_transaksi . '%')
                    ->get();

                if ($riwayatAsets->isNotEmpty()) {
                    $extraHtml .= "<div class='flex flex-col gap-1 mt-1.5 mb-1.5'>";
                    $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-solid fa-qrcode text-indigo-400 w-3 text-center mt-0.5'></i><span class='text-slate-500 dark:text-slate-400 font-bold'>Daftar QR Code Aset:</span></div>";
                    $extraHtml .= "<div class='flex flex-wrap gap-1.5 ml-4 mt-0.5'>";
                    $count = 0;
                    foreach ($riwayatAsets as $ra) {
                        if ($ra->aset) {
                            if ($count < 15) {
                                $extraHtml .= "<span class='px-1.5 py-0.5 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800 rounded text-[9.5px] font-mono font-semibold shadow-sm'>" . e($ra->aset->qr_code) . "</span>";
                            }
                            $count++;
                        }
                    }
                    if ($count > 15) {
                        $sisaQr = $count - 15;
                        $extraHtml .= "<span class='px-1.5 py-0.5 bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 rounded text-[9.5px] italic shadow-sm'>+{$sisaQr} lainnya</span>";
                    }
                    $extraHtml .= "</div></div>";
                }
            }

            if ($trx->keterangan) {
                $extraHtml .= "<div class='flex items-start gap-1.5 text-[10.5px] leading-tight'><i class='fa-regular fa-comment-dots text-slate-400 dark:text-slate-500 w-3 text-center mt-0.5'></i><span class='text-slate-500 dark:text-slate-400 italic'>\"" . e($trx->keterangan) . "\"</span></div>";
            }

            $extraHtml .= "</div>";
            $customDescription .= $extraHtml;
        }

        $col4 = '<div class="text-xs text-slate-600 dark:text-slate-300 font-medium leading-relaxed block max-w-sm">' . $customDescription . '</div>';

        return [
            $col0,
            $col1,
            $col2,
            $col3,
            $col4
        ];
    }
}
