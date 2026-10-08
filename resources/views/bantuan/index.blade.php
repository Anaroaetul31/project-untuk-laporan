@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Beautiful Header Banner -->
    <div class="relative bg-emerald-600 rounded-3xl p-8 overflow-hidden shadow-sm">
        <!-- Decorative Elements -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 w-full">
            <!-- Left Side -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-3xl font-extrabold text-white mb-2 tracking-tight leading-tight">Pusat Bantuan & Panduan</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-xl mb-6">
                    Temukan panduan penggunaan aplikasi, artikel bantuan, dan FAQ seputar sistem.
                </div>
                
                <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm border border-white/20 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                    <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Modul Bantuan Segera Meluncur.</span>
                </div>
            </div>
            
            <!-- Right Side Image/Illustration -->
            <div class="w-full lg:w-[320px] shrink-0 mt-4 lg:mt-0 relative group">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-2xl transform rotate-3 scale-[1.02] opacity-20 group-hover:rotate-6 transition-transform duration-500"></div>
                <div class="relative bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-2xl flex flex-col items-center justify-center min-h-[160px]">
                    <svg class="w-16 h-16 text-emerald-100 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-white font-bold text-sm">Dokumentasi</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Placeholder Content -->
    <div class="bg-white rounded-2xl border border-slate-200 p-12 flex flex-col items-center justify-center text-center">
        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-2">Pusat Bantuan Masih Kosong</h3>
        <p class="text-slate-500 text-sm max-w-md">Materi panduan dan artikel bantuan saat ini sedang disusun oleh tim operasional.</p>
    </div>
</div>
@endsection
