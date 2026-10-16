<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Kerja & Kalender - {{ $now->locale('id')->translatedFormat('F Y') }} - PT Akses Digital Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            }
            @page {
                size: A4 landscape;
                margin: 8mm 10mm;
            }
            .print-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-6 px-4 sm:px-8">

    <!-- Top Action Bar (Hanya tampil di browser, otomatis hilang saat cetak/PDF) -->
    <div class="no-print max-w-7xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('kalender', ['year' => $now->year, 'month' => $now->month]) }}" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-sm font-bold text-slate-800">Pratinjau Dokumen Jadwal & Kalender Resmi</h1>
                <p class="text-xs text-slate-500">Format standar A4 Landscape untuk arsip, cetak fisik, atau simpan ke PDF.</p>
            </div>
        </div>
        <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
            <button onclick="window.print()" class="w-full sm:w-auto flex items-center justify-center space-x-2 bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-900/20 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen Cetak (Format A4 Landscape) -->
    <div class="print-card max-w-7xl mx-auto bg-white p-6 sm:p-8 rounded-2xl shadow-md border border-slate-200 print:border-none print:shadow-none print:p-0">
        
        <!-- KOP SURAT / HEADER RESMI -->
        <div class="border-b-2 border-slate-900 pb-4 mb-5 flex items-center justify-between">
            <div class="flex items-center space-x-3.5">
                <div class="w-12 h-12 bg-gradient-to-tr from-[#11763e] to-emerald-400 rounded-xl flex items-center justify-center text-white font-extrabold text-xl shadow-xs">
                    ADN
                </div>
                <div>
                    <h2 class="text-lg font-black text-slate-900 tracking-tight leading-tight uppercase">PT AKSES DIGITAL NUSANTARA</h2>
                    <p class="text-xs text-slate-500 font-medium">Divisi Sumber Daya Manusia & Operasional Kantor</p>
                    <p class="text-[10px] text-slate-400">Sistem Presensi, Cuti & Jadwal Kerja Karyawan</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block px-3 py-1 bg-emerald-50 text-emerald-800 text-[11px] font-extrabold rounded-lg border border-emerald-200 uppercase tracking-wider mb-1">
                    DOKUMEN RESMI
                </span>
                <div class="text-sm font-bold text-slate-900">KALENDER JADWAL KERJA</div>
                <div class="text-xs font-semibold text-emerald-700 uppercase">{{ $now->locale('id')->translatedFormat('F Y') }}</div>
            </div>
        </div>

        <!-- KALENDER GRID (A4 LANDSCAPE FRIENDLY) -->
        <div class="border border-slate-300 rounded-xl overflow-hidden mb-5">
            <!-- Header Hari -->
            <div class="grid grid-cols-7 bg-slate-100 border-b border-slate-300 text-center font-bold text-[10px] tracking-wider uppercase py-2">
                <div class="text-rose-600">MINGGU</div>
                <div class="text-slate-700">SENIN</div>
                <div class="text-slate-700">SELASA</div>
                <div class="text-slate-700">RABU</div>
                <div class="text-slate-700">KAMIS</div>
                <div class="text-slate-700">JUMAT</div>
                <div class="text-rose-600">SABTU</div>
            </div>

            <!-- Tanggal Grid -->
            <div class="grid grid-cols-7 bg-slate-300 gap-px">
                @foreach($calendar as $day)
                @php
                    $isCurMonth = $day['is_current_month'];
                    $isWeekend = in_array($day['date']->dayOfWeek, [0, 6]);
                    $cellBg = $isCurMonth ? ($isWeekend ? 'bg-slate-50/70' : 'bg-white') : 'bg-slate-100/60 text-slate-400';
                @endphp
                <div class="{{ $cellBg }} p-2 min-h-[92px] flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-extrabold text-xs {{ $isCurMonth ? ($isWeekend ? 'text-rose-600' : 'text-slate-900') : 'text-slate-400' }}">
                            {{ $day['date']->format('j') }}
                        </span>
                        @if($day['is_today'])
                            <span class="text-[8px] font-bold px-1.5 py-0.2 bg-emerald-600 text-white rounded uppercase tracking-wider">Hari Ini</span>
                        @endif
                    </div>

                    <!-- Agenda / Events List -->
                    <div class="space-y-1 overflow-hidden">
                        {{-- Libur Resmi --}}
                        @foreach($day['holidays'] as $h)
                        @if($h->shift_name !== 'Akhir Pekan')
                        <div class="bg-rose-50 border border-rose-200 text-rose-700 text-[9px] font-bold px-1.5 py-0.5 rounded leading-tight truncate" title="{{ $h->shift_name }}">
                            🏖️ {{ $h->shift_name }}
                        </div>
                        @endif
                        @endforeach

                        {{-- Agenda Kantor --}}
                        @foreach($day['agendas'] as $a)
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-[9px] font-bold px-1.5 py-0.5 rounded leading-tight truncate" title="{{ $a->judul }}">
                            📌 {{ $a->judul }}
                        </div>
                        @endforeach

                        {{-- Pegawai Cuti / Sakit --}}
                        @foreach($day['leaves'] as $l)
                        @php
                            $empName = $l->employee->full_name ?? ($l->employee->nama ?? 'Staf');
                            $badgeClass = match($l->jenis_cuti) {
                                'sakit' => 'bg-amber-50 border-amber-200 text-amber-800',
                                default => 'bg-sky-50 border-sky-200 text-sky-800',
                            };
                            $badgeIcon = match($l->jenis_cuti) {
                                'sakit' => '💊',
                                default => '🌴',
                            };
                        @endphp
                        <div class="{{ $badgeClass }} border text-[9px] font-semibold px-1.5 py-0.5 rounded leading-tight truncate" title="{{ $empName }} - {{ $l->jenis_label }}">
                            {{ $badgeIcon }} {{ $empName }}
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- RINGKASAN BAWAH / REKAPITULASI CUTI & IZIN BULAN INI -->
        <div class="border border-slate-200 rounded-xl p-4 bg-slate-50 mb-3">
            <div class="font-bold text-slate-800 text-xs mb-2.5 flex items-center justify-between">
                <span class="flex items-center">
                    <span class="w-2 h-2 rounded-full bg-emerald-600 mr-2"></span>
                    Rekapitulasi Izin & Cuti Pegawai ({{ $now->locale('id')->translatedFormat('F Y') }})
                </span>
                <span class="text-[10px] text-slate-500 font-semibold bg-white px-2 py-0.5 rounded-md border border-slate-200">
                    Total: {{ $rekapBulan->count() }} Pengajuan Disetujui
                </span>
            </div>

            @if($rekapBulan->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-[11px]">
                @foreach($rekapBulan as $r)
                <div class="flex items-center justify-between bg-white px-3 py-2 rounded-lg border border-slate-200">
                    <div>
                        <div class="font-bold text-slate-800">{{ $r->employee->full_name ?? ($r->employee->nama ?? 'Staf') }}</div>
                        <div class="text-[10px] text-slate-500">{{ $r->employee->department ?? 'Staf Internal' }}</div>
                    </div>
                    <div class="text-right flex items-center space-x-2">
                        <span class="text-slate-600 text-[10px]">{{ \Carbon\Carbon::parse($r->tanggal_mulai)->locale('id')->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($r->tanggal_selesai)->locale('id')->translatedFormat('d M Y') }} ({{ $r->jumlah_hari }} hari)</span>
                        <span class="font-bold text-[9px] px-2 py-0.5 rounded-full {{ $r->jenis_cuti == 'sakit' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                            {{ $r->jenis_label }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-slate-500 italic py-1">Tidak ada staf yang mengambil cuti atau izin pada periode bulan ini.</p>
            @endif
        </div>

        <!-- FOOTER: KETERANGAN TANGGAL DICETAK -->
        <div class="flex items-center justify-between text-[10px] text-slate-400 border-t border-slate-200 pt-3">
            <span>Sistem HRIS Presensi & Jadwal Kerja • PT Akses Digital Nusantara</span>
            <span>Dicetak pada: <strong>{{ now()->locale('id')->translatedFormat('l, d F Y - H:i') }} WIB</strong></span>
        </div>

    </div>

</body>
</html>
