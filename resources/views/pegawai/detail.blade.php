@extends('layouts.app')

@section('title', 'Detail Pegawai')

@section('content')
<div class="flex flex-col gap-6 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

        <div class="flex items-center gap-4">

            <a href="{{ route('pegawai.index') }}"
                class="w-10 h-10 flex items-center justify-center bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 rounded-xl shadow-sm hover:bg-primary-50 dark:hover:bg-primary-800 transition">

                <svg class="w-5 h-5 text-primary-600 dark:text-primary-300"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15 19l-7-7 7-7"/>
                </svg>

            </a>

            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white">
                    Detail Pegawai
                </h1>

                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">
                    Lihat informasi lengkap pegawai.
                </p>
            </div>

        </div>

        <div class="flex items-center gap-3">

            <a href="{{ route('pegawai.index') }}"
                class="px-5 py-2.5 bg-white dark:bg-primary-900 text-primary-700 dark:text-primary-300 border border-primary-200 dark:border-primary-700 rounded-xl font-bold hover:bg-primary-50 dark:hover:bg-primary-800 transition">

                Kembali

            </a>

            <a href="{{ route('pegawai.edit', $pegawai->id) }}"
                class="px-5 py-2.5 bg-accent text-white rounded-xl font-bold shadow hover:opacity-90 transition flex items-center gap-2">

                <svg class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>

                </svg>

                Edit Pegawai

            </a>

        </div>

    </div>

<div>

        

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ========================= --}}
            {{-- KOLOM KIRI --}}
            {{-- ========================= --}}

            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

                    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">

                        <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">
                            Informasi Pegawai
                        </h3>

                    </div>

                    <div class="p-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16">

                            {{-- KOLOM KIRI --}}
                            <div>

                                <div class="space-y-1 mb-6">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-500 dark:text-primary-400">
                                        Nama Pegawai
                                    </p>

                                    <p class="text-base font-semibold text-primary-900 dark:text-white">
                                        {{ $pegawai->nama }}
                                    </p>
                                </div>

                                <div class="space-y-1 mb-6">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-500 dark:text-primary-400">
                                        Jabatan
                                    </p>

                                    <p class="text-base font-semibold text-primary-900 dark:text-white">
                                        {{ $pegawai->user->getRoleNames()->first() }}
                                    </p>
                                </div>

                                <div class="space-y-1">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-500 dark:text-primary-400">
                                        Nomor HP
                                    </p>

                                    <p class="text-base font-semibold text-primary-900 dark:text-white">
                                        +62 {{ preg_replace('/^62/', '', $pegawai->no_hp) }}
                                    </p>
                                </div>

                            </div>

                            {{-- KOLOM KANAN --}}
                            <div>

                                <div class="space-y-1 mb-6">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-500 dark:text-primary-400">
                                        NIP
                                    </p>

                                    <p class="text-base font-semibold text-primary-900 dark:text-white">
                                        {{ $pegawai->nip }}
                                    </p>
                                </div>

                                <div class="space-y-1 mb-6">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-500 dark:text-primary-400">
                                        Wilayah Pelayanan
                                    </p>

                                    <p class="text-base font-semibold text-primary-900 dark:text-white">
                                        {{ $pegawai->wilayah->zone_name }}
                                    </p>
                                </div>

                                <div class="space-y-1">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-primary-500 dark:text-primary-400">
                                        Status Pegawai
                                    </p>

                                    <div class="pt-1">
                                        @if($pegawai->is_active)

                                            <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                Aktif
                                            </span>

                                        @else

                                            <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                                Nonaktif
                                            </span>

                                        @endif
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="border-t border-primary-100 dark:border-primary-800 mt-10 pt-6">

                            <div class="space-y-1">

                                <p class="text-xs font-semibold uppercase tracking-wider text-primary-500 dark:text-primary-400">
                                    Alamat
                                </p>

                                <p class="text-base leading-7 text-primary-900 dark:text-white whitespace-pre-line">
                                    {{ $pegawai->alamat }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Informasi User --}}
                {{-- <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

                    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">

                        <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">
                            Informasi User
                        </h3>

                    </div>

                    <div class="p-6 space-y-6">

                        <div>

                            <p class="text-xs uppercase tracking-wider text-primary-500">
                                Username
                            </p>

                            <p class="mt-2 font-semibold text-primary-900 dark:text-white">
                                {{ $pegawai->user->username }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs uppercase tracking-wider text-primary-500">
                                Email
                            </p>

                            <p class="mt-2 font-semibold text-primary-900 dark:text-white">
                                {{ $pegawai->user->email }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs uppercase tracking-wider text-primary-500">
                                Role
                            </p>

                            <p class="mt-2 font-semibold text-primary-900 dark:text-white">
                                {{ $pegawai->user->getRoleNames()->first() }}
                            </p>

                        </div>

                        <div>

                            <p class="text-xs uppercase tracking-wider text-primary-500">
                                Status User
                            </p>

                            <div class="mt-2">

                                @if($pegawai->user->status == 'Aktif')

                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 text-sm font-semibold">
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 text-sm font-semibold">
                                        Nonaktif
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                </div> --}}

            </div>
            

            {{-- ========================= --}}
            {{-- KOLOM KANAN --}}
            {{-- ========================= --}}

            <div class="lg:col-span-1 space-y-6">

                {{-- Foto Pegawai --}}
                <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

                    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                        <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">
                            Foto Pegawai
                        </h3>
                    </div>

                    <div class="p-6">

                        @if($pegawai->foto)

                            <img
                                src="{{ asset('storage/' . $pegawai->foto) }}"
                                alt="Foto Pegawai"
                                class="w-full aspect-square object-cover rounded-2xl border border-primary-200 dark:border-primary-700 shadow">

                        @else

                            <div class="aspect-square flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-primary-300 dark:border-primary-700">

                                <svg class="w-12 h-12 text-primary-300 mb-3"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                                </svg>

                                <span class="text-sm text-primary-400">
                                    Foto tidak tersedia
                                </span>

                            </div>

                        @endif

                    </div>

                </div>

                {{-- Tanda Tangan --}}
                <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

                    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/30">
                        <h3 class="text-[15px] font-bold text-primary-900 dark:text-white">
                            Tanda Tangan
                        </h3>
                    </div>

                    <div class="p-6">

                        @if($pegawai->ttd)

                            <div class="bg-white rounded-xl border border-primary-200 dark:border-primary-700 p-5">

                                <img
                                    src="{{ asset('storage/' . $pegawai->ttd) }}"
                                    alt="TTD"
                                    class="w-full h-32 object-contain">

                            </div>

                        @else

                            <div class="h-40 flex items-center justify-center rounded-xl border-2 border-dashed border-primary-300 dark:border-primary-700">

                                <span class="text-sm text-primary-400">
                                    Tanda tangan tidak tersedia
                                </span>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection