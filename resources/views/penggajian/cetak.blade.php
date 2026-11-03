<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $employee->full_name ?? 'Karyawan' }} - {{ \Carbon\Carbon::parse($payroll->period_end)->locale('id')->translatedFormat('F Y') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="{{ asset('vendor/html2pdf.bundle.min.js') }}"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #0f172a;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .font-mono-num {
            font-family: 'JetBrains Mono', monospace;
            font-feature-settings: 'tnum';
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
            .slip-card {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen py-8 px-4 sm:px-6">

    @php
        $logoBase64 = null;
        $logoPath = public_path('logo.jpeg');
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath));
        }

        if (!function_exists('terbilangRupiah')) {
            function terbilangRupiah($angka) {
                $angka = abs((float)$angka);
                $baca = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
                $terbilang = '';
                if ($angka < 12) {
                    $terbilang = ' ' . $baca[$angka];
                } elseif ($angka < 20) {
                    $terbilang = terbilangRupiah($angka - 10) . ' Belas';
                } elseif ($angka < 100) {
                    $terbilang = terbilangRupiah((int)($angka / 10)) . ' Puluh' . terbilangRupiah($angka % 10);
                } elseif ($angka < 200) {
                    $terbilang = ' Seratus' . terbilangRupiah($angka - 100);
                } elseif ($angka < 1000) {
                    $terbilang = terbilangRupiah((int)($angka / 100)) . ' Ratus' . terbilangRupiah($angka % 100);
                } elseif ($angka < 2000) {
                    $terbilang = ' Seribu' . terbilangRupiah($angka - 1000);
                } elseif ($angka < 1000000) {
                    $terbilang = terbilangRupiah((int)($angka / 1000)) . ' Ribu' . terbilangRupiah($angka % 1000);
                } elseif ($angka < 1000000000) {
                    $terbilang = terbilangRupiah((int)($angka / 1000000)) . ' Juta' . terbilangRupiah($angka % 1000000);
                } elseif ($angka < 1000000000000) {
                    $terbilang = terbilangRupiah((int)($angka / 1000000000)) . ' Miliar' . terbilangRupiah($angka % 1000000000);
                }
                return trim($terbilang);
            }
        }

        $bonus = (float)($payroll->bonus ?? 0);
        $overtimePay = (float)($payroll->overtime_pay ?? 0);
        $overtimeHours = (float)($payroll->overtime_hours ?? 0);
        $totalEarnings = (float)$payroll->basic_salary + (float)$payroll->allowances + $bonus + $overtimePay;
        $totalDeductions = (float)$payroll->deductions;
        $netSalary = (float)$payroll->net_salary;
        $docNumber = 'SLIP/' . \Carbon\Carbon::parse($payroll->period_end)->format('Ym') . '/' . str_pad($payroll->id, 4, '0', STR_PAD_LEFT);
    @endphp

    <!-- Top Action Bar (Hanya tampil di layar browser) -->
    <div class="no-print max-w-4xl mx-auto mb-6 bg-white p-4 rounded-xl shadow-xs border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('penggajian.index') }}" class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-sm font-bold text-slate-800">Pratinjau Slip Gaji Karyawan</h1>
                <p class="text-xs text-slate-400">Format resmi korporat A4 standar untuk cetak dan arsip dokumen.</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto justify-end">
            <button onclick="window.print()" class="flex items-center justify-center space-x-2 bg-white border border-slate-300 hover:bg-slate-50 text-slate-800 px-4 py-2.5 rounded-lg text-xs font-semibold transition-all shadow-xs cursor-pointer">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak Dokumen</span>
            </button>
            <button id="btn-download-pdf" onclick="downloadPdf()" class="flex items-center justify-center space-x-2 bg-[#11763e] hover:bg-[#0a4520] text-white px-4 py-2.5 rounded-lg text-xs font-bold transition-all shadow-xs cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span>Unduh File PDF</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen Slip Gaji (Ukuran A4) -->
    <div id="slip-document" class="slip-card max-w-4xl mx-auto bg-white p-10 sm:p-12 rounded-xl shadow-sm border border-slate-200 text-slate-900">
        
        <!-- KOP PERUSAHAAN (Resmi & Formal) -->
        <div class="flex items-start justify-between pb-4 mb-4 border-b-2 border-slate-900">
            <div class="flex items-center space-x-4">
                <img src="{{ $logoBase64 ?: asset('logo.jpeg') }}" alt="Logo" class="h-14 w-auto object-contain">
                <div>
                    <h2 class="text-lg font-black tracking-tight text-slate-950 uppercase leading-snug">
                        {{ $setting->nama_kantor ?? 'PT AKSES DIGITAL NUSANTARA' }}
                    </h2>
                    <p class="text-[11px] text-slate-600 font-medium">Sistem Informasi Manajemen Sumber Daya Manusia & Penggajian</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Departemen Keuangan & Personalia &bull; Gedung Perkantoran Pusat</p>
                </div>
            </div>
            <div class="text-right shrink-0">
                <div class="border border-slate-300 bg-slate-50 text-slate-700 text-[10px] font-bold px-2.5 py-0.5 rounded tracking-wider uppercase mb-1">
                    RAHASIA / CONFIDENTIAL
                </div>
                <div class="text-[10px] text-slate-500 font-mono-num">
                    No. Dok: <span class="font-bold text-slate-800">{{ $docNumber }}</span>
                </div>
            </div>
        </div>

        <!-- JUDUL DOKUMEN -->
        <div class="text-center my-5">
            <h3 class="text-base font-extrabold text-slate-950 uppercase tracking-widest">SLIP PEMBAYARAN GAJI KARYAWAN</h3>
            <p class="text-[11px] text-slate-600 mt-0.5 font-medium">
                Periode: {{ \Carbon\Carbon::parse($payroll->period_start)->locale('id')->translatedFormat('d F Y') }} &mdash; {{ \Carbon\Carbon::parse($payroll->period_end)->locale('id')->translatedFormat('d F Y') }}
            </p>
        </div>

        <!-- INFORMASI PEGAWAI (Format Tabel Data Resmi) -->
        <div class="border border-slate-300 rounded-lg p-3.5 mb-5 bg-white text-[11px]">
            <table class="w-full">
                <tbody>
                    <tr class="border-b border-slate-100">
                        <td class="w-1/6 py-1 text-slate-500 font-medium">Nama Pegawai</td>
                        <td class="w-2/6 py-1 font-bold text-slate-900">: {{ $employee->full_name ?? '-' }}</td>
                        <td class="w-1/6 py-1 text-slate-500 font-medium">Jabatan</td>
                        <td class="w-2/6 py-1 font-semibold text-slate-800">: {{ $employee->position ?? '-' }}</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="py-1 text-slate-500 font-medium">NIP / Kode</td>
                        <td class="py-1 font-mono-num font-semibold text-slate-800">: {{ $employee->employee_code ?? '-' }}</td>
                        <td class="py-1 text-slate-500 font-medium">Divisi / Unit</td>
                        <td class="py-1 font-semibold text-slate-800">: {{ $employee->department ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 text-slate-500 font-medium">Skema Gaji</td>
                        <td class="py-1 font-semibold text-slate-800">: {{ ucfirst($payroll->salary_type ?? 'harian') }}</td>
                        <td class="py-1 text-slate-500 font-medium">Kehadiran Periode</td>
                        <td class="py-1 font-bold text-slate-800">: {{ $payroll->total_days_worked ?? 0 }} Hari Hadir @if(($payroll->late_days ?? 0) > 0)<span class="text-rose-600 font-normal">({{ $payroll->late_days }}x Terlambat)</span>@else<span class="text-emerald-700 font-normal">(Disiplin 100%)</span>@endif</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- TABEL RINCIAN PENGHASILAN & POTONGAN -->
        <div class="border border-slate-300 rounded-lg overflow-hidden mb-5">
            <table class="w-full text-[11px] border-collapse">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-300 text-slate-800 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-2.5 px-4 text-left w-7/12 border-r border-slate-300">I. Komponen Penerimaan (Earnings)</th>
                        <th class="py-2.5 px-4 text-right w-5/12">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-2 px-4 text-slate-700 border-r border-slate-300">
                            <div class="font-medium text-slate-900">
                                @if(($payroll->salary_type ?? 'harian') === 'harian' && ($payroll->daily_rate ?? 0) > 0)
                                    Upah Pokok Harian (Rp {{ number_format($payroll->daily_rate, 0, ',', '.') }} &times; {{ $payroll->total_days_worked ?? 0 }} Hari)
                                @else
                                    Gaji Pokok (Basic Salary)
                                @endif
                            </div>
                            <div class="text-[9.5px] text-slate-500 mt-0.5">
                                Gaji bulan {{ \Carbon\Carbon::parse($payroll->period_end)->locale('id')->translatedFormat('F Y') }} (Periode: {{ \Carbon\Carbon::parse($payroll->period_start)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($payroll->period_end)->format('d/m/Y') }})
                            </div>
                        </td>
                        <td class="py-2 px-4 text-right font-mono-num font-medium text-slate-900 align-top">{{ number_format($payroll->basic_salary, 0, ',', '.') }}</td>
                    </tr>
                    @if($bonus > 0)
                    <tr class="bg-emerald-50/40">
                        <td class="py-2 px-4 text-emerald-800 border-r border-slate-300">
                            <div class="font-semibold text-emerald-900">Bonus Kehadiran Penuh</div>
                            <div class="text-[9.5px] text-emerald-700 mt-0.5">
                                {{ $payroll->bonus_notes ?: 'Apresiasi 100% disiplin & kehadiran kerja tanpa absensi alfa' }}
                            </div>
                        </td>
                        <td class="py-2 px-4 text-right font-mono-num font-bold text-emerald-700 align-top">+{{ number_format($bonus, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($overtimePay > 0)
                    <tr class="bg-blue-50/40">
                        <td class="py-2 px-4 text-blue-900 border-r border-slate-300">
                            <div class="font-semibold text-blue-900">Upah Lembur (Total {{ (int)$overtimeHours }} Jam &times; Rp {{ number_format($overtimeRatePerHour ?? ($setting->upah_lembur_per_jam ?? 20000), 0, ',', '.') }}/jam)</div>
                            @if(isset($overtimeAttendances) && $overtimeAttendances->count() > 0)
                            <div class="mt-1 text-[10px] text-slate-600 bg-white/70 p-1.5 rounded border border-blue-200/60">
                                <span class="font-bold text-blue-950">Rincian Tanggal Lembur:</span>
                                <div class="mt-0.5 space-y-0.5">
                                    @foreach($overtimeAttendances as $ot)
                                    <div class="flex justify-between items-center text-[9.5px]">
                                        <span>• {{ \Carbon\Carbon::parse($ot->date)->locale('id')->isoFormat('dddd, D MMM Y') }} ({{ $ot->clock_in_time ? substr($ot->clock_in_time, 0, 5) : '-' }} - {{ $ot->clock_out_time ? substr($ot->clock_out_time, 0, 5) : '-' }} WIB)</span>
                                        <span class="font-mono font-bold text-blue-800">{{ (float)$ot->overtime_hours }} Jam (Rp {{ number_format(((float)$ot->overtime_hours) * ($overtimeRatePerHour ?? ($setting->upah_lembur_per_jam ?? 20000)), 0, ',', '.') }})</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </td>
                        <td class="py-2 px-4 text-right font-mono-num font-bold text-blue-700 align-top">+{{ number_format($overtimePay, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="py-2 px-4 text-slate-700 border-r border-slate-300">
                            <div class="font-medium text-slate-900">Tunjangan & Operasional</div>
                            <div class="text-[9.5px] text-slate-500 mt-0.5">{{ $payroll->allowance_notes ?: 'Tunjangan operasional, komunikasi, dan fasilitas kerja' }}</div>
                        </td>
                        <td class="py-2 px-4 text-right font-mono-num font-medium text-slate-900 align-top">{{ number_format($payroll->allowances, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 font-bold border-t border-b border-slate-300 text-slate-900">
                        <td class="py-2 px-4 uppercase text-[10px] tracking-wider border-r border-slate-300">Total Penerimaan Kotor (A)</td>
                        <td class="py-2 px-4 text-right font-mono-num text-slate-950 font-bold">{{ number_format($totalEarnings, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <table class="w-full text-[11px] border-collapse border-t border-slate-300">
                <thead>
                    <tr class="bg-slate-100 border-b border-slate-300 text-slate-800 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-2.5 px-4 text-left w-7/12 border-r border-slate-300">II. Komponen Potongan (Deductions)</th>
                        <th class="py-2.5 px-4 text-right w-5/12">Jumlah (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-2 px-4 text-slate-700 border-r border-slate-300">Iuran BPJS Ketenagakerjaan & Kesehatan</td>
                        <td class="py-2 px-4 text-right font-mono-num font-medium text-slate-900">{{ number_format($payroll->deductions, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 px-4 text-slate-500 border-r border-slate-300 italic">Potongan Keterlambatan / Sanksi Disiplin</td>
                        <td class="py-2 px-4 text-right font-mono-num text-slate-500">0</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 font-bold border-t border-slate-300 text-slate-900">
                        <td class="py-2 px-4 uppercase text-[10px] tracking-wider border-r border-slate-300">Total Potongan (B)</td>
                        <td class="py-2 px-4 text-right font-mono-num text-slate-950 font-bold">{{ number_format($totalDeductions, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TOTAL GAJI BERSIH (TAKE HOME PAY) - Format Resmi Korporat -->
        <div class="border-2 border-slate-800 bg-slate-50/70 rounded-lg p-4 mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <div>
                    <div class="text-[11px] font-black uppercase tracking-wider text-slate-900">
                        PENGHASILAN BERSIH / TAKE HOME PAY (A - B)
                    </div>
                    <div class="text-[10px] text-slate-500 mt-0.5">
                        Status Pembayaran: <span class="font-bold text-slate-800 uppercase">{{ strtoupper($payroll->status) }}</span> (Ditransfer ke Rekening Pegawai)
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-xl font-black font-mono-num text-slate-950">
                        Rp {{ number_format($netSalary, 0, ',', '.') }},00
                    </div>
                </div>
            </div>
            <div class="mt-2.5 pt-2 border-t border-slate-200 text-[10px] text-slate-600">
                <span class="font-semibold text-slate-700">Terbilang:</span> 
                <span class="italic font-medium text-slate-800"># {{ terbilangRupiah($netSalary) }} Rupiah #</span>
            </div>
        </div>

        <!-- PENGESAHAN & TANDA TANGAN DUA PIHAK -->
        <div class="grid grid-cols-2 gap-8 pt-4 mb-6 text-[11px]">
            <div class="text-center">
                <p class="text-slate-600 mb-1">Diterima Oleh,</p>
                <p class="text-[10px] text-slate-400 mb-14">Pegawai yang bersangkutan</p>
                <div class="border-b border-slate-400 w-44 mx-auto mb-1"></div>
                <p class="font-bold text-slate-900">{{ $employee->full_name ?? 'Karyawan' }}</p>
                <p class="text-[10px] font-mono-num text-slate-500">NIP: {{ $employee->employee_code ?? '-' }}</p>
            </div>

            <div class="text-center">
                <p class="text-slate-600 mb-1">Disetujui & Diterbitkan Oleh,</p>
                <p class="text-[10px] text-slate-400 mb-14">Departemen Keuangan & HRD</p>
                <div class="border-b border-slate-400 w-44 mx-auto mb-1"></div>
                <p class="font-bold text-slate-900">Finance & Payroll Dept.</p>
                <p class="text-[10px] text-slate-500">Otorisasi Resmi Sistem</p>
            </div>
        </div>

        <!-- FOOTER CATATAN HUKUM & KERAHASIAAN -->
        <div class="border-t border-slate-200 pt-3 text-[9px] text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-1">
            <p>Dokumen ini merupakan slip gaji elektronik resmi yang diterbitkan secara sah oleh Sistem HRIS.</p>
            <p class="font-mono-num">Dicetak pada: {{ date('d/m/Y H:i:s') }} WIB</p>
        </div>

    </div>

    <script>
        const requestedAction = @json(request('action'));

        function downloadPdf() {
            const btn = document.getElementById('btn-download-pdf');
            const origHTML = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<svg class="w-4 h-4 animate-spin mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> <span>Menyiapkan PDF...</span>`;
            }

            const element = document.getElementById('slip-document');
            const filename = "Slip_Gaji_{{ \Illuminate\Support\Str::slug($employee->full_name ?? 'karyawan', '_') }}_{{ \Carbon\Carbon::parse($payroll->period_end)->format('Y_m') }}.pdf";

            const opt = {
                margin:       [8, 8, 8, 8],
                filename:     filename,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, logging: false },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            if (typeof html2pdf !== 'undefined') {
                html2pdf().set(opt).from(element).save().then(() => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = origHTML;
                    }
                }).catch((err) => {
                    console.error("Gagal convert PDF:", err);
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = origHTML;
                    }
                    window.print();
                });
            } else {
                window.print();
            }
        }

        window.addEventListener('load', () => {
            if (requestedAction === 'print') {
                setTimeout(() => {
                    window.print();
                }, 600);
            } else if (requestedAction === 'download') {
                setTimeout(() => {
                    downloadPdf();
                }, 800);
            }
        });
    </script>
</body>
</html>
