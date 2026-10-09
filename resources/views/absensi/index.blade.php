@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb & Top Actions -->
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
        <div>
            <div class="flex items-center text-xs font-bold text-slate-400 tracking-wider mb-2 uppercase" style="font-size: 10px;">
                <span>Perusahaan</span>
                <svg class="w-3 h-3 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span>Presensi SDM</span>
                <svg class="w-3 h-3 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-emerald-600">Deteksi Biometrik AI & GPS</span>
            </div>
            <div class="flex items-center space-x-3 mb-2">
                <h2 class="text-2xl font-bold text-slate-800">Absensi Wajah & Verifikasi Biometrik</h2>
                <span class="bg-slate-900 text-emerald-400 font-bold px-2 py-1 rounded tracking-wider border border-slate-700" style="font-size: 10px;">ENTERPRISE BIOMETRIC</span>
            </div>
            <div class="flex items-center text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100 inline-flex">
                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Enkripsi Liveness AI SHA-256 Terverifikasi
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <button class="bg-white border border-slate-200 text-slate-600 text-xs font-bold px-4 py-2 rounded-full flex items-center shadow-sm hover:bg-slate-50 transition-colors">
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse mr-2"></div>
                Sistem Realtime 100% Aktif
            </button>
            <button class="bg-white border border-slate-200 text-slate-600 text-xs font-bold px-4 py-2 rounded-full flex items-center shadow-sm hover:bg-slate-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Bantuan Presensi
            </button>
        </div>
    </div>

    <!-- Dark Green Banner -->
    <div class="rounded-2xl p-6 relative overflow-hidden shadow-xl text-white" style="background-color: #0f3d2e;">
        <!-- Background Decorative Pattern (Simulated map/grid) -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <!-- Top Badges -->
                <div class="flex items-center space-x-4 mb-4">
                    <span class="text-emerald-300 text-[13px] font-bold px-3 py-1 rounded-full flex items-center border" style="background-color: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3);">
                        <div class="w-1.5 h-1.5 bg-emerald-400 rounded-full mr-2"></div>
                        Liveness AI v4.2 &bull; Verified
                    </span>
                    <span class="font-mono font-medium" style="color: #94a3b8; font-size: 11px;">SHA256: 9f8a...3e41</span>
                </div>
                
                <!-- Time, Date, Shift -->
                <div class="flex items-center space-x-6">
                    <!-- Time -->
                    <div class="flex items-center space-x-4">
                        <h1 class="font-extrabold tracking-tight text-white leading-none" id="live-clock" style="font-size: 80px; font-feature-settings: 'tnum';">08:48:43</h1>
                        <span class="font-bold px-4 py-2 rounded-xl border" style="background-color: #0b2e22; color: #34d399; border-color: #115e41; font-size: 20px;">WIB</span>
                    </div>

                    <!-- Date & Shift -->
                    <div class="flex items-start space-x-6 pl-2">
                        <!-- Date -->
                        <div class="flex items-start">
                            <svg class="w-6 h-6 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #10b981; stroke-width: 1.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <div class="text-[15px] font-bold text-white leading-snug">
                                Kamis,<br>
                                24 Oktober<br>
                                2024
                            </div>
                        </div>
                        
                        <!-- Shift -->
                        <div class="flex flex-col text-[15px] font-bold leading-snug">
                            <div style="color: #34d399;">Shift</div>
                            <div class="flex items-center text-white">
                                <div class="w-1.5 h-1.5 rounded-full mr-2" style="background-color: #34d399;"></div>
                                Reguler
                            </div>
                            <div class="text-white ml-3.5">Pagi</div>
                        </div>
                    </div>
                </div>
                
                <p class="mt-6 max-w-2xl font-medium" style="color: #cbd5e1; font-size: 13px; line-height: 1.6;">
                    Verifikasi presensi berbasis AI Neural Face Recognition dengan sertifikasi anti-spoofing<br>biometrik 3D dan geolokasi terenkripsi.
                </p>
            </div>
            
            <div class="flex items-center space-x-3 p-3 rounded-xl backdrop-blur-sm border border-white/5" style="background-color: rgba(0,0,0,0.2);">
                <!-- Sensor Cahaya -->
                <div class="p-3 rounded-lg text-center border border-white/5" style="background-color: rgba(255,255,255,0.1); min-width: 100px;">
                    <svg class="w-5 h-5 text-yellow-400 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <div class="font-bold text-emerald-200 tracking-wider mb-1 uppercase" style="font-size: 9px;">Sensor Cahaya</div>
                    <div class="text-lg font-bold text-white leading-none">428 <span class="text-xs text-yellow-400">Lux</span></div>
                    <div class="text-emerald-400 mt-1" style="font-size: 9px;">optimal</div>
                </div>
                <!-- FPS -->
                <div class="p-3 rounded-lg text-center border border-white/5" style="background-color: rgba(255,255,255,0.1); min-width: 100px;">
                    <svg class="w-5 h-5 text-blue-400 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <div class="font-bold text-emerald-200 tracking-wider mb-1 uppercase" style="font-size: 9px;">FPS Pemindai</div>
                    <div class="text-lg font-bold text-white leading-none">60 <span class="text-xs text-blue-400">FPS</span></div>
                    <div class="text-emerald-400 mt-1" style="font-size: 9px;">real-time</div>
                </div>
                <!-- Akurasi -->
                <div class="p-3 rounded-lg text-center border border-white/5" style="background-color: rgba(255,255,255,0.1); min-width: 100px;">
                    <svg class="w-5 h-5 text-emerald-400 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <div class="font-bold text-emerald-200 tracking-wider mb-1 uppercase" style="font-size: 9px;">Akurasi AI</div>
                    <div class="text-lg font-bold text-white leading-none">99.6<span class="text-xs text-emerald-400">%</span></div>
                    <div class="text-emerald-400 mt-1" style="font-size: 9px;">Presisi Valid</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column: Camera -->
        <div class="lg:col-span-2 space-y-4">
            <!-- Tabs in a container -->
            <div style="display: flex; align-items: center; background-color: white; border-radius: 9999px; padding: 8px; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; width: 100%;">
                <button id="tab-masuk" style="flex: 1; display: flex; align-items: center; justify-content: center; background-color: #0c6a46; color: white; padding: 10px 24px; border-radius: 9999px; font-weight: bold; font-size: 14.5px; box-shadow: 0 4px 6px -1px rgba(12,106,70,0.2); transition: all 0.3s; cursor: pointer;">
                    <!-- Login icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px; stroke-width: 2.2px; margin-right: 10px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5h7a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-7m5-7H3m8-4l4 4l-4 4"></path>
                    </svg>
                    Presensi Masuk
                    <span style="background-color: #10b981; color: white; padding: 4px 10px; border-radius: 9999px; font-size: 10px; font-weight: 800; letter-spacing: 0.05em; margin-left: 12px; text-transform: uppercase;">Shift Pagi</span>
                </button>
                <button id="tab-pulang" style="flex: 1; display: flex; align-items: center; justify-content: center; background-color: transparent; color: #475569; padding: 10px 24px; border-radius: 9999px; font-weight: bold; font-size: 14.5px; transition: all 0.3s; cursor: pointer;">
                    <!-- Logout icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px; stroke-width: 2.2px; margin-right: 10px; color: #64748b;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 5h-7a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h7m-1-7h10m-4-4l4 4l-4 4"></path>
                    </svg>
                    Presensi Pulang
                    <span style="background-color: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 9999px; font-size: 10px; font-weight: 800; letter-spacing: 0.05em; margin-left: 12px; text-transform: uppercase;">Shift Sore</span>
                </button>
            </div>

            <!-- Camera Viewport -->
            <div class="bg-slate-900 overflow-hidden relative shadow-lg" style="height: 480px; border-radius: 24px;">
                <video id="webcam" autoplay muted playsinline class="w-full h-full object-cover transform scale-x-[-1] bg-slate-900"></video>
                <div id="camera-overlay" class="absolute inset-0 bg-slate-900 flex flex-col items-center justify-center text-white z-50 transition-opacity duration-500">
                    <svg class="animate-spin h-10 w-10 mb-4 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <p class="font-bold tracking-widest text-sm text-emerald-400">MEMUAT KAMERA BIOMETRIK...</p>
                </div>
                
                <!-- HUD Overlays -->
                <div class="absolute top-5 left-5 flex space-x-2">
                    <div class="backdrop-blur-md border font-bold px-3 py-1.5 rounded-full flex items-center" style="background-color: rgba(0, 0, 0, 0.6); border-color: rgba(255, 255, 255, 0.1); color: #34d399; font-size: 11px;">
                        <div class="w-2 h-2 bg-emerald-400 rounded-full mr-2"></div>
                        AI BIOMETRIK AKTIF <span class="mx-2" style="color: #64748b;">|</span> <span style="color: #94a3b8;">60 FPS</span>
                    </div>
                </div>
                
                <div class="absolute top-5 right-5">
                    <div class="text-white font-bold px-4 py-1.5 rounded-full flex items-center" style="background-color: #10b981; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.3); font-size: 12px;">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        99.6% Terverifikasi
                    </div>
                </div>

                <!-- Face Scanner Box -->
                <div id="face-scanner-box" class="absolute pointer-events-none" style="width: 320px; height: 320px; top: 50%; left: 50%; margin-top: -160px; margin-left: -160px; z-index: 40; will-change: transform;">
                    <div class="relative w-full h-full">
                        <!-- Corners (Thin green strokes) -->
                        <div class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 rounded-tl-lg" style="border-color: #34d399;"></div>
                        <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 rounded-tr-lg" style="border-color: #34d399;"></div>
                        <div class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 rounded-bl-lg" style="border-color: #34d399;"></div>
                        <div class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 rounded-br-lg" style="border-color: #34d399;"></div>
                        
                        <!-- Face Mesh Overlay Mock (Circular with elements inside) -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-60">
                            <!-- Large Circle -->
                            <div class="absolute w-64 h-64 border rounded-full border-dashed" style="border-color: rgba(52, 211, 153, 0.4);"></div>
                            <div class="absolute w-48 h-48 border rounded-full" style="border-color: rgba(52, 211, 153, 0.2);"></div>
                            
                            <!-- Vertical/Horizontal Crosshairs faintly -->
                            <div class="absolute w-px h-64" style="background-color: rgba(52, 211, 153, 0.2);"></div>
                            <div class="absolute h-px w-64" style="background-color: rgba(52, 211, 153, 0.2);"></div>

                            <!-- Eyes -->
                            <div class="absolute top-28 left-20 w-10 h-6 border rounded-lg flex items-center justify-center" style="border-color: rgba(52, 211, 153, 0.8);">
                                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                            </div>
                            <div class="absolute top-28 right-20 w-10 h-6 border rounded-lg flex items-center justify-center" style="border-color: rgba(52, 211, 153, 0.8);">
                                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                            </div>
                            
                            <!-- Nose line connecting to mouth -->
                            <div class="absolute top-36 w-6 h-8 border-b border-l rounded-bl-md" style="border-color: rgba(52, 211, 153, 0.5); transform: translateX(-3px);"></div>
                            
                            <!-- Mouth -->
                            <div class="absolute bottom-24 w-16 h-6 border-b-2 rounded-full flex justify-center" style="border-color: rgba(52, 211, 153, 0.8);">
                                <div class="w-1.5 h-1.5 rounded-full mt-5" style="background-color: #34d399;"></div>
                            </div>
                        </div>
                        
                        <!-- Scanning line -->
                        <div class="absolute left-0 right-0 h-0.5" style="background-color: #34d399; box-shadow: 0 0 12px rgba(52,211,153,1); animation: scan 3s ease-in-out infinite;"></div>
                    </div>
                </div>

                <!-- Bottom Metrics -->
                <div class="absolute bottom-4 inset-x-0 flex justify-center z-50">
                    <div class="backdrop-blur-md rounded-lg px-4 py-2 flex items-center font-mono tracking-widest shadow-lg" style="background-color: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255,255,255,0.1); font-size: 11px;">
                        <span id="nodes-status" style="color: #34d399;">MENCARI WAJAH...</span>
                        <span class="mx-3 w-px h-3 bg-slate-600"></span>
                        <span id="depth-status" class="text-white">--</span>
                    </div>
                </div>
            </div>

            <!-- Checks -->
            <div class="bg-white rounded-2xl p-5 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
                <div id="check-light" class="flex items-center text-sm font-semibold" style="color: #64748b; transition: color 0.3s;">
                    <svg class="animate-spin w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #3b82f6; transition: color 0.3s;"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Pencahayaan Cukup
                </div>
                <div id="check-face" class="flex items-center text-sm font-semibold" style="color: #64748b; transition: color 0.3s;">
                    <svg class="animate-spin w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #3b82f6; transition: color 0.3s;"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Wajah Dalam Bingkai
                </div>
                <div id="check-mask" class="flex items-center text-sm font-semibold" style="color: #64748b; transition: color 0.3s;">
                    <svg class="animate-spin w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #3b82f6; transition: color 0.3s;"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span class="leading-tight">Tanpa Masker /<br>Kacamata Hitam</span>
                </div>
            </div>

            <!-- Action Button -->
            <button id="btn-submit" class="w-full hover:bg-emerald-700 text-white font-bold py-4 rounded-xl shadow-md transition-all flex items-center justify-center text-[17px] group" style="background-color: #10a365;">
                <!-- ID Badge Portrait Icon -->
                <svg class="w-6 h-6 mr-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V8a2 2 0 00-2-2h-4m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                </svg>
                <span id="btn-submit-text">Ambil Foto & Catat Kehadiran Masuk</span>
            </button>
            <p class="text-center mt-3 mx-auto leading-relaxed" style="font-size: 12px; color: #64748b;">
                Presensi otomatis terenkripsi dan disimpan langsung ke buku kas log kehadiran resmi Menara<br>Astra.
            </p>
        </div>

        <!-- Right Column: Location -->
        <div class="space-y-6">
            <!-- Validasi Sensor Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800">Validasi Sensor & GPS</h3>
                            <p class="text-slate-500" style="font-size: 10px;">Pemeriksaan geolokasi & perimeter kantor</p>
                        </div>
                    </div>
                    <div class="bg-emerald-50 text-emerald-700 font-bold px-2 py-1 rounded-full border border-emerald-200" style="font-size: 10px;">
                        Satelit Terkunci (9)
                    </div>
                </div>

                <div class="p-5 space-y-5">
                    <!-- Status Radius Box -->
                    <?php $setting = \App\Models\Setting::first(); ?>
                    <div id="status-radius-box" class="border rounded-xl p-4 flex items-start relative overflow-hidden transition-colors duration-300" style="background-color: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                        <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-100 rounded-full blur-2xl -mr-10 -mt-10 opacity-60"></div>
                        
                        <div id="status-radius-icon-box" class="w-10 h-10 rounded-full bg-white border border-emerald-200 flex items-center justify-center mr-3 shrink-0 shadow-sm z-10">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </div>
                        <div class="z-10">
                            <h4 id="status-radius-title" class="text-sm font-bold text-emerald-800">Menghitung Jarak...</h4>
                            <p id="status-radius-jarak" class="text-slate-600 mt-1" style="font-size: 11px;">Mencari satelit GPS...</p>
                            <p class="text-slate-400 mt-0.5" style="font-size: 10px;">Toleransi radius maksimum: {{ $setting->radius_toleransi ?? 500 }} meter</p>
                        </div>
                        <div class="ml-auto z-10 flex flex-col items-end">
                            <span class="text-white font-bold px-2 py-0.5 rounded uppercase tracking-wider mb-1" style="background-color: #0f3d2e; font-size: 10px;">Presisi</span>
                            <span class="bg-emerald-500 text-white font-bold px-2 py-0.5 rounded" style="font-size: 10px;">±3m</span>
                        </div>
                    </div>

                    <!-- Location Details -->
                    <div class="space-y-4 pt-1">
                        <div class="flex items-start">
                            <svg class="w-4 h-4 text-slate-400 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <div>
                                <h5 class="text-xs font-bold text-slate-800">{{ $setting->nama_kantor ?? 'CV Akses Digital' }}</h5>
                                <p class="text-slate-500 mt-0.5 leading-relaxed" style="font-size: 11px;">Jl. Tuparev, Kedawung, Cirebon, Jawa Barat 45153</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center text-slate-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path></svg>
                                Jaringan Terhubung:
                            </div>
                            <span id="network-status" class="font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">Mendeteksi Jaringan...</span>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center text-slate-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Protokol Keamanan:
                            </div>
                            <span class="font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded">SSL/TLS & Web Geolocation API</span>
                        </div>

                        <div class="flex items-center justify-between text-xs">
                            <div class="flex items-center text-slate-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Shift Aktif:
                            </div>
                            <span class="font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded">Reguler Pagi (08:00 - 17:00)</span>
                        </div>
                    </div>

                    <!-- Small Map Viewport -->
                    <div class="bg-slate-100 rounded-xl border border-slate-200 overflow-hidden relative" id="mini-map" style="height: 120px;" 
                         data-lat="{{ $setting->kantor_lat ?? -6.7103637 }}" 
                         data-lng="{{ $setting->kantor_lng ?? 108.5430765 }}" 
                         data-radius="{{ $setting->radius_toleransi ?? 500 }}">
                        <div class="absolute bottom-2 left-2 right-2 bg-white/90 backdrop-blur border border-slate-200 rounded-lg p-2 font-mono text-slate-700 flex items-center shadow-sm" style="z-index: 400; font-size: 10px;">
                            <svg class="w-3.5 h-3.5 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            Koordinat: -6.2088° S, 106.8206° E
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kendala Card -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-rose-50 text-rose-500 rounded-xl flex items-center justify-center mr-3 border border-rose-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-800">Kendala Sensor Kamera atau GPS?</h4>
                        <p class="text-slate-500 mt-0.5" style="font-size: 11px;">Hubungi Tim Helpdesk HRD (Ext: 4402)</p>
                    </div>
                </div>
                <button class="bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition-colors">
                    Pusat Kendala
                </button>
            </div>
        </div>
    </div>

    <!-- Metrik Performa Mingguan -->
    <div class="pt-6 border-t border-slate-200">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Metrik Performa & Rekapitulasi Presensi Mingguan</h3>
                <p class="text-xs text-slate-500 mt-1">Kepatuhan kehadiran, ketepatan waktu, dan riwayat biometrik terverifikasi</p>
            </div>
            <div class="bg-emerald-50 text-emerald-700 text-xs font-semibold px-3 py-1.5 rounded-full border border-emerald-100">
                Minggu Ke-4 Oktober 2024
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <!-- Metric 1 -->
            <div class="bg-white rounded-[24px] border border-slate-100 p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
                <div class="z-10">
                    <p class="font-bold text-slate-400 tracking-widest uppercase mb-2" style="font-size: 10px;">Tingkat Kehadiran</p>
                    <div class="text-3xl font-bold text-slate-800 mb-2">100%</div>
                    <p class="text-emerald-600 font-medium flex items-center" style="font-size: 11px;">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tepat Waktu • 0 Menit Terlambat
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full border-2 border-emerald-500 text-emerald-600 flex items-center justify-center z-10 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                </div>
            </div>

            <!-- Metric 2 -->
            <div class="bg-white rounded-[24px] border border-slate-100 p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
                <div class="z-10">
                    <p class="font-bold text-slate-400 tracking-widest uppercase mb-2" style="font-size: 10px;">Kepatuhan Biometrik</p>
                    <div class="text-3xl font-bold text-slate-800 mb-2">99.8%</div>
                    <p class="text-emerald-600 font-medium flex items-center" style="font-size: 11px;">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Liveness & Geofence Sempurna
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full border-2 border-emerald-500 text-emerald-600 flex items-center justify-center z-10 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                </div>
            </div>

            <!-- Metric 3 -->
            <div class="bg-white rounded-[24px] border border-slate-100 p-5 shadow-sm flex items-center justify-between relative overflow-hidden">
                <div class="z-10">
                    <p class="font-bold text-slate-400 tracking-widest uppercase mb-2" style="font-size: 10px;">Total Akumulasi Jam Kerja</p>
                    <div class="text-3xl font-bold text-slate-800 mb-2">37.5 <span class="text-xl">Jam</span></div>
                    <p class="text-slate-500 font-medium flex items-center" style="font-size: 11px;">
                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Target Mingguan: 40 Jam
                    </p>
                </div>
                <div class="w-12 h-12 rounded-full border-2 border-slate-300 text-slate-500 flex items-center justify-center z-10 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>

        <!-- History Card Wrapper -->
        <div class="bg-white rounded-[24px] border border-slate-100 p-6 shadow-sm mb-6">
            <!-- History Title -->
            <div class="flex items-center justify-between mb-5">
                <h4 class="text-sm font-bold text-slate-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Riwayat Presensi 3 Hari Terakhir
                </h4>
                <span class="text-slate-500" style="font-size: 11px;">Data disinkronkan dengan server pusat HRIS</span>
            </div>

            <!-- History List -->
            <div class="space-y-4">
                @forelse($attendances as $att)
                <div class="bg-slate-50 rounded-[18px] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors">
                    <div class="flex items-center space-x-4">
                        <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-lg shadow-sm border border-emerald-200">
                            {{ substr($employee->full_name, 0, 1) }}
                        </div>
                        <div>
                            <div class="flex items-center space-x-3 mb-1">
                                <h5 class="font-bold text-slate-800 text-sm">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('l, d F Y') }}</h5>
                                @if($att->status == 'hadir')
                                    <span class="bg-emerald-100/50 text-emerald-700 font-bold px-2.5 py-0.5 rounded-full" style="font-size: 10px;">Tepat Waktu</span>
                                @else
                                    <span class="bg-amber-100/50 text-amber-700 font-bold px-2.5 py-0.5 rounded-full" style="font-size: 10px;">Terlambat</span>
                                @endif
                            </div>
                            <div class="text-slate-500" style="font-size: 11px;">
                                Masuk: <b class="text-slate-700">{{ $att->clock_in_time ? substr($att->clock_in_time, 0, 5) : '--:--' }} WIB</b> &nbsp;•&nbsp; 
                                Pulang: <b class="text-slate-700">{{ $att->clock_out_time ? substr($att->clock_out_time, 0, 5) : '--:--' }} WIB</b> &nbsp;•&nbsp; 
                                <span class="text-emerald-600">GPS Terverifikasi ({{ $att->clock_in_distance ? round($att->clock_in_distance) : 0 }}m)</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        @php
                            $durasi = "Belum Selesai";
                            if($att->clock_in_time && $att->clock_out_time) {
                                $in = \Carbon\Carbon::parse($att->clock_in_time);
                                $out = \Carbon\Carbon::parse($att->clock_out_time);
                                $diff = $in->diff($out);
                                $durasi = $diff->h . " Jam " . $diff->i . " Mnt";
                            }
                        @endphp
                        <div class="bg-emerald-50 text-emerald-700 text-[11px] font-bold px-3 py-1.5 rounded-full border border-emerald-100/50">
                            Durasi: {{ $durasi }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-slate-500 font-medium">Belum ada riwayat presensi bulan ini.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Help Alert -->
        <div class="bg-white border border-slate-100 rounded-[24px] p-5 flex flex-col sm:flex-row sm:items-center justify-between shadow-sm gap-4">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mr-4 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-800">Panduan Teknis & FAQ Sensor Biometrik Akses Digital</h4>
                    <p class="text-slate-500 mt-0.5" style="font-size: 11px;">Pelajari cara mengatasi error orientasi kamera, izin geolokasi peramban, dan sinkronisasi presensi offline.</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 shrink-0">
                <button class="bg-white border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-full transition-colors hover:bg-slate-50">
                    Lihat Dokumentasi
                </button>
                <button class="text-white text-xs font-bold px-4 py-2.5 rounded-full transition-colors" style="background-color: #0c6a46; hover:background-color: #0a5c3d;">
                    Hubungi Admin HR
                </button>
            </div>
        </div>

    </div>
</div>

<style>
@keyframes scan {
    0%, 100% { top: 0%; opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 1; }
    50% { top: 100%; opacity: 1; }
}
</style>

<!-- Leaflet Setup for small minimap -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.min.js"></script>

<!-- Aplikasi Utama JS -->
<script src="{{ asset('js/absensi.js') }}"></script>

@endsection
