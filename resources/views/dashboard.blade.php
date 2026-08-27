@extends('layouts.app')

@section('title', 'Ringkasan Dasbor - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    badge="DASBOR PENGADAAN & LOGISTIK"
    title="Dashboard Utama" 
    subtitle="Pantau sisa stok barang, pesanan supplier, dan pengeluaran toko secara real-time.">
    <x-slot:actions>
        <button type="button" data-bs-toggle="modal" data-bs-target="#modalExportDashboard" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-300 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
            <i class="fa-solid fa-download text-emerald-600"></i> Ekspor Laporan
        </button>
        <button type="button" data-bs-toggle="modal" data-bs-target="#modalFilterDashboard" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-300 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
            <i class="fa-solid fa-sliders text-emerald-600"></i> Filter
        </button>
    </x-slot:actions>
</x-page-header>

<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Nilai Total Stok -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Nilai Barang">TOTAL NILAI BARANG</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    Rp {{ number_format($totalValue ?? 0, 0, ',', '.') }}
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Total Uang Barang
                </span>
            </div>
        </div>

        <!-- Segment 2: Stok Menipis -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Stok Menipis">STOK MENIPIS</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $lowStockCount ?? 0 }} <span class="text-xs font-semibold text-slate-500">Barang</span>
                </p>
                <span class="text-[11px] text-rose-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span> Stok Hampir Habis
                </span>
            </div>
        </div>

        <!-- Segment 3: Pesanan Diproses -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Pesanan Diproses">PESANAN DIPROSES</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $poMenunggu ?? 0 }} <span class="text-xs font-semibold text-slate-500">Pesanan</span>
                </p>
                <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> Belum Selesai
                </span>
            </div>
        </div>

        <!-- Segment 4: Nilai Aset Terpasang -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 border border-purple-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-tower-cell"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Nilai Aset Terpasang">NILAI ASET TERPASANG</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    Rp {{ number_format($nilaiAsetTerpasang ?? 0, 0, ',', '.') }}
                </p>
                <span class="text-[11px] text-purple-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500 shrink-0"></span> {{ $countAsetTerpasang ?? 0 }} Unit Terpasang
                </span>
            </div>
        </div>

        <!-- Segment 5: Total Pengeluaran -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Pengeluaran">TOTAL PENGELUARAN</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Total Belanja Toko
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Chart & Activity Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Left: Tren Pengeluaran & Pembelian (Smooth Rupiah Line Chart) -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-card p-6 flex flex-col justify-between">
        <div class="flex items-center justify-between gap-4 mb-5 pb-4 border-b border-slate-100">
            <div>
                <h3 class="font-heading font-bold text-slate-900 text-base">Tren Grafik Pengeluaran & Pembelian PO</h3>
                <p class="text-xs text-slate-500 font-medium">Akumulasi nominal transaksi pengadaan per bulan (Rp)</p>
            </div>
            <span class="px-3 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full text-xs font-semibold">
                Periode {{ request('periode', '6') }} Bulan
            </span>
        </div>
        <div class="h-72 w-full">
            <canvas id="chartPengeluaran"></canvas>
        </div>
    </div>

    <!-- Right: Aktivitas Pengadaan Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-5 pb-4 border-b border-slate-100">
                <h3 class="font-heading font-bold text-slate-900 text-base">Aktivitas PO Terbaru</h3>
                <a href="{{ route('purchase_order.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition-colors">Lihat Semua</a>
            </div>

            <div class="space-y-4">
                @forelse($poTerbaru ?? [] as $ro)
                    <div class="flex items-start justify-between gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors border border-slate-100">
                        <div class="space-y-1">
                            <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200/70 inline-block">
                                {{ $ro->kode_po }}
                            </span>
                            <p class="text-xs font-bold text-slate-900 truncate max-w-[160px]">
                                {{ $ro->pemasok->nama_pemasok ?? 'Supplier' }}
                            </p>
                            <p class="text-[11px] text-slate-500 font-medium">
                                Rp {{ number_format($ro->total_harga, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <x-badge-status :status="$ro->status" />
                            <span class="text-[10px] text-slate-400 block mt-1">
                                {{ $ro->created_at ? $ro->created_at->diffForHumans() : '-' }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-400 text-xs">
                        <i class="fa-solid fa-inbox text-2xl mb-2 block opacity-50"></i>
                        Belum ada aktivitas PO terbaru.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Ekspor Laporan Dashboard -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalExportDashboard" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-lg my-auto relative z-10">
        <div class="modal-content bg-white rounded-3xl border border-slate-100 shadow-2xl overflow-hidden">
            <!-- Header Modal -->
            <div class="p-6 bg-gradient-to-r from-emerald-50/80 via-white to-teal-50/40 flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-emerald-600 via-teal-600 to-emerald-500 text-white flex items-center justify-center text-lg font-bold shadow-md shadow-emerald-600/25 shrink-0">
                        <i class="fa-solid fa-file-export"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-slate-900 text-lg tracking-tight">Ekspor Laporan Dasbor</h4>
                        <p class="text-slate-500 text-xs font-normal mt-0.5">Pilih format berkas laporan yang ingin Anda unduh.</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Body Options -->
            <div class="p-6 bg-white space-y-4">
                <p class="text-xs text-slate-600 leading-relaxed">
                    Silakan pilih format laporan eksekutif lengkap yang berisi ringkasan nilai stok, akumulasi pengeluaran, serta daftar aktivitas terbaru:
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                    <!-- Option 1: Format Excel / CSV -->
                    <a href="{{ route('dashboard.export_csv') }}" class="p-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 hover:bg-emerald-50/80 hover:border-emerald-300 transition-all flex flex-col justify-between gap-3 group cursor-pointer shadow-2xs">
                        <div class="flex items-center justify-between">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-base font-bold shadow-xs">
                                <i class="fa-solid fa-file-excel"></i>
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">.XLSX / .CSV</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-900 group-hover:text-emerald-900">Format Excel / CSV</span>
                            <span class="block text-[11px] text-slate-500 mt-0.5">Ringkasan tabel spreadsheet untuk olah data</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-xs font-bold text-emerald-600 group-hover:text-emerald-700 pt-1">
                            <span>Unduh Excel/CSV</span>
                            <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                        </div>
                    </a>

                    <!-- Option 2: Format PDF -->
                    <a href="{{ route('dashboard.export_pdf') }}" class="p-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 hover:bg-rose-50/80 hover:border-rose-300 transition-all flex flex-col justify-between gap-3 group cursor-pointer shadow-2xs">
                        <div class="flex items-center justify-between">
                            <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-base font-bold shadow-xs">
                                <i class="fa-solid fa-file-pdf"></i>
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-rose-100 text-rose-800">.PDF</span>
                        </div>
                        <div>
                            <span class="block text-xs font-bold text-slate-900 group-hover:text-rose-900">Format PDF</span>
                            <span class="block text-[11px] text-slate-500 mt-0.5">Dokumen resmi laporan eksekutif (.pdf)</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-xs font-bold text-rose-600 group-hover:text-rose-700 pt-1">
                            <span>Unduh Berkas PDF</span>
                            <i class="fa-solid fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="p-4 px-6 bg-slate-50/50 flex items-center justify-end border-t border-slate-100">
                <button type="button" class="px-5 h-10 bg-white border border-slate-200 text-slate-600 rounded-xl font-semibold text-xs hover:bg-slate-100 transition-all cursor-pointer shadow-2xs" data-bs-dismiss="modal">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Filter Periode Dashboard -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalFilterDashboard" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-md my-auto relative z-10">
        <div class="modal-content bg-white rounded-3xl border border-slate-100 shadow-2xl overflow-hidden">
            <div class="p-6 bg-gradient-to-r from-emerald-50/80 via-white to-teal-50/40 flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-base font-bold shadow-md shadow-emerald-600/20">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-slate-900 text-base">Filter Periode Grafik</h4>
                        <p class="text-slate-500 text-xs font-normal">Pilih rentang waktu grafik pengeluaran</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <form action="{{ route('dashboard') }}" method="GET">
                <div class="p-6 bg-white space-y-4">
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-2">
                            PILIH PERIODE
                        </label>
                        <select name="periode" class="w-full h-11 px-4 bg-slate-50/60 border border-slate-200/90 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all cursor-pointer shadow-2xs">
                            <option value="3" {{ request('periode') == '3' ? 'selected' : '' }}>3 Bulan Terakhir</option>
                            <option value="6" {{ request('periode') == '6' || !request('periode') ? 'selected' : '' }}>6 Bulan Terakhir</option>
                            <option value="12" {{ request('periode') == '12' ? 'selected' : '' }}>12 Bulan Terakhir (1 Tahun)</option>
                            <option value="all" {{ request('periode') == 'all' ? 'selected' : '' }}>Semua Data Terakhir</option>
                        </select>
                    </div>
                </div>
                <div class="p-4 px-6 bg-slate-50/50 flex items-center justify-end gap-3 border-t border-slate-100">
                    <button type="button" class="px-4 h-10 bg-white border border-slate-200 text-slate-600 rounded-xl font-semibold text-xs hover:bg-slate-100 transition-all cursor-pointer" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="px-5 h-10 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold text-xs shadow-md shadow-emerald-600/20 transition-all flex items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-filter text-xs"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
@media print {
    header, aside, nav, .modal, .modal-backdrop, [id^="modal"], button, a {
        display: none !important;
    }
    body, main {
        background: #ffffff !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }
    .shadow-sm, .shadow-md, .shadow-2xl, .shadow-card {
        box-shadow: none !important;
    }
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function exportDashboardPdf() {
        const modalEl = document.getElementById('modalExportDashboard');
        if (modalEl) {
            modalEl.classList.add('hidden');
            modalEl.classList.remove('flex');
        }
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());

        setTimeout(function() {
            window.print();
        }, 150);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('chartPengeluaran');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartLabels ?? []) !!},
                    datasets: [{
                        label: 'Total Pengeluaran (Rp)',
                        data: {!! json_encode($chartData ?? []) !!},
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, 0.08)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2.5,
                        pointBackgroundColor: '#059669',
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                callback: function(val) {
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                                },
                                font: { family: 'Plus Jakarta Sans', size: 11 }
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Plus Jakarta Sans', size: 11 } }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection
