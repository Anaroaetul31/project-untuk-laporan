@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            </div>
            Semua Notifikasi
        </h2>
        
        <div class="space-y-4">
            <!-- Item 1 -->
            <div class="flex gap-4 p-5 rounded-xl border border-slate-100 bg-slate-50 hover:bg-white hover:border-slate-200 hover:shadow-sm transition-all">
                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1">Absensi Masuk Berhasil</h4>
                    <p class="text-xs text-slate-500">Anda telah berhasil melakukan absensi masuk (Check-In) pada pukul 08:00 WIB di lokasi Menara Astra Lt. 24. Presensi tercatat tepat waktu sesuai dengan toleransi yang ditetapkan.</p>
                    <span class="text-[10px] font-medium text-slate-400 mt-2 block">Hari ini, 08:00 WIB</span>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="flex gap-4 p-5 rounded-xl border border-slate-100 hover:bg-slate-50 transition-all opacity-80">
                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1">Pengumuman HRD: Pembaruan Kebijakan WFO/WFH</h4>
                    <p class="text-xs text-slate-500">Kepada seluruh karyawan Divisi Teknologi & Inovasi, terdapat pembaruan jadwal WFO untuk bulan depan. Silakan periksa email Anda atau kunjungi halaman dokumen internal untuk detail selengkapnya.</p>
                    <span class="text-[10px] font-medium text-slate-400 mt-2 block">Kemarin, 14:30 WIB</span>
                </div>
            </div>
            
            <!-- Item 3 -->
            <div class="flex gap-4 p-5 rounded-xl border border-slate-100 hover:bg-slate-50 transition-all opacity-80">
                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800 mb-1">Slip Gaji Bulan Lalu Tersedia</h4>
                    <p class="text-xs text-slate-500">Slip gaji Anda untuk periode bulan lalu sudah dapat diunduh melalui modul Penggajian. Jika terdapat perbedaan perhitungan lembur, silakan hubungi bagian Finance.</p>
                    <span class="text-[10px] font-medium text-slate-400 mt-2 block">5 hari yang lalu, 09:00 WIB</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
