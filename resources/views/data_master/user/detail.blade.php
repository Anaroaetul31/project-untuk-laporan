@extends('layouts.app')

@section('title', 'Detail User')

@section('content')

<div class="flex flex-col gap-6">

    @if(session('success'))
    <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-200 px-4 py-3 rounded-xl">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 px-4 py-3 rounded-xl">
        {{ session('error') }}
    </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between mb-2">

        <div class="flex items-center gap-4">

            <a href="{{ route('user.index') }}"
                class="w-10 h-10 rounded-xl border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 flex items-center justify-center hover:bg-primary-100 dark:hover:bg-primary-800 transition">

                <svg class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 19l-7-7 7-7"/>

                </svg>

            </a>

            <div>

                <h1 class="text-2xl font-bold text-primary-900 dark:text-white">
                    Detail User
                </h1>

                <p class="text-sm text-primary-500 dark:text-primary-400">
                    Lihat informasi lengkap akun pengguna.
                </p>

            </div>

        </div>

        <div class="flex items-center gap-3">

            <a href="{{ route('user.index') }}"
                class="px-5 py-2.5 rounded-xl border border-primary-300 dark:border-primary-700 bg-white dark:bg-primary-900 font-semibold hover:bg-primary-100 dark:hover:bg-primary-800 transition">

                Kembali

            </a>

            <a href="{{ route('user.edit',$user->id) }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-accent text-white font-semibold hover:opacity-90 transition">
                            
                <svg class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    stroke-width="2">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>

                </svg>

                Edit User

            </a>

        </div>

    </div>

    {{-- Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Card Avatar --}}
        <div class="lg:col-span-1">

            <div class="bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-2xl shadow-sm p-6 sticky top-6">

                <div class="flex flex-col items-center gap-2">

                    <img
                        src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1e1e2d&color=fff&size=220"
                        class="w-32 h-32 rounded-full shadow-lg"
                        alt="Avatar">

                    <h2 class="mt-6 text-xl font-bold text-primary-900 dark:text-white text-center">
                        {{ $user->name }}
                    </h2>

                    <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">
                        {{ '@'.$user->username }}
                    </p>

                    <div class="mt-5">

                        @if($user->status == 'Aktif')

                            <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 text-sm font-semibold">

                                <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>

                                Aktif

                            </span>

                        @else

                            <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 text-sm font-semibold">

                                <span class="w-2 h-2 rounded-full bg-red-500 mr-2"></span>

                                Nonaktif

                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

        {{-- Informasi --}}
        <div class="lg:col-span-2">

            <div class="bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-2xl shadow-sm">

                <div class="px-6 py-5 border-b border-primary-100 dark:border-primary-800">

                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">

                        Informasi User

                    </h3>

                </div>

                <div class="p-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Nama Lengkap
                            </label>

                            <div class="mt-2 text-[15px] font-semibold text-primary-900 dark:text-white">
                                {{ $user->name }}
                            </div>

                        </div>

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Username
                            </label>

                            <div class="mt-2 text-[15px] font-semibold text-primary-900 dark:text-white">
                                {{ $user->username }}
                            </div>

                        </div>

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Email
                            </label>

                            <div class="mt-2 text-[15px] font-semibold text-primary-900 dark:text-white">
                                {{ $user->email }}
                            </div>

                        </div>

                        @if(auth()->user()->hasRole('Super Admin'))

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Password
                            </label>

                            <div class="mt-2 flex items-center gap-3">

                                <span id="passwordText"
                                    class="text-[15px] font-semibold text-primary-900 dark:text-white">
                                    ••••••••••
                                </span>

                                <button
                                    type="button"
                                    onclick="togglePassword()"
                                    class="text-primary-400 hover:text-primary-700">

                                    <svg class="w-5 h-5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        stroke-width="2">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>

                                        <circle cx="12" cy="12" r="3"/>

                                    </svg>

                                </button>

                            </div>

                        </div>

                        @endif

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Status
                            </label>

                            <div class="mt-2">

                                @if($user->status=='Aktif')

                                    <span class="px-3 py-1 rounded-lg bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 text-sm font-semibold">
                                        Aktif
                                    </span>

                                @else

                                    <span class="px-3 py-1 rounded-lg bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 text-sm font-semibold">
                                        Nonaktif
                                    </span>

                                @endif

                            </div>

                        </div>

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Role / Jabatan
                            </label>

                            <div class="mt-2">
                                @forelse($user->roles as $role)

                                    <span class="inline-flex px-3 py-1 rounded-lg bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200 text-sm font-semibold mr-2 mb-2">
                                        {{ $role->name }}
                                    </span>

                                @empty

                                    <span class="text-primary-400">
                                        Tidak memiliki role
                                    </span>

                                @endforelse
                            </div>

                        </div>

                        {{-- <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Terdaftar
                            </label>

                            <div class="mt-2 text-[15px] font-semibold text-primary-900 dark:text-white">
                                {{ $user->created_at->format('d F Y H:i') }}
                            </div>

                        </div>

                        <div>

                            <label class="text-xs uppercase tracking-wider text-primary-400 font-bold">
                                Terakhir Diubah
                            </label>

                            <div class="mt-2 text-[15px] font-semibold text-primary-900 dark:text-white">
                                {{ $user->updated_at->format('d F Y H:i') }}
                            </div>

                        </div> --}}

                    </div>

                </div>

            </div>

                            {{-- Hak Akses --}}
                <div class="mt-10 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-2xl shadow-sm">

                    <div class="px-6 py-5 border-b border-primary-100 dark:border-primary-800">

                        <h3 class="text-lg font-bold text-primary-900 dark:text-white">
                            Hak Akses (Permission)
                        </h3>

                        <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">
                            Permission yang dimiliki user baik dari Role maupun Direct Permission.
                        </p>

                    </div>

                    <div class="p-6">

                        @php
                            $permissions = $user->getAllPermissions()->groupBy('modul');
                        @endphp

                        @forelse($permissions as $modul => $items)

                            <div class="mb-6 last:mb-0">

                                <div class="flex items-center justify-between mb-3">

                                    <h4 class="text-sm font-bold text-primary-900 dark:text-white">

                                        @if($modul)

                                            <span class="px-3 py-1 rounded-lg bg-primary-100 dark:bg-primary-800">
                                                {{ $modul }}
                                            </span>

                                        @else

                                            <span class="px-3 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                                                Tanpa Modul
                                            </span>

                                        @endif

                                    </h4>

                                    <span class="text-xs text-primary-400">
                                        {{ $items->count() }} Permission
                                    </span>

                                </div>

                                <div class="flex flex-wrap gap-2">

                                    @foreach($items as $permission)

                                        <span
                                            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 text-sm font-medium text-primary-800 dark:text-primary-200">

                                            <svg class="w-4 h-4 text-green-500"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M5 13l4 4L19 7"/>

                                            </svg>

                                            {{ $permission->name }}

                                        </span>

                                    @endforeach

                                </div>

                            </div>

                        @empty

                            <div class="text-center py-10">

                                <svg class="w-12 h-12 mx-auto text-primary-300 dark:text-primary-700 mb-3"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6M7 8h10M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>

                                </svg>

                                <p class="text-primary-400">
                                    User belum memiliki permission.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

const realPassword = @json($password);

let showPassword = false;

function togglePassword()
{
    const text = document.getElementById('passwordText');

    showPassword = !showPassword;

    text.innerText = showPassword
        ? realPassword
        : '••••••••••';
}

</script>

@endsection

