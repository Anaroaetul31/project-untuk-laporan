@extends('layouts.app')

@section('title', 'Edit Forecasting')

@section('content')

@php
    $pelanggan = $forecasting->pelanggan;

    $pic = optional($pelanggan->pics->first());

    $defaultService = $forecasting->service;

    $layanan = $pelanggan->corporateServices
        ->pluck('service.nama_service')
        ->filter()
        ->implode(', ');
@endphp

<form action="{{ route('forecasting.update', $forecasting) }}"
      method="POST"
      id="forecasting-form">

    @csrf
    @method('PUT')
    <input type="hidden" name="action" id="forecastingActionInput" value="save">

    <div class="max-w-7xl mx-auto px-6 pt-3 pb-6 space-y-6">

        {{-- ================= HEADER ================= --}}

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-4">

                <a href="{{ route('calon_pelanggan_corporate.show', [
                    'id' => $pelanggan->id,
                    'tab' => 'forecasting'
                ]) }}"
                   class="w-10 h-10 rounded-xl border border-primary-200 bg-white flex items-center justify-center hover:bg-primary-50 transition">

                    <svg class="w-5 h-5 text-primary-700"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M15 19l-7-7 7-7"/>

                    </svg>

                </a>

                <div>

                    <div class="text-sm uppercase tracking-widest text-primary-500 font-semibold">
                        Forecasting
                    </div>

                    <h1 class="text-2xl font-bold text-primary-900">
                        Edit Analisa Kelayakan Bisnis
                    </h1>

                    <p class="text-sm text-primary-500">
                        Budget Activity Request
                    </p>

                </div>

            </div>

        </div>

        {{-- ================= INFORMASI PELANGGAN ================= --}}

        <div class="bg-white rounded-2xl border border-primary-100 shadow-sm">

            <div class="px-6 py-5 border-b border-primary-100">

                <h2 class="text-lg font-semibold text-primary-900">
                    Informasi Pelanggan
                </h2>

                <p class="text-sm text-primary-500 mt-1">
                    Informasi pelanggan diambil otomatis dari data Corporate.
                </p>

            </div>

            <div class="p-6">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                    <div class="space-y-5">

                        <div>
                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                Kode Forecasting
                            </label>

                            <div class="mt-1 font-semibold">
                                {{ $forecasting->kode_forecasting }}
                            </div>
                        </div>

                        <div>
                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                No. Prospek Client
                            </label>

                            <div class="mt-1 font-semibold">
                                {{ $pelanggan->id }}
                            </div>
                        </div>

                        <div>
                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                Tanggal Forecasting
                            </label>

                            <div class="mt-1 font-semibold">
                                {{ optional($forecasting->tanggal)->format('d F Y') }}
                            </div>
                        </div>

                        <div>
                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                Nama Pelanggan
                            </label>

                            <div class="mt-1 font-semibold">
                                {{ $pelanggan->nama_corporate }}
                            </div>
                        </div>

                        <div>
                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                Alamat
                            </label>

                            <div class="mt-1 font-semibold">
                                {{ $pelanggan->alamat_corporate }}
                            </div>
                        </div>

                    </div>

                    <div class="space-y-5">

                        <div>
                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                PIC
                            </label>

                            <div class="mt-1 font-semibold">
                                {{ $pic->nama ?? '-' }}
                            </div>
                        </div>

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                Masa Kontrak
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="mt-1 flex gap-2">

                                <input
                                    type="number"
                                    name="masa_kontrak"
                                    min="1"
                                    required
                                    value="{{ old('masa_kontrak', $forecasting->masa_kontrak) }}"
                                    class="w-20 px-3 py-2.5 bg-primary-50 border border-primary-200 rounded-xl text-primary-900 text-center focus:outline-none focus:border-accent text-[14px]">

                                <select
                                    name="masa_kontrak_satuan_id"
                                    required
                                    class="w-25 px-3 py-2.5 bg-primary-50 border border-primary-200 rounded-xl text-primary-900 focus:outline-none focus:border-accent text-[14px]">

                                    @foreach ($satuans as $satuan)
                                        <option
                                            value="{{ $satuan->id }}"
                                            {{ old('masa_kontrak_satuan_id', $forecasting->masa_kontrak_satuan_id) == $satuan->id ? 'selected' : '' }}>
                                            {{ $satuan->nama_satuan }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>

                        </div>

                        <div>
                            <label class="text-xs uppercase tracking-wider text-primary-500">
                                Account Sales
                            </label>

                            <div class="mt-1 font-semibold">
                                {{ optional($forecasting->creator)->name }}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- =================== SERVICE =================== --}}
        @include('forecasting._service_section', [
            'services' => $services,
            'vendors' => $vendors,
            'existingServices' => $forecasting->services,
        ])

        {{-- =================== BARANG =================== --}}
        @include('forecasting._barang_section', [
            'barangs' => $barangs,
            'existingBarangs' => $forecasting->barangs,
        ])

        {{-- ================= SPREADSHEET ================= --}}

        <div class="bg-white rounded-2xl border border-primary-100 shadow-sm">

            <div class="px-6 py-5 border-b border-primary-100 flex items-center justify-between">

                <div>

                    <h2 class="text-lg font-semibold text-primary-900">
                        Spreadsheet Forecasting
                    </h2>

                    <p class="text-sm text-primary-500 mt-1">
                        Edit spreadsheet forecasting.
                    </p>

                </div>

            </div>

            <div class="p-6">

                <div
                    id="forecasting-spreadsheet"
                    style="width:100%; height:700px;">
                </div>

                <input
                    type="hidden"
                    name="spreadsheet_json"
                    id="spreadsheet_json"
                    value="{{ old('spreadsheet_json', $forecasting->spreadsheet_json) }}">

            </div>

        </div>

        {{-- ================= CATATAN ================= --}}

        <div class="bg-white rounded-2xl border border-primary-100 shadow-sm">

            <div class="px-6 py-5 border-b border-primary-100">

                <h2 class="text-lg font-semibold text-primary-900">
                    Catatan
                </h2>

            </div>

            <div class="p-6">

                <textarea
                    name="catatan"
                    rows="5"
                    class="w-full px-4 py-3 bg-primary-50 border border-primary-200 rounded-xl text-primary-900 focus:outline-none focus:border-accent text-[14px]"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan', $forecasting->catatan) }}</textarea>

            </div>

        </div>

        {{-- ================= ACTION ================= --}}

        <div class="flex items-center justify-end gap-3">

            <a href="{{ route('calon_pelanggan_corporate.show', [
                'id' => $pelanggan->id,
                'tab' => 'forecasting'
            ]) }}"
            class="px-5 py-2.5 bg-white border border-primary-200 rounded-xl font-bold text-primary-700 hover:bg-primary-50 transition">

                Batal

            </a>

            <button
                id="btnUpdateForecasting"
                type="submit"
                onclick="document.getElementById('forecastingActionInput').value = 'save';"
                class="px-5 py-2.5 bg-accent text-white rounded-xl font-bold shadow hover:opacity-90 transition flex items-center gap-2">

                <svg class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2.5">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>

                </svg>

                Simpan Perubahan

            </button>

            @if($canAjukanFinance && $forecasting->status === 'dibuat')
            <button
                type="button"
                onclick="konfirmasiAjukanFinance()"
                class="px-5 py-2.5 bg-primary-900 text-white rounded-xl font-bold shadow hover:opacity-90 transition flex items-center gap-2">

                <svg class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2.5">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>

                </svg>

                Simpan & Ajukan ke Finance

            </button>
            @endif

            @if($isFinance && $forecasting->status === 'diajukan')
            <button
                type="button"
                onclick="konfirmasiKembalikan()"
                class="px-5 py-2.5 bg-red-50 text-red-600 rounded-xl font-bold shadow hover:bg-red-100 transition flex items-center gap-2">
                Kembalikan untuk Diedit
            </button>

            <button
                type="button"
                onclick="konfirmasiSetujui()"
                class="px-5 py-2.5 bg-emerald-600 text-white rounded-xl font-bold shadow hover:opacity-90 transition flex items-center gap-2">

                <svg class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2.5">

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>

                </svg>

                Setujui & Buat Proposal Teknis

            </button>
            @endif

        </div>

    </div>

</form>

<script>
    // Konfirmasi sebelum mengajukan forecasting ke Finance. Setelah ini,
    // forecasting terkunci (hanya Finance yang bisa mengedit/menyetujui).
    function konfirmasiAjukanFinance() {
        Swal.fire({
            title: 'Ajukan ke Finance?',
            html: 'Perubahan forecasting akan disimpan dan diajukan ke Finance untuk direview. Setelah diajukan, forecasting ini tidak bisa diedit lagi kecuali oleh Finance.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: 'var(--color-accent)',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Ajukan',
            cancelButtonText: 'Periksa Lagi'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('forecastingActionInput').value = 'ajukan_finance';
                document.getElementById('forecasting-form').requestSubmit();
            }
        });
    }

    // Finance menyetujui forecasting: perubahan (kalau ada) ikut tersimpan,
    // status jadi disetujui, dan Proposal Teknis otomatis dibuat.
    function konfirmasiSetujui() {
        Swal.fire({
            title: 'Setujui Forecasting Ini?',
            html: 'Perubahan yang belum disimpan akan ikut disimpan. Proposal Teknis akan otomatis dibuat dari forecasting ini dan menunggu review Admin.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Setujui',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('forecastingActionInput').value = 'approve';
                document.getElementById('forecasting-form').requestSubmit();
            }
        });
    }

    // Finance mengembalikan forecasting ke status Dibuat supaya Admin/Marketing
    // bisa mengedit lagi.
    function konfirmasiKembalikan() {
        Swal.fire({
            title: 'Kembalikan untuk Diedit?',
            html: 'Forecasting akan dikembalikan ke status Dibuat supaya Admin/Marketing bisa mengedit lagi. Gunakan kolom Catatan pada form untuk menjelaskan alasannya sebelum mengirim.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Kembalikan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('forecastingActionInput').value = 'kembalikan';
                document.getElementById('forecasting-form').requestSubmit();
            }
        });
    }
</script>

{{-- <script>
document.getElementById('forecasting-form').addEventListener('submit', function (e) {

    const btn = document.getElementById('btnUpdateForecasting');

    if (btn.disabled) {
        e.preventDefault();
        return;
    }

    btn.disabled = true;

    btn.classList.add(
        'opacity-70',
        'cursor-not-allowed',
        'pointer-events-none'
    );

    btn.innerHTML = `
        <svg class="animate-spin h-4 w-4"
             fill="none"
             viewBox="0 0 24 24">

            <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4">
            </circle>

            <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
            </path>

        </svg>

        Mengupdate...
    `;

});

</script> --}}

@endsection