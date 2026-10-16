<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kerja & Kalender - {{ $now->locale('id')->translatedFormat('F Y') }} - PT Akses Digital Nusantara</title>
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
                size: A4 landscape;
                margin: 6mm 8mm;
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
    <div class="no-print max-w-[1240px] mx-auto mb-5 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('kalender', ['year' => $now->year, 'month' => $now->month]) }}" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-sm font-bold text-slate-800">Pratinjau Dokumen Jadwal & Kalender Resmi</h1>
                <p class="text-xs text-slate-500">Format A4 Landscape optimal: font jelas, terbaca sempurna, dan siap cetak/simpan PDF.</p>
            </div>
        </div>
        <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
            <button onclick="window.print()" class="w-full sm:w-auto flex items-center justify-center space-x-2 bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-900/20 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen Cetak (Format A4 Landscape Standar) -->
    <div class="print-card max-w-[1240px] mx-auto bg-white p-7 sm:p-9 rounded-2xl shadow-md border border-slate-200">
        
        <!-- KOP SURAT RESMI -->
        <div class="border-b-2 border-slate-800 pb-3.5 mb-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('logo.jpeg') }}" alt="Akses Digital" class="h-10 sm:h-12 w-auto object-contain shrink-0">
                <div class="border-l border-slate-300 pl-3.5">
                    <h2 class="text-base sm:text-lg font-black text-slate-900 tracking-tight leading-tight uppercase">PT AKSES DIGITAL NUSANTARA</h2>
                    <p class="text-xs text-slate-600 font-semibold">Divisi Sumber Daya Manusia & Operasional Kantor</p>
                    <p class="text-[10px] text-slate-400">Sistem Presensi, Penjadwalan Kerja & Cuti Karyawan</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-black rounded border border-emerald-300 uppercase tracking-wider mb-1">
                    DOKUMEN RESMI JADWAL KERJA
                </span>
                <div class="text-base font-black text-slate-900 uppercase tracking-tight">BULAN {{ $now->locale('id')->translatedFormat('F Y') }}</div>
            </div>
        </div>

        <!-- KALENDER TABEL (TERBACA JELAS & RAPI PADA KERTAS CETAK) -->
        <table class="w-full border-collapse border border-slate-300 mb-4 page-break-avoid table-fixed">
            <thead>
                <tr class="bg-slate-100 border-b border-slate-300 text-center font-bold text-[11px] uppercase tracking-wider">
                    <th class="py-2.5 px-2 border-r border-slate-300 text-rose-600 w-[14.28%]">Minggu</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-slate-700 w-[14.28%]">Senin</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-slate-700 w-[14.28%]">Selasa</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-slate-700 w-[14.28%]">Rabu</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-slate-700 w-[14.28%]">Kamis</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-slate-700 w-[14.28%]">Jumat</th>
                    <th class="py-2.5 px-2 text-rose-600 w-[14.28%]">Sabtu</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $chunks = array_chunk($calendar, 7);
                @endphp
                @foreach($chunks as $week)
                <tr class="border-b border-slate-300">
                    @foreach($week as $day)
                    @php
                        $isCurMonth = $day['is_current_month'];
                        $isWeekend = in_array($day['date']->dayOfWeek, [0, 6]);
                        $cellBg = $isCurMonth ? ($isWeekend ? 'bg-slate-50/70' : 'bg-white') : 'bg-slate-100/50 text-slate-400';
                    @endphp
                    <td class="{{ $cellBg }} p-2 border-r border-slate-300 align-top h-[86px] transition-colors last:border-r-0">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="font-black text-xs {{ $isCurMonth ? ($isWeekend ? 'text-rose-600' : 'text-slate-900') : 'text-slate-400' }}">
                                {{ $day['date']->format('j') }}
                            </span>
                            @if($day['is_today'])
                                <span class="text-[8px] font-black px-1.5 py-0.2 bg-emerald-600 text-white rounded uppercase tracking-wider">Hari Ini</span>
                            @endif
                        </div>

                        <!-- Daftar Acara / Jadwal / Izin pada Tanggal Ini -->
                        <div class="space-y-1">
                            {{-- Libur Resmi --}}
                            @foreach($day['holidays'] as $h)
                            @if($h->shift_name !== 'Akhir Pekan')
                            <div class="bg-rose-100 border border-rose-300 text-rose-800 text-[10px] font-bold px-1.5 py-0.5 rounded leading-tight flex items-center">
                                <svg class="w-3 h-3 mr-1 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="truncate">{{ $h->shift_name }}</span>
                            </div>
                            @endif
                            @endforeach

                            {{-- Agenda Kantor --}}
                            @foreach($day['agendas'] as $a)
                            <div class="bg-emerald-100 border border-emerald-300 text-emerald-900 text-[10px] font-bold px-1.5 py-0.5 rounded leading-tight flex items-center">
                                <svg class="w-3 h-3 mr-1 text-emerald-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="truncate">{{ $a->judul }}</span>
                            </div>
                            @endforeach

                            {{-- Pegawai Cuti / Izin Sakit --}}
                            @foreach($day['leaves'] as $l)
                            @php
                                $empName = $l->employee->full_name ?? ($l->employee->nama ?? 'Staf');
                                $isSakit = ($l->jenis_cuti === 'sakit');
                                $boxClass = $isSakit ? 'bg-amber-100 border-amber-300 text-amber-900' : 'bg-sky-100 border-sky-300 text-sky-900';
                            @endphp
                            <div class="{{ $boxClass }} border text-[10px] font-bold px-1.5 py-0.5 rounded leading-tight flex items-center">
                                @if($isSakit)
                                    <svg class="w-3 h-3 mr-1 text-amber-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                @else
                                    <svg class="w-3 h-3 mr-1 text-sky-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                @endif
                                <span class="truncate">{{ $empName }} ({{ $l->jenis_label }})</span>
                            </div>
                            @endforeach
                        </div>
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- RINGKASAN BAWAH: REKAPITULASI DETAIL CUTI & IZIN BULAN INI -->
        <div class="border border-slate-300 rounded-xl p-3.5 bg-slate-50 mb-3 page-break-avoid">
            <div class="font-black text-slate-800 text-xs mb-2 flex items-center justify-between">
                <span class="flex items-center">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 mr-2 shrink-0"></span>
                    DAFTAR REKAPITULASI CUTI, IZIN & KETIDAKHADIRAN ({{ strtoupper($now->locale('id')->translatedFormat('F Y')) }})
                </span>
                <span class="text-[10px] text-slate-600 font-bold bg-white px-2 py-0.5 rounded border border-slate-300">
                    Total: {{ $rekapBulan->count() }} Pengajuan Disetujui
                </span>
            </div>

            @if($rekapBulan->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                @foreach($rekapBulan as $r)
                @php
                    $isSakit = ($r->jenis_cuti === 'sakit');
                    $badgeBadge = $isSakit ? 'bg-amber-100 text-amber-800 border-amber-300' : 'bg-emerald-100 text-emerald-800 border-emerald-300';
                @endphp
                <div class="flex items-center justify-between bg-white px-3 py-1.5 rounded-lg border border-slate-200">
                    <div>
                        <div class="font-bold text-slate-900">{{ $r->employee->full_name ?? ($r->employee->nama ?? 'Staf') }}</div>
                        <div class="text-[10px] text-slate-500 font-medium">{{ $r->employee->department ?? 'Staf Internal' }} • NIP: {{ $r->employee->nip ?? '-' }}</div>
                    </div>
                    <div class="text-right flex items-center space-x-2">
                        <span class="text-slate-600 text-[10px] font-semibold">
                            {{ \Carbon\Carbon::parse($r->tanggal_mulai)->locale('id')->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($r->tanggal_selesai)->locale('id')->translatedFormat('d M Y') }} ({{ $r->jumlah_hari }} hari)
                        </span>
                        <span class="font-bold text-[9px] px-2 py-0.5 rounded border {{ $badgeBadge }}">
                            {{ $r->jenis_label }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-slate-500 italic py-1">Tidak ada karyawan yang mengambil cuti atau izin sakit pada periode bulan ini.</p>
            @endif
        </div>

        <!-- FOOTER: KETERANGAN TANGGAL DICETAK & OTENTIKASI SISTEM -->
        <div class="flex items-center justify-between text-[10px] text-slate-500 border-t border-slate-200 pt-2.5 page-break-avoid">
            <span>Sistem HRIS & Presensi Terpadu • PT Akses Digital Nusantara</span>
            <span>Dicetak pada: <strong class="text-slate-700">{{ now()->locale('id')->translatedFormat('l, d F Y - H:i') }} WIB</strong></span>
        </div>

    </div>

</body>
</html>
