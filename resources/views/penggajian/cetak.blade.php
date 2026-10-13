<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $employee->full_name ?? 'Karyawan' }} - {{ \Carbon\Carbon::parse($payroll->period_end)->locale('id')->translatedFormat('F Y') }}</title>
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
                size: A4 portrait;
                margin: 12mm 10mm;
            }
            .slip-card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 sm:px-6">

    <!-- Top Action Bar (Hanya tampil di browser, hilang saat dicetak/disimpan ke PDF) -->
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('penggajian.index') }}" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-sm font-bold text-slate-800">Pratinjau Slip Gaji Resmi</h1>
                <p class="text-xs text-slate-400">Format dokumen standar A4 untuk cetak atau simpan PDF.</p>
            </div>
        </div>
        <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
            <button onclick="window.print()" class="w-full sm:w-auto flex items-center justify-center space-x-2 bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-900/20 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen Slip Gaji (Ukuran A4) -->
    <div class="slip-card max-w-4xl mx-auto bg-white p-8 sm:p-12 rounded-2xl shadow-md border border-slate-200 print:border-none print:shadow-none print:p-0">
        
        <!-- KOP PERUSAHAAN -->
        <div class="border-b-2 border-slate-900 pb-5 mb-6 flex items-start justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('logo.jpeg') }}" alt="Logo" class="h-16 w-auto object-contain">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight uppercase leading-tight">{{ $setting->nama_kantor ?? 'PT AKSES DIGITAL NUSANTARA' }}</h2>
                    <p class="text-xs text-slate-600 mt-1">Sistem Manajemen Sumber Daya Manusia & Payroll Terpadu</p>
                    <p class="text-[11px] text-slate-500">Gedung Pusat Operasional &bull; HR & Finance Department</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block bg-emerald-50 text-emerald-800 text-[10px] font-extrabold px-3 py-1 rounded border border-emerald-200 uppercase tracking-widest mb-1.5">
                    RAHASIA & PRIVAT
                </span>
                <div class="text-[11px] font-mono text-slate-500">No: SLIP/{{ \Carbon\Carbon::parse($payroll->period_end)->format('Ym') }}/{{ str_pad($payroll->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="text-center my-6">
            <h3 class="text-lg font-black text-slate-900 uppercase tracking-wider">SLIP PEMBAYARAN GAJI KARYAWAN</h3>
            <p class="text-xs text-slate-600 mt-1">
                Periode Pembayaran: <strong class="text-slate-800">{{ \Carbon\Carbon::parse($payroll->period_start)->format('d F Y') }}</strong> s/d <strong class="text-slate-800">{{ \Carbon\Carbon::parse($payroll->period_end)->format('d F Y') }}</strong>
            </p>
        </div>

        <!-- DATA PEGAWAI (GRID DUA KOLOM) -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 sm:p-5 mb-6 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2.5 gap-x-8">
                <div class="flex justify-between border-b border-slate-200/70 pb-1.5">
                    <span class="text-slate-500 font-medium">Nomor Induk Pegawai (NIP):</span>
                    <strong class="font-mono text-slate-800">{{ $employee->employee_code ?? '-' }}</strong>
                </div>
                <div class="flex justify-between border-b border-slate-200/70 pb-1.5">
                    <span class="text-slate-500 font-medium">Jabatan:</span>
                    <strong class="text-slate-800">{{ $employee->position ?? '-' }}</strong>
                </div>
                <div class="flex justify-between border-b border-slate-200/70 pb-1.5">
                    <span class="text-slate-500 font-medium">Nama Lengkap:</span>
                    <strong class="text-slate-800 text-sm">{{ $employee->full_name ?? '-' }}</strong>
                </div>
                <div class="flex justify-between border-b border-slate-200/70 pb-1.5">
                    <span class="text-slate-500 font-medium">Divisi / Departemen:</span>
                    <strong class="text-slate-800">{{ $employee->department ?? '-' }}</strong>
                </div>
                <div class="flex justify-between border-b border-slate-200/70 pb-1.5">
                    <span class="text-slate-500 font-medium">Status Ketenagakerjaan:</span>
                    <strong class="text-emerald-700 font-semibold">{{ $employee->status ?? 'Pegawai Tetap' }}</strong>
                </div>
                <div class="flex justify-between border-b border-slate-200/70 pb-1.5">
                    <span class="text-slate-500 font-medium">Tanggal Diterbitkan:</span>
                    <strong class="text-slate-800">{{ \Carbon\Carbon::parse($payroll->created_at)->format('d F Y') }}</strong>
                </div>
            </div>
        </div>

        <!-- RINCIAN PENDAPATAN & POTONGAN (TABEL BERDAMPINGAN) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
            
            <!-- Kolom Pendapatan -->
            <div class="border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="bg-emerald-700 text-white px-4 py-2 text-xs font-bold uppercase tracking-wider flex justify-between items-center">
                        <span>A. Penerimaan (Earnings)</span>
                        <span class="text-[10px] font-normal text-emerald-100">Jumlah</span>
                    </div>
                    <div class="p-4 space-y-2.5 text-xs">
                        <div class="flex justify-between items-center py-1 border-b border-slate-100">
                            <span class="text-slate-600">Gaji Pokok</span>
                            <span class="font-mono font-bold text-slate-800">Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-slate-100">
                            <span class="text-slate-600">Tunjangan Jabatan & Operasional</span>
                            <span class="font-mono font-bold text-slate-800">Rp {{ number_format($payroll->allowances, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 border-t border-slate-200 p-3 flex justify-between items-center text-xs font-bold">
                    <span class="text-slate-700 uppercase">Total Penerimaan (A):</span>
                    <span class="font-mono text-emerald-700 text-sm">Rp {{ number_format($payroll->basic_salary + $payroll->allowances, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Kolom Potongan -->
            <div class="border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="bg-rose-700 text-white px-4 py-2 text-xs font-bold uppercase tracking-wider flex justify-between items-center">
                        <span>B. Potongan (Deductions)</span>
                        <span class="text-[10px] font-normal text-rose-100">Jumlah</span>
                    </div>
                    <div class="p-4 space-y-2.5 text-xs">
                        <div class="flex justify-between items-center py-1 border-b border-slate-100">
                            <span class="text-slate-600">BPJS Ketenagakerjaan / Kesehatan</span>
                            <span class="font-mono font-bold text-slate-800">Rp {{ number_format($payroll->deductions, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-slate-100 text-slate-400 italic">
                            <span>Potongan Keterlambatan / Denda</span>
                            <span class="font-mono font-normal">Rp 0</span>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 border-t border-slate-200 p-3 flex justify-between items-center text-xs font-bold">
                    <span class="text-slate-700 uppercase">Total Potongan (B):</span>
                    <span class="font-mono text-rose-600 text-sm">Rp {{ number_format($payroll->deductions, 0, ',', '.') }}</span>
                </div>
            </div>

        </div>

        <!-- TAKE HOME PAY / GAJI BERSIH (BANNER HIGHLIGHT) -->
        <div class="bg-emerald-50/80 border-2 border-emerald-600 rounded-xl p-5 mb-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <span class="text-[11px] font-extrabold text-emerald-800 uppercase tracking-widest block">TOTAL GAJI BERSIH (TAKE HOME PAY)</span>
                <span class="text-xs text-slate-600">Penerimaan Bersih = Total Penerimaan (A) - Total Potongan (B)</span>
            </div>
            <div class="text-right">
                <div class="text-2xl sm:text-3xl font-black font-mono text-emerald-700">
                    Rp {{ number_format($payroll->net_salary, 0, ',', '.') }},00
                </div>
                <span class="text-[10px] text-emerald-800 font-bold bg-emerald-100 px-2.5 py-0.5 rounded-full uppercase tracking-wider inline-block mt-1">
                    Status: {{ strtoupper($payroll->status) }} (LUNAS / DITRANSFER)
                </span>
            </div>
        </div>

        <!-- CATATAN & TANDA TANGAN RESMI -->
        <div class="flex flex-col sm:flex-row justify-between items-end pt-6 border-t border-slate-200 text-xs gap-8">
            <div class="w-full sm:w-1/2 text-slate-500 leading-relaxed text-[11px]">
                <p class="font-bold text-slate-700 mb-1">Catatan Penting:</p>
                <ul class="list-disc pl-4 space-y-0.5">
                    <li>Slip gaji ini merupakan dokumen rahasia sah yang diterbitkan oleh sistem HRIS.</li>
                    <li>Pembayaran telah diproses dan ditransfer langsung ke rekening bank karyawan yang terdaftar.</li>
                    <li>Apabila terdapat ketidaksesuaian data, harap menghubungi bagian Keuangan / HRD paling lambat 3 hari kerja.</li>
                </ul>
            </div>

            <div class="w-full sm:w-56 text-center">
                <p class="text-slate-500 mb-14">
                    {{ date('d F Y') }}<br>
                    <strong>Finance & HR Department</strong>
                </p>
                <div class="border-b border-slate-400 w-44 mx-auto mb-1"></div>
                <p class="font-bold text-slate-800">( Finance & Accounting )</p>
                <p class="text-[10px] text-slate-400">Verifikasi Resmi Sistem</p>
            </div>
        </div>

    </div>

</body>
</html>
