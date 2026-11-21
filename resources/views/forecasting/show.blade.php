@extends('layouts.app')

@section('title', 'Detail Forecasting')

@section('content')

@php
    $pelanggan = $forecasting->pelanggan;

    $pic = optional($pelanggan->pics->first());

    $layanan = $forecasting->services
        ->pluck('service.nama_service')
        ->filter()
        ->implode(', ');
@endphp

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
                    Detail Analisa Kelayakan Bisnis
                </h1>

                <p class="text-sm text-primary-500">
                    Budget Activity Request
                </p>

            </div>

        </div>

        @if($forecasting->status === 'dibuat' || ($forecasting->status === 'diajukan' && auth()->user()->hasRole(['Finance HO', 'Super Admin'])))
        <div class="flex items-center gap-3">

            <a href="{{ route('calon_pelanggan_corporate.show', [
                'id' => $pelanggan->id,
                'tab' => 'forecasting'
            ]) }}"
                class="px-5 py-2.5 bg-white border border-primary-200 rounded-xl
                    font-bold text-primary-700 hover:bg-primary-50 transition">

                Kembali

            </a>

            <a href="{{ route('forecasting.edit', $forecasting) }}"
                class="px-5 py-2.5 bg-accent text-white rounded-xl
                    font-bold shadow hover:opacity-90 transition
                    flex items-center gap-2">

                <svg class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>

                </svg>

                Edit Forecasting

            </a>

        </div>
        @endif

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
                            No. Prospek Client
                        </label>

                        <div class="mt-1 font-semibold">
                            {{ $pelanggan->id }}
                        </div>

                    </div>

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
                        </label>

                        <div class="mt-1 font-semibold">
                            {{ $forecasting->masa_kontrak }}
                            {{ optional($forecasting->masaKontrakSatuan)->nama_satuan }}
                        </div>

                    </div>

                    <div>

                        <label class="text-xs uppercase tracking-wider text-primary-500">
                            Status
                        </label>

                        <div class="mt-2">

                            @switch($forecasting->status)

                                @case('dibuat')
                                    <span class="px-3 py-1 rounded-full bg-primary-100 text-primary-700 text-sm">
                                        Dibuat
                                    </span>
                                    @break

                                @case('diajukan')
                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">
                                        Diajukan ke Finance
                                    </span>
                                    @break

                                @case('disetujui')
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                                        Disetujui
                                    </span>
                                    @break

                                @case('revisi')
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
                                        Revisi
                                    </span>
                                    @break

                                @default
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm">
                                        {{ ucfirst($forecasting->status) }}
                                    </span>

                            @endswitch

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

    {{-- ================= INFORMASI SERVICE ================= --}}
    <div class="overflow-hidden rounded-xl border border-primary-100">
        <table class="min-w-full text-sm">
            <thead class="bg-primary-50">
                <tr class="text-primary-700">
                    <th class="w-14 px-4 py-3 text-center font-semibold">No</th>
                    <th class="px-4 py-3 text-center font-semibold">Service</th>
                    <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
                    <th class="px-4 py-3 text-left font-semibold">Vendor</th>
                    <th class="px-4 py-3 text-center font-semibold">HPP</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-primary-100 bg-white">
                @forelse($forecasting->services as $service)
                    <tr class="hover:bg-primary-50 transition-colors">
                        <td class="px-4 py-3 text-center font-medium text-primary-500">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3">
                            <div class="font-semibold text-primary-900">
                                {{ optional($service->service)->nama_service }}
                            </div>
                        </td>

                        <td class="px-4 py-3 text-primary-600">
                            {{ $service->deskripsi ?: '-' }}
                        </td>

                        <td class="px-4 py-3">
                            @if($service->vendor)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-primary-100 text-primary-700 text-xs font-medium">
                                    {{ $service->vendor->nama_vendor }}
                                </span>
                            @else
                                <span class="text-primary-400">-</span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-right font-bold text-primary-900 whitespace-nowrap">
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-primary-400">
                            Belum ada service.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ================= INFORMASI BARANG ================= --}}
    <div class="overflow-hidden rounded-xl border border-primary-100">

        <table class="min-w-full text-sm">

            <thead class="bg-primary-50">
                <tr class="text-primary-700">
                    <th class="w-14 px-4 py-3 text-center font-semibold">No</th>
                    <th class="px-4 py-3 text-left font-semibold">Barang</th>
                    <th class="w-54 px-4 py-3 text-center font-semibold">Jumlah</th>
                    <th class="px-4 py-3 text-center font-semibold">Keterangan</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-primary-100 bg-white">

                @forelse($forecasting->barangs as $barang)

                    <tr class="hover:bg-primary-50 transition-colors">

                        <td class="px-4 py-3 text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-4 py-3 font-semibold text-primary-900">
                            {{ optional($barang->barang)->nama_barang }}
                        </td>

                        <td class="px-4 py-3 text-center">
                            {{ $barang->jumlah }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $barang->keterangan ?: '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="px-4 py-8 text-center text-primary-400">

                            Belum ada barang.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- ================= SPREADSHEET ================= --}}

    <div class="bg-white rounded-2xl border border-primary-100 shadow-sm">

        <div class="px-6 py-5 border-b border-primary-100">

            <h2 class="text-lg font-semibold text-primary-900">
                Spreadsheet Forecasting
            </h2>

            <p class="text-sm text-primary-500 mt-1">
                Tampilan spreadsheet forecasting.
            </p>

        </div>

        <div class="p-6">

            <script>
                window.savedSpreadsheet = @json($forecasting->spreadsheet_json);
                window.isForecastingReadOnly = true;
            </script>

            <div
                id="forecasting-spreadsheet"
                style="width:100%; height:700px;">
            </div>

            <input
                type="hidden"
                id="spreadsheet_json"
                value="{{ $forecasting->spreadsheet_json }}">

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

            @if($forecasting->catatan)

                <div class="whitespace-pre-line text-primary-900 -mt-5">
                    {{ $forecasting->catatan }}
                </div>

            @else

                <div class="text-primary-400 italic">
                    Tidak ada catatan.
                </div>

            @endif

        </div>

    </div>

    {{-- ================= INFORMASI SISTEM ================= --}}

    {{-- <div class="bg-white rounded-2xl border border-primary-100 shadow-sm">

        <div class="px-6 py-5 border-b border-primary-100">

            <h2 class="text-lg font-semibold text-primary-900">
                Informasi Sistem
            </h2>

        </div>

        <div class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <label class="text-xs uppercase tracking-wider text-primary-500">
                        Dibuat Oleh
                    </label>

                    <div class="mt-1 font-semibold">
                        {{ optional($forecasting->creator)->name ?? '-' }}
                    </div>

                </div>

                <div>

                    <label class="text-xs uppercase tracking-wider text-primary-500">
                        Dibuat Pada
                    </label>

                    <div class="mt-1 font-semibold">
                        {{ optional($forecasting->created_at)->format('d F Y H:i') }}
                    </div>

                </div>

                <div>

                    <label class="text-xs uppercase tracking-wider text-primary-500">
                        Terakhir Diubah
                    </label>

                    <div class="mt-1 font-semibold">
                        {{ optional($forecasting->updated_at)->format('d F Y H:i') }}
                    </div>

                </div>

            </div>

        </div>

    </div> --}}

</div>

@endsection