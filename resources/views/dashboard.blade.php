@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col gap-6">

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <div class="xl:col-span-2 flex flex-col gap-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
                    <div class="w-12 h-12 bg-primary-50 dark:bg-primary-800 rounded-full flex items-center justify-center mb-6 text-primary-900 dark:text-white">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <p class="text-[15px] font-medium text-primary-500 dark:text-primary-400 mb-1">Total Pelanggan</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-3xl font-bold text-primary-900 dark:text-white">3,782</h3>
                        <span class="flex items-center gap-1 text-[13px] font-bold text-green-600 bg-green-50 dark:bg-green-900/20 dark:text-green-400 px-2.5 py-1 rounded-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                            11.01%
                        </span>
                    </div>
                </div>

                <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
                    <div class="w-12 h-12 bg-primary-50 dark:bg-primary-800 rounded-full flex items-center justify-center mb-6 text-primary-900 dark:text-white">
                        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    </div>
                    <p class="text-[15px] font-medium text-primary-500 dark:text-primary-400 mb-1">Transaksi Aktif</p>
                    <div class="flex items-end justify-between">
                        <h3 class="text-3xl font-bold text-primary-900 dark:text-white">5,359</h3>
                        <span class="flex items-center gap-1 text-[13px] font-bold text-red-500 bg-red-50 dark:bg-red-900/20 dark:text-red-400 px-2.5 py-1 rounded-md">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                            9.05%
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex-1 transition-colors duration-300">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Pendapatan Bulanan</h3>
                    <button class="text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
                    </button>
                </div>
                <div id="barChart" class="w-full -ml-3"></div>
            </div>

        </div>

        <div class="xl:col-span-1 bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex flex-col justify-between transition-colors duration-300">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Target Pencapaian</h3>
                    <button class="text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
                    </button>
                </div>
                <p class="text-[13px] text-primary-400 dark:text-primary-500 font-medium">Target pendapatan bulanan Anda</p>
            </div>

            <div id="radialChart" class="w-full flex justify-center mt-4"></div>

            <div class="text-center mb-8 px-4 -mt-4">
                <p class="text-[14px] text-primary-500 dark:text-primary-400 leading-relaxed font-medium">
                    Anda menghasilkan <span class="text-primary-900 dark:text-white font-bold">Rp 32.870.000</span> hari ini, lebih tinggi dari bulan lalu. Teruskan kinerja Anda!
                </p>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center pt-6 border-t border-primary-50 dark:border-primary-800">
                <div>
                    <p class="text-xs text-primary-400 dark:text-primary-500 font-semibold mb-1">Target</p>
                    <p class="text-[14px] font-bold text-primary-900 dark:text-white flex items-center justify-center gap-1">
                        150 Jt <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-primary-400 dark:text-primary-500 font-semibold mb-1">Tercapai</p>
                    <p class="text-[14px] font-bold text-primary-900 dark:text-white flex items-center justify-center gap-1">
                        113 Jt <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-primary-400 dark:text-primary-500 font-semibold mb-1">Sisa</p>
                    <p class="text-[14px] font-bold text-primary-900 dark:text-white flex items-center justify-center gap-1">
                        37 Jt
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-lg font-bold text-primary-900 dark:text-white">Statistik Pertumbuhan Pelanggan</h3>
                <p id="chart-subtitle" class="text-[14px] text-primary-500 dark:text-primary-400 mt-0.5">Analisis pendaftaran vs pembatalan (Churn) tahun 2026.</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex bg-primary-50 dark:bg-primary-800 p-1 rounded-xl">
                    <button id="btn-bulanan" onclick="setMode('bulanan')" class="px-4 py-1.5 text-[13px] font-bold bg-white dark:bg-primary-700 text-primary-900 dark:text-white rounded-lg shadow-sm transition-all duration-300">Bulanan</button>
                    <button id="btn-tahunan" onclick="setMode('tahunan')" class="px-4 py-1.5 text-[13px] font-semibold text-primary-500 dark:text-primary-400 hover:text-primary-900 dark:hover:text-white transition-all duration-300">Tahunan</button>
                </div>
                
                <button id="btn-tahun-aktif" onclick="cycleYear()" class="flex items-center justify-center gap-2 w-[88px] px-4 py-1.5 border border-primary-200 dark:border-primary-700 rounded-xl text-[13px] font-bold text-primary-700 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">
                    <svg class="w-4 h-4 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span id="label-tahun">2026</span>
                </button>
            </div>
        </div>

        <div id="areaChart" class="w-full -ml-3"></div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    let areaChart;

    let currentMode = 'bulanan';
    let currentYear = '2026';
    const availableYears = ['2024', '2025', '2026'];

    // Data dumy
    const chartData = {
        '2024': {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
            newCust: [10, 15, 22, 20, 35, 45, 55, 60, 50, 70, 85, 90],
            churn: [5, 8, 12, 10, 15, 20, 18, 10, 8, 12, 10, 5]
        },
        '2025': {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
            newCust: [20, 35, 40, 55, 50, 70, 80, 95, 85, 110, 125, 140],
            churn: [10, 15, 20, 18, 25, 30, 25, 15, 12, 18, 15, 10]
        },
        '2026': {
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
            newCust: [31, 40, 28, 51, 42, 109, 100, 120, 110, 140, 155, 170],
            churn: [11, 32, 45, 32, 34, 52, 41, 28, 15, 20, 12, 8]
        },
        'tahunan': {
            categories: ['2022', '2023', '2024', '2025', '2026'],
            newCust: [250, 380, 557, 905, 1096],
            churn: [80, 110, 133, 218, 330]
        }
    };

    // Fungsi Render Chart Saat Halaman Dimuat
    document.addEventListener('DOMContentLoaded', function () {
        
        const isDarkMode = document.documentElement.classList.contains('dark');
        const textColor = isDarkMode ? '#9ca3af' : '#94a3b8'; 
        const gridColor = isDarkMode ? '#313143' : '#f1f5f9';

        var barOptions = {
            series: [{ name: 'Pendapatan', data: [350, 410, 250, 480, 520, 390, 610, 550, 400, 580, 650, 700] }],
            chart: { type: 'bar', height: 250, toolbar: { show: false }, fontFamily: 'Instrument Sans, sans-serif' },
            colors: ['#e40e73'],
            plotOptions: { bar: { borderRadius: 4, columnWidth: '45%' } },
            dataLabels: { enabled: false },
            xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'], labels: { style: { colors: textColor } }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { style: { colors: textColor }, formatter: function (val) { return "Rp " + val + " Jt" } } },
            grid: { borderColor: gridColor, strokeDashArray: 4 },
            tooltip: { theme: isDarkMode ? 'dark' : 'light', y: { formatter: function (val) { return "Rp " + val + " Juta" } } }
        };
        var barChart = new ApexCharts(document.querySelector("#barChart"), barOptions);
        barChart.render();

        var radialOptions = {
            series: [75.5],
            chart: { type: 'radialBar', height: 300, offsetY: -10, fontFamily: 'Instrument Sans, sans-serif' },
            plotOptions: { radialBar: { startAngle: -90, endAngle: 90, hollow: { margin: 15, size: "65%" }, track: { background: gridColor, strokeWidth: '100%' }, dataLabels: { name: { show: false }, value: { offsetY: 0, fontSize: '32px', fontWeight: 800, color: isDarkMode ? '#ffffff' : '#1e1e2d', formatter: function (val) { return val + "%"; } } } } },
            fill: { type: 'solid', colors: ['#e40e73'] },
            stroke: { lineCap: 'round' }
        };
        var radialChart = new ApexCharts(document.querySelector("#radialChart"), radialOptions);
        radialChart.render();

        var areaOptions = {
            series: [
                { name: 'Pelanggan Baru', data: chartData['2026'].newCust }, 
                { name: 'Pelanggan Berhenti (Churn)', data: chartData['2026'].churn }
            ],
            chart: { height: 300, type: 'area', toolbar: { show: false }, fontFamily: 'Instrument Sans, sans-serif' },
            colors: ['#e40e73', '#f59e0b'],
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 90, 100] } },
            xaxis: { categories: chartData['2026'].categories, labels: { style: { colors: textColor } }, axisBorder: { show: false }, axisTicks: { show: false } },
            yaxis: { labels: { style: { colors: textColor } } },
            grid: { borderColor: gridColor, strokeDashArray: 4 },
            legend: { position: 'top', horizontalAlign: 'right', labels: { colors: textColor } },
            tooltip: { theme: isDarkMode ? 'dark' : 'light' }
        };
        areaChart = new ApexCharts(document.querySelector("#areaChart"), areaOptions);
        areaChart.render();

        // Listener Tema Dark Mode
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === "class") {
                    const isDarkNow = document.documentElement.classList.contains('dark');
                    const newText = isDarkNow ? '#9ca3af' : '#94a3b8';
                    const newGrid = isDarkNow ? '#313143' : '#f1f5f9';
                    const newValColor = isDarkNow ? '#ffffff' : '#1e1e2d';

                    barChart.updateOptions({ xaxis: { labels: { style: { colors: newText } } }, yaxis: { labels: { style: { colors: newText } } }, grid: { borderColor: newGrid }, tooltip: { theme: isDarkNow ? 'dark' : 'light' } });
                    radialChart.updateOptions({ plotOptions: { radialBar: { track: { background: newGrid }, dataLabels: { value: { color: newValColor } } } } });
                    areaChart.updateOptions({ xaxis: { labels: { style: { colors: newText } } }, yaxis: { labels: { style: { colors: newText } } }, grid: { borderColor: newGrid }, legend: { labels: { colors: newText } }, tooltip: { theme: isDarkNow ? 'dark' : 'light' } });
                }
            });
        });
        observer.observe(document.documentElement, { attributes: true });
    });

    function updateButtonStyles(mode) {
        const activeClass = "px-4 py-1.5 text-[13px] font-bold bg-white dark:bg-primary-700 text-primary-900 dark:text-white rounded-lg shadow-sm transition-all duration-300";
        const inactiveClass = "px-4 py-1.5 text-[13px] font-semibold text-primary-500 dark:text-primary-400 hover:text-primary-900 dark:hover:text-white transition-all duration-300";

        if (mode === 'bulanan') {
            document.getElementById('btn-bulanan').className = activeClass;
            document.getElementById('btn-tahunan').className = inactiveClass;
            document.getElementById('btn-tahun-aktif').style.display = "flex";
        } else {
            document.getElementById('btn-tahunan').className = activeClass;
            document.getElementById('btn-bulanan').className = inactiveClass;
            document.getElementById('btn-tahun-aktif').style.display = "none";
        }
    }

    function setMode(mode) {
        if (currentMode === mode) return;
        currentMode = mode;
        updateButtonStyles(mode);

        if (mode === 'bulanan') {
            document.getElementById('chart-subtitle').textContent = `Analisis pendaftaran vs pembatalan (Churn) tahun ${currentYear}.`;
            updateChartData(currentYear);
        } else {
            document.getElementById('chart-subtitle').textContent = `Rekapitulasi pertumbuhan pelanggan 5 tahun terakhir.`;
            updateChartData('tahunan');
        }
    }

    function cycleYear() {
        let currentIndex = availableYears.indexOf(currentYear);
        let nextIndex = (currentIndex + 1) % availableYears.length;
        
        currentYear = availableYears[nextIndex];
        
        document.getElementById('label-tahun').textContent = currentYear;
        document.getElementById('chart-subtitle').textContent = `Analisis pendaftaran vs pembatalan (Churn) tahun ${currentYear}.`;

        updateChartData(currentYear);
    }

    function updateChartData(dataKey) {
        const data = chartData[dataKey];
        
        areaChart.updateOptions({
            xaxis: { categories: data.categories }
        });
        
        areaChart.updateSeries([
            { name: 'Pelanggan Baru', data: data.newCust },
            { name: 'Pelanggan Berhenti (Churn)', data: data.churn }
        ]);
    }
</script>
@endsection