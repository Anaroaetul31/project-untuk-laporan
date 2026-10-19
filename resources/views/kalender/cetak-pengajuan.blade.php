<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengajuan Cuti & Izin Bulan {{ $now->locale('id')->translatedFormat('F Y') }} - PT Akses Digital Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            @page {
                size: A4 portrait;
                margin: 10mm 12mm;
            }
            .print-card {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            .page-break-avoid {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-6 px-4 sm:px-8">

    <!-- Top Action Bar (Hanya tampil di browser, otomatis hilang saat cetak/PDF) -->
    <div class="no-print max-w-4xl mx-auto mb-5 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('kalender', ['year' => $now->year, 'month' => $now->month]) }}" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-sm font-bold text-slate-800">Cetak Daftar Cuti & Izin Bulan {{ $now->locale('id')->translatedFormat('F Y') }}</h1>
                <p class="text-xs text-slate-500">Siap dicetak atau disimpan sebagai PDF.</p>
            </div>
        </div>
        <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
            <button onclick="window.print()" class="w-full sm:w-auto flex items-center justify-center space-x-2 bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-900/20 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen Cetak (Format A4 Portrait) -->
    <div class="print-card max-w-4xl mx-auto bg-white p-8 sm:p-10 rounded-2xl shadow-md border border-slate-200">
        
        <!-- KOP SURAT RESMI -->
        <div class="border-b-2 border-slate-800 pb-4 mb-5 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('logo.jpeg') }}" alt="Akses Digital" class="h-11 w-auto object-contain shrink-0">
                <div class="border-l border-slate-300 pl-3.5">
                    <h2 class="text-base font-black text-slate-900 tracking-tight leading-tight uppercase">PT AKSES DIGITAL NUSANTARA</h2>
                    <p class="text-xs text-slate-600 font-semibold">Divisi HRD & Operasional</p>
                    <p class="text-[10px] text-slate-400">Data Pengajuan Cuti & Izin Karyawan</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-black rounded border border-emerald-300 uppercase tracking-wider mb-1">
                    CUTI & IZIN
                </span>
                <div class="text-sm font-black text-slate-900 uppercase">DAFTAR PENGAJUAN</div>
                <div class="text-xs font-bold text-emerald-700 uppercase">{{ $now->locale('id')->translatedFormat('F Y') }}</div>
            </div>
        </div>

        <!-- STATISTIK RINGKAS PENGAJUAN -->
        <div class="grid grid-cols-3 gap-3 mb-5 text-center page-break-avoid">
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                <div class="text-[10px] font-bold text-slate-500 uppercase">Total Pengajuan</div>
                <div class="text-xl font-black text-slate-800 mt-0.5">{{ $pengajuanList->count() }}</div>
                <div class="text-[9px] text-slate-400">Berkas Terdata</div>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3">
                <div class="text-[10px] font-bold text-emerald-700 uppercase">Disetujui</div>
                <div class="text-xl font-black text-emerald-700 mt-0.5">{{ $pengajuanList->where('status', 'disetujui')->count() }}</div>
                <div class="text-[9px] text-emerald-600">Sudah Disetujui</div>
            </div>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3">
                <div class="text-[10px] font-bold text-slate-500 uppercase">Menunggu / Ditolak</div>
                <div class="text-xl font-black text-slate-700 mt-0.5">{{ $pengajuanList->where('status', '!=', 'disetujui')->count() }}</div>
                <div class="text-[9px] text-slate-400">Belum Selesai</div>
            </div>
        </div>

        <!-- TABEL RINCIAN BERKAS PENGAJUAN -->
        <table class="w-full border-collapse border border-slate-300 mb-5 text-xs table-fixed">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-300 text-left font-bold text-[10px] uppercase text-slate-700 tracking-wider">
                    <th class="py-2.5 px-3 border-r border-slate-300 w-8 text-center">No</th>
                    <th class="py-2.5 px-3 border-r border-slate-300 w-44">Nama Karyawan</th>
                    <th class="py-2.5 px-3 border-r border-slate-300 w-28">Jenis Cuti / Izin</th>
                    <th class="py-2.5 px-3 border-r border-slate-300 w-36">Tanggal</th>
                    <th class="py-2.5 px-3 border-r border-slate-300 w-16 text-center">Lama</th>
                    <th class="py-2.5 px-3 border-r border-slate-300">Alasan</th>
                    <th class="py-2.5 px-3 w-24 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($pengajuanList as $index => $p)
                @php
                    $isDisetujui = ($p->status === 'disetujui');
                    $isDitolak = ($p->status === 'ditolak');
                    $statusBadge = $isDisetujui ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : ($isDitolak ? 'bg-rose-100 text-rose-800 border-rose-300' : 'bg-amber-100 text-amber-800 border-amber-300');
                    $statusLabel = match($p->status) {
                        'disetujui' => 'Disetujui',
                        'ditolak'   => 'Ditolak',
                        default     => 'Menunggu',
                    };
                @endphp
                <tr class="hover:bg-slate-50/50">
                    <td class="py-2 px-3 border-r border-slate-200 text-center font-bold text-slate-500">{{ $index + 1 }}</td>
                    <td class="py-2 px-3 border-r border-slate-200">
                        <div class="font-bold text-slate-900 leading-tight">{{ $p->employee->full_name ?? ($p->employee->nama ?? 'Staf') }}</div>
                        <div class="text-[10px] text-slate-500 font-medium">{{ $p->employee->department ?? 'Staf Internal' }} • NIP: {{ $p->employee->nip ?? '-' }}</div>
                    </td>
                    <td class="py-2 px-3 border-r border-slate-200 font-semibold text-slate-800">
                        {{ $p->jenis_label }}
                    </td>
                    <td class="py-2 px-3 border-r border-slate-200 text-slate-700 text-[11px]">
                        {{ \Carbon\Carbon::parse($p->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }}
                        @if($p->tanggal_mulai != $p->tanggal_selesai)
                            <br><span class="text-slate-400">s/d</span> {{ \Carbon\Carbon::parse($p->tanggal_selesai)->locale('id')->translatedFormat('d M Y') }}
                        @endif
                    </td>
                    <td class="py-2 px-3 border-r border-slate-200 text-center font-bold text-slate-800">
                        {{ $p->jumlah_hari }} hr
                    </td>
                    <td class="py-2 px-3 border-r border-slate-200 text-slate-600 text-[11px] leading-relaxed">
                        {{ $p->alasan ?? '-' }}
                        @if(!empty($p->delegation))
                            <div class="text-[10px] text-slate-400 mt-0.5">Delegasi: {{ $p->delegation }}</div>
                        @endif
                    </td>
                    <td class="py-2 px-3 text-center">
                        <span class="inline-block px-2 py-0.5 rounded text-[9px] font-bold border {{ $statusBadge }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-slate-400 italic">
                        Belum ada pengajuan cuti atau izin pada bulan ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- FOOTER: KETERANGAN TANGGAL DICETAK & OTENTIKASI SISTEM -->
        <div class="flex items-center justify-between text-[10px] text-slate-500 border-t border-slate-200 pt-3 page-break-avoid">
            <span>Sistem Absensi PT Akses Digital Nusantara</span>
            <span>Dicetak pada: <strong class="text-slate-700">{{ now()->locale('id')->translatedFormat('l, d F Y - H:i') }} WIB</strong></span>
        </div>

    </div>

</body>
</html>
