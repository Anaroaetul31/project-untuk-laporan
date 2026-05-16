@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col gap-6">

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <div class="xl:col-span-2 flex flex-col gap-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
                    <div class="w-12 h-12 bg-primary-50 dark:bg-primary-800 rounded-full flex items-center justify-center mb-6 text-primary-900 dark:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <p class="text-[15px] font-medium text-primary-500 dark:text-primary-400 mb-1">Customers</p>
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
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    </div>
                    <p class="text-[15px] font-medium text-primary-500 dark:text-primary-400 mb-1">Orders</p>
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
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Monthly Sales</h3>
                    <button class="text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
                    </button>
                </div>

                <div class="relative h-48 w-full flex items-end">
                    <div class="absolute inset-0 flex flex-col justify-between text-xs text-primary-400 dark:text-primary-500 font-medium">
                        <div class="flex items-center w-full"><span class="w-8">400</span><div class="flex-1 border-b border-primary-50 dark:border-primary-800 ml-2"></div></div>
                        <div class="flex items-center w-full"><span class="w-8">300</span><div class="flex-1 border-b border-primary-50 dark:border-primary-800 ml-2"></div></div>
                        <div class="flex items-center w-full"><span class="w-8">200</span><div class="flex-1 border-b border-primary-50 dark:border-primary-800 ml-2"></div></div>
                        <div class="flex items-center w-full"><span class="w-8">100</span><div class="flex-1 border-b border-primary-50 dark:border-primary-800 ml-2"></div></div>
                        <div class="flex items-center w-full"><span class="w-8">0</span><div class="flex-1 border-b border-primary-50 dark:border-primary-800 ml-2"></div></div>
                    </div>
                    <div class="relative z-10 w-full pl-10 h-[calc(100%-8px)] flex items-end justify-between px-2">
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 35%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 90%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 45%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 70%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 40%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 45%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 65%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 25%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 50%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 95%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 65%;"></div>
                        <div class="w-3.5 sm:w-5 bg-accent rounded-t-sm hover:opacity-80 cursor-pointer" style="height: 25%;"></div>
                    </div>
                </div>
                <div class="flex justify-between pl-10 px-2 mt-4 text-[11px] font-semibold text-primary-400 dark:text-primary-500">
                    <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span>
                    <span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
                </div>
            </div>

        </div>

        <div class="xl:col-span-1 bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex flex-col justify-between transition-colors duration-300">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Monthly Target</h3>
                    <button class="text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
                    </button>
                </div>
                <p class="text-[13px] text-primary-400 dark:text-primary-500 font-medium">Target you've set for each month</p>
            </div>

            <div class="relative w-full max-w-[280px] mx-auto mt-8 mb-4">
                <svg viewBox="0 0 100 50" class="w-full h-auto overflow-visible drop-shadow-md">
                    <path d="M 10 50 A 40 40 0 0 1 90 50" fill="none" class="stroke-primary-100 dark:stroke-primary-800" stroke-width="8" stroke-linecap="round" />
                    <path d="M 10 50 A 40 40 0 0 1 90 50" fill="none" class="stroke-accent" stroke-width="8" stroke-linecap="round" stroke-dasharray="125.6" stroke-dashoffset="30" />
                </svg>
                
                <div class="absolute bottom-2 left-0 right-0 text-center flex flex-col items-center">
                    <span class="text-3xl font-extrabold text-primary-900 dark:text-white">75.55%</span>
                    <span class="text-xs font-bold text-green-600 bg-green-50 dark:bg-green-900/20 dark:text-green-400 px-2 py-0.5 rounded mt-1">+10%</span>
                </div>
            </div>

            <div class="text-center mb-8 px-4">
                <p class="text-[14px] text-primary-500 dark:text-primary-400 leading-relaxed font-medium">
                    You earn <span class="text-primary-900 dark:text-white font-bold">$3287</span> today, it's higher than last month. Keep up your good work!
                </p>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center pt-6 border-t border-primary-50 dark:border-primary-800">
                <div>
                    <p class="text-xs text-primary-400 dark:text-primary-500 font-semibold mb-1">Target</p>
                    <p class="text-[15px] font-bold text-primary-900 dark:text-white flex items-center justify-center gap-1">
                        $20K <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-primary-400 dark:text-primary-500 font-semibold mb-1">Revenue</p>
                    <p class="text-[15px] font-bold text-primary-900 dark:text-white flex items-center justify-center gap-1">
                        $20K <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-primary-400 dark:text-primary-500 font-semibold mb-1">Today</p>
                    <p class="text-[15px] font-bold text-primary-900 dark:text-white flex items-center justify-center gap-1">
                        $20K <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                    </p>
                </div>
            </div>
        </div>

    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 transition-colors duration-300">
        <div>
            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Statistics</h3>
            <p class="text-[14px] text-primary-500 dark:text-primary-400 mt-0.5">Target you've set for each month</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex bg-primary-50 dark:bg-primary-800 p-1 rounded-xl">
                <button class="px-4 py-1.5 text-[13px] font-bold bg-white dark:bg-primary-700 text-primary-900 dark:text-white rounded-lg shadow-sm">Monthly</button>
                <button class="px-4 py-1.5 text-[13px] font-semibold text-primary-500 dark:text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors">Quarterly</button>
                <button class="px-4 py-1.5 text-[13px] font-semibold text-primary-500 dark:text-primary-400 hover:text-primary-900 dark:hover:text-white transition-colors">Annually</button>
            </div>
            
            <button class="flex items-center gap-2 px-4 py-1.5 border border-primary-200 dark:border-primary-700 rounded-xl text-[13px] font-semibold text-primary-700 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">
                <svg class="w-4 h-4 text-primary-400 dark:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                May 09 to May 15
            </button>
        </div>
    </div>

</div>
@endsection