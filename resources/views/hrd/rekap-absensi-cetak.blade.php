<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Presensi - PT Akses Digital Nusantara</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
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
                size: A4 portrait;
                margin: 15mm 10mm;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 sm:px-6">

    <!-- Top Action Bar (Hanya tampil di layar, tersembunyi saat cetak/PDF) -->
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('hrd.rekap-absensi') }}" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-sm font-bold text-slate-800">Pratinjau Dokumen Cetak / PDF</h1>
                <p class="text-xs text-slate-400">Siap dicetak atau disimpan sebagai file PDF resmi.</p>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()" class="flex items-center space-x-2 bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-900/20 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen A4 -->
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-2xl shadow-md border border-slate-200 print:border-none print:shadow-none print:p-0">
        
        <!-- KOP SURAT PERUSAHAAN -->
        <div class="border-b-2 border-slate-900 pb-5 mb-6 flex items-start justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('logo.jpeg') }}" alt="Logo" class="h-16 w-auto object-contain">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight uppercase leading-tight">PT AKSES DIGITAL NUSANTARA</h2>
                    <p class="text-xs text-slate-600 mt-1">Gedung Menara Astra Lt. 24, Jl. Jend. Sudirman Kav. 5-6, Jakarta Pusat</p>
                    <p class="text-[11px] text-slate-500">Telepon: (021) 555-8921 &bull; Email: hrd@aksesdigital.co.id &bull; www.aksesdigital.co.id</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block bg-slate-100 text-slate-700 text-[10px] font-bold px-3 py-1 rounded border border-slate-200 uppercase tracking-widest">
                    DOKUMEN RESMI
                </span>
            </div>
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="text-center my-6">
            <h3 class="text-lg font-black text-slate-900 uppercase tracking-wide">LAPORAN REKAPITULASI PRESENSI KARYAWAN</h3>
            <p class="text-xs text-slate-500 mt-1">
                Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</strong>
            </p>
        </div>

        <!-- INFO RINGKASAN -->
        <div class="grid grid-cols-5 gap-3 mb-6 p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs">
            <div>
                <span class="text-slate-500 block">Total Log Hadir:</span>
                <strong class="text-slate-800 text-sm font-bold">{{ $totalPresensi }} Data</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Tepat Waktu:</span>
                <strong class="text-emerald-700 text-sm font-bold">{{ $totalHadir }} Data</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Terlambat:</span>
                <strong class="text-amber-700 text-sm font-bold">{{ $totalTerlambat }} Data</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Izin & Cuti:</span>
                <strong class="text-purple-700 text-sm font-bold">{{ $totalIzin ?? 0 }} Data</strong>
            </div>
            <div>
                <span class="text-slate-500 block">Alpa (Bolos):</span>
                <strong class="text-rose-700 text-sm font-bold">{{ $totalAlpa ?? 0 }} Data</strong>
            </div>
        </div>

        <!-- TABEL DATA -->
        <table class="w-full text-left text-xs border border-slate-300 mb-8 border-collapse">
            <thead>
                <tr class="bg-slate-100 text-slate-700 font-bold border-b border-slate-300">
                    <th class="p-2.5 text-center border-r border-slate-300 w-10">No</th>
                    <th class="p-2.5 border-r border-slate-300">ID & Nama Pegawai</th>
                    <th class="p-2.5 border-r border-slate-300">Jabatan & Divisi</th>
                    <th class="p-2.5 border-r border-slate-300 text-center">Tanggal</th>
                    <th class="p-2.5 border-r border-slate-300 text-center">Jam Masuk</th>
                    <th class="p-2.5 border-r border-slate-300 text-center">Jam Pulang</th>
                    <th class="p-2.5 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($attendances as $idx => $absen)
                    <tr class="{{ $idx % 2 == 1 ? 'bg-slate-50/70' : 'bg-white' }}">
                        <td class="p-2 text-center border-r border-slate-200">{{ $idx + 1 }}</td>
                        <td class="p-2 border-r border-slate-200">
                            <div class="font-bold text-slate-800">{{ $absen->employee->full_name ?? '-' }}</div>
                            <div class="text-[10px] text-slate-500 font-mono">{{ $absen->employee->employee_code ?? '-' }}</div>
                        </td>
                        <td class="p-2 border-r border-slate-200">
                            <div>{{ $absen->employee->position ?? '-' }}</div>
                            <div class="text-[10px] text-slate-500">{{ $absen->employee->department ?? '-' }}</div>
                        </td>
                        <td class="p-2 border-r border-slate-200 text-center font-medium">
                            {{ \Carbon\Carbon::parse($absen->date)->format('d/m/Y') }}
                        </td>
                        <td class="p-2 border-r border-slate-200 text-center font-mono">
                            @if($absen->clock_in_time)
                                {{ substr($absen->clock_in_time, 0, 5) }}
                            @elseif($absen->status === 'alpa')
                                <span class="text-rose-600 font-bold text-[11px]">Alpa</span>
                            @elseif($absen->status === 'belum_absen')
                                <span class="text-amber-600 font-medium text-[11px]">Belum</span>
                            @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                <span class="text-purple-600 font-semibold text-[11px]">{{ ucfirst($absen->status) }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="p-2 border-r border-slate-200 text-center font-mono">
                            {{ $absen->clock_out_time ? substr($absen->clock_out_time, 0, 5) : '-' }}
                        </td>
                        <td class="p-2 text-center font-bold">
                            @if($absen->status === 'hadir')
                                <span class="text-emerald-700">Hadir Tepat Waktu</span>
                            @elseif($absen->status === 'terlambat')
                                <span class="text-amber-700">Terlambat</span>
                            @elseif($absen->status === 'alpa')
                                <span class="text-rose-700">Alpa (Bolos)</span>
                            @elseif($absen->status === 'belum_absen')
                                <span class="text-amber-600">Belum Presensi</span>
                            @elseif(in_array($absen->status, ['sakit', 'tahunan', 'menikah', 'izin', 'cuti']))
                                <span class="text-purple-700">{{ ucfirst($absen->status) }}</span>
                            @else
                                <span class="text-slate-700">{{ ucfirst($absen->status) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-slate-500 italic">
                            Tidak ada data presensi yang ditemukan pada periode terpilih.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- KOLOM TANDA TANGAN RESMI -->
        <div class="flex justify-between items-end pt-8 mt-8 border-t border-slate-200 text-xs">
            <div class="text-center w-56">
                <p class="text-slate-500 mb-16">Mengetahui,<br><strong>Manager HRD & Personalia</strong></p>
                <div class="border-b border-slate-400 w-44 mx-auto mb-1"></div>
                <p class="font-bold text-slate-800">( ........................................ )</p>
                <p class="text-[10px] text-slate-400">NIP: HRD-2025-001</p>
            </div>

            <div class="text-center w-56">
                <p class="text-slate-500 mb-16">Jakarta, {{ date('d F Y') }}<br><strong>Petugas Rekapitulasi Data</strong></p>
                <div class="border-b border-slate-400 w-44 mx-auto mb-1"></div>
                <p class="font-bold text-slate-800">( {{ auth()->user()->nama ?? 'Administrator' }} )</p>
                <p class="text-[10px] text-slate-400">Dicetak otomatis dari Sistem HRIS</p>
            </div>
        </div>

    </div>

</body>
</html>
