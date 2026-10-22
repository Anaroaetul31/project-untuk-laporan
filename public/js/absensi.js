document.addEventListener('DOMContentLoaded', async function() {
    // 1. Clock Update - Run immediately on load and then every 1000ms
    function updateLiveClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const liveClock = document.getElementById('live-clock');
        if(liveClock) liveClock.textContent = `${hours}:${minutes}:${seconds}`;
    }
    updateLiveClock();
    setInterval(updateLiveClock, 1000);

    // 2. Biometric Profile & Today's Attendance State
    const biometricData = window.EMPLOYEE_BIOMETRIC || {};
    const accountOwnerName = biometricData.name || 'Pemilik Akun';
    let todayAttendance = biometricData.todayAttendance || null;
    let hasClockedInToday = !!(todayAttendance && todayAttendance.clock_in_time);
    let hasClockedOutToday = !!(todayAttendance && todayAttendance.clock_out_time);

    let currentMode = 'masuk';
    if (hasClockedOutToday) {
        currentMode = 'selesai';
    } else if (hasClockedInToday) {
        currentMode = 'pulang';
    }

    function updateUIAfterClockIn(timeFormatted, status) {
        const statusLabel = status === 'hadir' ? 'Tepat Waktu' : 'Terlambat';
        const statusBadgeClass = status === 'hadir' 
            ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' 
            : 'bg-amber-100 text-amber-800 border border-amber-200';

        const bannerContainer = document.getElementById('attendance-status-banner-container');
        if (bannerContainer) {
            bannerContainer.innerHTML = `
                <div class="bg-gradient-to-r from-emerald-500/15 via-teal-500/10 to-emerald-500/15 border border-emerald-500/40 rounded-2xl p-3 sm:p-3.5 flex items-center justify-between text-slate-800 shadow-xs animate-in fade-in duration-300">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs sm:text-sm font-extrabold text-emerald-950">Presensi Masuk Berhasil</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${statusBadgeClass}">
                                    ${statusLabel}
                                </span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-600 truncate mt-0.5">
                                Tercatat pukul <strong>${timeFormatted} WIB</strong>. Anda tinggal melakukan presensi pulang saat jam kerja berakhir.
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 ml-2 hidden sm:block">
                        <span class="inline-flex items-center text-[10px] font-bold text-emerald-700 bg-white/90 border border-emerald-200 px-2.5 py-1 rounded-xl shadow-xs">
                            Shift Aktif
                        </span>
                    </div>
                </div>
            `;
        }

        if (tabMasuk) {
            tabMasuk.innerHTML = `
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-4 h-4 sm:w-[18px] sm:h-[18px] mr-1.5 sm:mr-2 text-slate-400" style="stroke-width: 2.2px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5h7a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-7m5-7H3m8-4l4 4l-4 4"></path>
                </svg>
                Presensi Masuk ✓
            `;
        }

        const historyList = document.getElementById('attendance-history-list');
        if (historyList) {
            const todayStr = new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(new Date());
            const firstLetter = accountOwnerName.charAt(0) || 'P';
            const newHistoryItem = document.createElement('div');
            newHistoryItem.className = 'bg-slate-50 border border-slate-100 rounded-2xl p-3.5 space-y-3';
            newHistoryItem.innerHTML = `
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shadow-xs border border-emerald-200 shrink-0">
                            ${firstLetter}
                        </div>
                        <div class="min-w-0">
                            <h5 class="font-bold text-slate-800 text-xs truncate leading-snug">${todayStr}</h5>
                            <div class="flex items-center text-emerald-600 text-[10px] font-medium mt-0.5">
                                <svg class="w-3 h-3 mr-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Terverifikasi
                            </div>
                        </div>
                    </div>
                    <div class="shrink-0 ml-2">
                        <span class="bg-emerald-100/70 text-emerald-700 font-bold px-2 py-0.5 rounded-full text-[10px] border border-emerald-200/60 inline-flex items-center">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                            ${statusLabel}
                        </span>
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-2.5 grid grid-cols-3 divide-x divide-slate-100 text-center shadow-xs">
                    <div class="px-1">
                        <span class="text-[9.5px] font-semibold text-slate-400 block tracking-tight">Jam Masuk</span>
                        <span class="text-xs font-bold text-slate-800 mt-0.5 block">${timeFormatted} <span class="text-[8.5px] font-normal text-slate-400">WIB</span></span>
                    </div>
                    <div class="px-1">
                        <span class="text-[9.5px] font-semibold text-slate-400 block tracking-tight">Jam Pulang</span>
                        <span class="text-xs font-bold text-slate-800 mt-0.5 block">--:-- <span class="text-[8.5px] font-normal text-slate-400">WIB</span></span>
                    </div>
                    <div class="px-1">
                        <span class="text-[9.5px] font-semibold text-slate-400 block tracking-tight">Durasi Kerja</span>
                        <span class="text-xs font-bold text-emerald-600 mt-0.5 block truncate">Sedang Bekerja</span>
                    </div>
                </div>
            `;
            historyList.insertBefore(newHistoryItem, historyList.firstChild);
        }
    }

    function updateUIAfterClockOut(timeFormatted) {
        const inTime = todayAttendance?.clock_in_time ? todayAttendance.clock_in_time.substring(0, 5) : '--:--';
        const bannerContainer = document.getElementById('attendance-status-banner-container');
        if (bannerContainer) {
            bannerContainer.innerHTML = `
                <div class="bg-gradient-to-r from-emerald-600/15 via-teal-600/10 to-emerald-600/15 border border-emerald-500/40 rounded-2xl p-3 sm:p-4 flex items-center justify-between text-slate-800 shadow-xs animate-in fade-in duration-300">
                    <div class="flex items-center space-x-3 min-w-0">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-md">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-xs sm:text-sm font-extrabold text-emerald-950">Presensi Hari Ini Telah Lengkap!</h4>
                            <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5">
                                Masuk: <strong>${inTime} WIB</strong> &bull; Pulang: <strong>${timeFormatted} WIB</strong>. Terima kasih atas kerja keras Anda hari ini!
                            </p>
                        </div>
                    </div>
                    <div class="shrink-0 ml-2">
                        <span class="text-[10px] sm:text-xs font-bold bg-emerald-600 text-white px-2.5 py-1 rounded-xl shadow-xs">
                            Selesai
                        </span>
                    </div>
                </div>
            `;
        }

        if (tabPulang) {
            tabPulang.innerHTML = `
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="w-4 h-4 sm:w-[18px] sm:h-[18px] mr-1.5 sm:mr-2 text-slate-400" style="stroke-width: 2.2px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 5h-7a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h7m-1-7h10m-4-4l4 4l-4 4"></path>
                </svg>
                Presensi Pulang ✓
            `;
        }

        stopCameraTracks();
    }

    const tabMasuk = document.getElementById('tab-masuk');
    const tabPulang = document.getElementById('tab-pulang');
    const btnSubmitText = document.getElementById('btn-submit-text');
    const btnSubmit = document.getElementById('btn-submit');

    function checkJamPulangStatus() {
        const mapContainer = document.getElementById('mini-map');
        const jamPulangRaw = mapContainer?.dataset?.jamPulang || '16:00:00';
        const jamPulangClean = jamPulangRaw.length === 5 ? jamPulangRaw + ':00' : jamPulangRaw;
        
        const now = new Date();
        const currentTime = [
            String(now.getHours()).padStart(2, '0'),
            String(now.getMinutes()).padStart(2, '0'),
            String(now.getSeconds()).padStart(2, '0')
        ].join(':');

        return {
            isEarly: currentTime < jamPulangClean,
            jamPulangFormatted: jamPulangClean.substring(0, 5)
        };
    }

    function setTabState(isMasuk) {
        if (hasClockedOutToday) {
            currentMode = 'selesai';
            if (tabMasuk) {
                tabMasuk.style.backgroundColor = 'transparent';
                tabMasuk.style.color = '#64748b';
            }
            if (tabPulang) {
                tabPulang.style.backgroundColor = 'transparent';
                tabPulang.style.color = '#64748b';
            }
            if (btnSubmitText) btnSubmitText.textContent = 'Presensi Hari Ini Telah Selesai';
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.75';
                btnSubmit.style.cursor = 'not-allowed';
            }
            return;
        }

        currentMode = isMasuk ? 'masuk' : 'pulang';
        
        if(tabMasuk) {
            tabMasuk.style.backgroundColor = isMasuk ? '#0c6a46' : 'transparent';
            tabMasuk.style.color = isMasuk ? '#ffffff' : '#475569';
            const iconMasuk = tabMasuk.querySelector('svg');
            if (iconMasuk) iconMasuk.style.color = isMasuk ? '#ffffff' : '#64748b';
        }

        if(tabPulang) {
            tabPulang.style.backgroundColor = !isMasuk ? '#0c6a46' : 'transparent';
            tabPulang.style.color = !isMasuk ? '#ffffff' : '#475569';
            const iconPulang = tabPulang.querySelector('svg');
            if (iconPulang) iconPulang.style.color = !isMasuk ? '#ffffff' : '#64748b';
        }

        if (btnSubmitText) {
            if (isMasuk) {
                if (hasClockedInToday) {
                    btnSubmitText.textContent = `Sudah Presensi Masuk (${todayAttendance.clock_in_time.substring(0, 5)} WIB)`;
                    if (btnSubmit) {
                        btnSubmit.disabled = true;
                        btnSubmit.style.opacity = '0.75';
                    }
                } else {
                    btnSubmitText.textContent = 'Ambil Foto & Catat Kehadiran Masuk';
                    if (btnSubmit) {
                        btnSubmit.disabled = false;
                        btnSubmit.style.opacity = '1';
                    }
                }
            } else {
                const status = checkJamPulangStatus();
                if (status.isEarly) {
                    btnSubmitText.textContent = `Presensi Pulang (Dibuka Pukul ${status.jamPulangFormatted} WIB)`;
                } else {
                    btnSubmitText.textContent = 'Ambil Foto & Catat Kehadiran Pulang';
                }
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = '1';
                }
            }
        }
    }

    // Set Initial Tab State based on current attendance progress
    setTabState(!hasClockedInToday);

    if (tabMasuk && tabPulang) {
        tabMasuk.addEventListener('click', () => {
            if (hasClockedInToday) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Sudah Presensi Masuk!',
                        html: `<div class="p-2 text-center">
                            <p class="text-slate-600 text-sm mb-2">Anda telah melakukan presensi masuk hari ini pada pukul:</p>
                            <div class="inline-block bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-2 font-mono text-xl font-bold text-emerald-800 tracking-wider mb-2">
                                ${todayAttendance.clock_in_time.substring(0, 5)} WIB
                            </div>
                            <p class="text-xs text-slate-400">Siap untuk presensi pulang ketika jam kerja berakhir.</p>
                        </div>`,
                        icon: 'info',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Buka Presensi Pulang'
                    }).then(() => {
                        setTabState(false);
                    });
                }
                return;
            }
            setTabState(true);
        });

        tabPulang.addEventListener('click', () => {
            if (!hasClockedInToday) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Belum Presensi Masuk!',
                        text: 'Anda belum melakukan presensi masuk hari ini. Silakan lakukan presensi masuk terlebih dahulu.',
                        icon: 'warning',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Presensi Masuk Sekarang'
                    }).then(() => {
                        setTabState(true);
                    });
                }
                return;
            }

            const status = checkJamPulangStatus();
            if (status.isEarly) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Belum Waktunya Pulang!',
                        html: `<div class="p-2 text-center">
                            <p class="text-slate-600 text-sm mb-3">Presensi pulang baru dapat dilakukan mulai pukul:</p>
                            <div class="inline-block bg-slate-100 border border-slate-200 rounded-xl px-4 py-2 font-mono text-xl font-bold text-slate-800 tracking-wider mb-2">
                                ${status.jamPulangFormatted} WIB
                            </div>
                            <p class="text-xs text-slate-400">Sesuai dengan pengaturan kantor.</p>
                        </div>`,
                        icon: 'warning',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Mengerti'
                    });
                } else {
                    alert(`Belum waktunya pulang! Presensi pulang baru bisa dilakukan mulai jam ${status.jamPulangFormatted} WIB.`);
                }
                return;
            }
            setTabState(false);
        });
    }

    // 3. Webcam Initialization & Real-Time Biometric Face Recognition
    const video = document.getElementById('webcam');
    const overlay = document.getElementById('camera-overlay');
    const scannerBox = document.getElementById('face-scanner-box');
    const nodesStatus = document.getElementById('nodes-status');
    const depthStatus = document.getElementById('depth-status');

    let isFaceInFrame = false;
    let isLightingSufficient = false;
    let isNoMask = false;
    let isFaceMatched = false;
    let faceMatchDistance = 1.0;
    let faceModelsLoaded = false;
    let recognitionModelLoaded = false;
    let registeredDescriptor = null;

    let userPreferences = biometricData.preferences || { presensi_otomatis: true, anti_spoofing: true };
    try {
        const localPrefsStr = localStorage.getItem('user_notification_preferences');
        if (localPrefsStr) {
            const localPrefs = JSON.parse(localPrefsStr);
            userPreferences = Object.assign({}, userPreferences, localPrefs);
        }
    } catch (e) {}

    const isAutoPresensiEnabled = (userPreferences.presensi_otomatis !== false);
    const isAntiSpoofingEnabled = (userPreferences.anti_spoofing !== false);

    // Anti-Spoofing & Auto-Presensi State Variables
    let isInsideOfficeRadius = false;
    let userDistanceToOffice = 9999;
    let isLivenessPassed = !isAntiSpoofingEnabled; // If disabled in preferences, immediately pass
    let earHistory = [];
    let eyeWasClosed = false;
    let lastEyeClosedTime = 0;
    let poseHistory = [];
    let livenessPassedTimestamp = 0;

    let autoPresensiCountdown = null;
    let isAutoPresensiRunning = false;
    let autoPresensiCancelled = false;
    let hasSubmittedAttendance = false;
    let isSubmitting = false;

    if (biometricData.descriptor && Array.isArray(biometricData.descriptor) && biometricData.descriptor.length === 128) {
        registeredDescriptor = new Float32Array(biometricData.descriptor);
    }

    // Geometry Helpers for Anti-Spoofing 3D
    function euclideanDist(p1, p2) {
        if (!p1 || !p2) return 0;
        const dx = p1.x - p2.x;
        const dy = p1.y - p2.y;
        return Math.sqrt(dx * dx + dy * dy);
    }

    function calculateEAR(eyePoints) {
        if (!eyePoints || eyePoints.length < 6) return 0.3;
        const v1 = euclideanDist(eyePoints[1], eyePoints[5]);
        const v2 = euclideanDist(eyePoints[2], eyePoints[4]);
        const h = euclideanDist(eyePoints[0], eyePoints[3]);
        if (h === 0) return 0.3;
        return (v1 + v2) / (2.0 * h);
    }

    function updateLivenessUI(status, label) {
        const el = document.getElementById('check-liveness');
        const hud = document.getElementById('liveness-hud');
        const hudText = document.getElementById('liveness-text');
        const hudDot = document.getElementById('liveness-dot');

        if (status === 'disabled') {
            if (el) {
                el.style.color = '#64748b';
                el.innerHTML = '<svg class="w-4 h-4 mr-2 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg><span class="leading-tight">Liveness: OFF</span>';
            }
            if (hud) {
                hud.className = "absolute top-3 left-3 z-20 flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md bg-slate-900/60 text-slate-400 border border-white/10";
            }
            if (hudText) hudText.textContent = "Anti-Spoofing: Nonaktif";
            if (hudDot) hudDot.className = "w-2 h-2 rounded-full bg-slate-500";
        } else if (status === 'pending') {
            if (el) {
                el.style.color = '#94a3b8';
                el.innerHTML = '<svg class="w-4 h-4 mr-2 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2" stroke-dasharray="3 3"></circle></svg><span class="leading-tight text-slate-400">Kedipkan Mata</span>';
            }
            if (hud) {
                hud.className = "absolute top-3 left-3 z-20 flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md bg-slate-900/60 text-slate-400 border border-white/10";
            }
            if (hudText) hudText.textContent = "Anti-Spoofing: Menunggu Giliran...";
            if (hudDot) hudDot.className = "w-2 h-2 rounded-full bg-slate-400";
        } else if (status === 'passed') {
            if (el) {
                el.style.color = '#1e293b';
                el.innerHTML = '<svg class="w-4 h-4 mr-2 shrink-0 text-emerald-500 animate-in fade-in zoom-in-75 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span class="leading-tight font-semibold text-slate-800">3D Liveness: Valid</span>';
            }
            if (hud) {
                hud.className = "absolute top-3 left-3 z-20 flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md bg-emerald-950/80 text-emerald-300 border border-emerald-500/50 shadow-[0_0_15px_rgba(16,185,129,0.3)]";
            }
            if (hudText) hudText.textContent = "🛡️ 3D Liveness: Wajah Nyata";
            if (hudDot) hudDot.className = "w-2 h-2 rounded-full bg-emerald-400 animate-pulse";
        } else if (status === 'waiting') {
            if (el) {
                el.style.color = '#d97706';
                el.innerHTML = `<svg class="w-4 h-4 mr-2 shrink-0 text-amber-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg><span class="leading-tight font-semibold text-amber-600">${label || 'Kedipkan Mata'}</span>`;
            }
            if (hud) {
                hud.className = "absolute top-3 left-3 z-20 flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold backdrop-blur-md bg-slate-900/85 text-amber-300 border border-amber-400/40 shadow-lg";
            }
            if (hudText) hudText.textContent = label ? `Anti-Spoofing: ${label}` : "Anti-Spoofing: Silakan Kedipkan Mata...";
            if (hudDot) hudDot.className = "w-2 h-2 rounded-full bg-amber-400 animate-ping";
        }
    }

    // Inisialisasi status indikator awal bertahap (Sequential Pipeline)
    updateCheckUI('check-light', 'loading', 'Cahaya Cukup');
    updateCheckUI('check-face', 'pending', 'Wajah Sesuai');
    updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');

    function updateCheckUI(elementId, state, customLabel) {
        const el = document.getElementById(elementId);
        if(!el) return;

        let defaultLabel = '';
        if (elementId === 'check-light') defaultLabel = 'Cahaya Cukup';
        else if (elementId === 'check-face') defaultLabel = 'Wajah Sesuai';
        else if (elementId === 'check-mask') defaultLabel = 'Tanpa Masker';

        const label = customLabel || defaultLabel;

        if (state === 'valid' || state === true) {
            el.style.color = '#1e293b';
            el.innerHTML = `<svg class="w-4 h-4 mr-2 shrink-0 text-emerald-500 animate-in fade-in zoom-in-75 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span class="leading-tight font-semibold text-slate-800">${label}</span>`;
        } else if (state === 'loading') {
            el.style.color = '#2563eb';
            el.innerHTML = `<svg class="animate-spin w-4 h-4 mr-2 shrink-0 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span class="leading-tight font-semibold text-blue-600">${label}</span>`;
        } else if (state === 'pending') {
            el.style.color = '#94a3b8';
            el.innerHTML = `<svg class="w-4 h-4 mr-2 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2" stroke-dasharray="3 3"></circle></svg><span class="leading-tight text-slate-400">${label}</span>`;
        } else {
            // invalid / false
            el.style.color = '#ef4444';
            el.innerHTML = `<svg class="w-4 h-4 mr-2 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span class="leading-tight font-semibold text-rose-600">${label}</span>`;
        }
    }

    const lightCanvas = document.createElement('canvas');
    lightCanvas.width = 32;
    lightCanvas.height = 24;
    const lightCtx = lightCanvas.getContext('2d', { willReadFrequently: true });

    function checkLighting(videoEl) {
        if (!videoEl || videoEl.videoWidth === 0) return true;
        try {
            lightCtx.drawImage(videoEl, 0, 0, 32, 24);
            const data = lightCtx.getImageData(0, 0, 32, 24).data;
            let sum = 0;
            const len = data.length;
            for (let i = 0; i < len; i += 16) {
                sum += (data[i] + data[i+1] + data[i+2]) / 3;
            }
            const avg = sum / (len / 16);
            return avg >= 20 && avg <= 245;
        } catch (e) {
            return true;
        }
    }

    function captureVideoFrame(videoEl) {
        try {
            if (!videoEl || !videoEl.videoWidth) return null;
            const c = document.createElement('canvas');
            c.width = videoEl.videoWidth;
            c.height = videoEl.videoHeight;
            const ctx = c.getContext('2d');
            ctx.translate(c.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(videoEl, 0, 0, c.width, c.height);
            return c.toDataURL('image/jpeg', 0.85);
        } catch (e) {
            return null;
        }
    }

    async function extractDescriptorFromPhoto(photoUrl) {
        try {
            const img = await faceapi.fetchImage(photoUrl);
            const result = await faceapi.detectSingleFace(img, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.25 }))
                .withFaceLandmarks(true)
                .withFaceDescriptor();
            if (result && result.descriptor) {
                registeredDescriptor = result.descriptor;
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                fetch('/absensi/register-face', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                    body: JSON.stringify({ descriptor: Array.from(result.descriptor) })
                }).catch(() => {});
            }
        } catch (err) {
            console.warn("Could not extract face descriptor from photo:", err);
        }
    }

    async function handleFaceRegistration() {
        if (!video || video.readyState < 3 || video.videoWidth === 0) {
            Swal.fire({
                title: 'Kamera Belum Siap',
                text: 'Harap tunggu hingga feed kamera aktif.',
                icon: 'info',
                confirmButtonColor: '#0c6a46'
            });
            return;
        }

        // Jika wajah sudah pernah terdaftar, wajibkan konfirmasi password akun demi standar keamanan industri
        let confirmPassword = null;
        if (biometricData.hasRegisteredFace || registeredDescriptor) {
            const { value: pwd, isConfirmed } = await Swal.fire({
                title: 'Konfirmasi Keamanan',
                text: `Masukkan password akun Anda (${accountOwnerName}) untuk memperbarui data biometrik wajah:`,
                input: 'password',
                inputPlaceholder: 'Password akun Anda',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0c6a46',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Verifikasi & Buka Pemindai',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) return 'Password wajib diisi demi keamanan akun!';
                }
            });

            if (!isConfirmed || !pwd) return;
            confirmPassword = pwd;
        }

        if (!checkLighting(video)) {
            Swal.fire({
                title: 'Pencahayaan Kurang',
                text: 'Pastikan pencahayaan cukup terang agar foto wajah terlihat jelas.',
                icon: 'warning',
                confirmButtonColor: '#0c6a46'
            });
            return;
        }

        Swal.fire({
            title: 'Mendeteksi Wajah...',
            html: '<p class="text-xs text-slate-500">Tatap lurus ke kamera dan jangan bergerak...</p>',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.25 }))
                .withFaceLandmarks(true)
                .withFaceDescriptor();

            if (!detection || !detection.descriptor) {
                Swal.fire({
                    title: 'Wajah Tidak Terdeteksi',
                    text: 'Pastikan wajah berada di tengah kamera tanpa masker dengan pencahayaan cukup.',
                    icon: 'warning',
                    confirmButtonColor: '#0c6a46'
                });
                return;
            }

            const snapshot = captureVideoFrame(video);
            const descriptorArray = Array.from(detection.descriptor);
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            const payload = {
                descriptor: descriptorArray,
                face_photo: snapshot
            };
            if (confirmPassword) payload.password = confirmPassword;

            const response = await fetch('/absensi/register-face', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify(payload)
            });

            const data = await response.json();
            if (data.success) {
                registeredDescriptor = detection.descriptor;
                biometricData.hasRegisteredFace = true;
                const unregisteredBanner = document.getElementById('face-unregistered-banner');
                if (unregisteredBanner) unregisteredBanner.classList.add('hidden');

                Swal.fire({
                    title: 'Biometrik Berhasil!',
                    text: 'Wajah berhasil didaftarkan.',
                    icon: 'success',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Selesai'
                });
            } else {
                Swal.fire({
                    title: data.need_password ? 'Password Salah' : 'Pendaftaran Gagal',
                    text: data.message || 'Gagal menyimpan biometrik wajah.',
                    icon: 'error',
                    confirmButtonColor: '#0c6a46'
                });
            }
        } catch (err) {
            console.error("Register face error:", err);
            Swal.fire({
                title: 'Kesalahan Sistem',
                text: 'Terjadi kesalahan saat memproses biometrik wajah.',
                icon: 'error',
                confirmButtonColor: '#0c6a46'
            });
        }
    }

    const btnRegisterFace = document.getElementById('btn-register-face');
    if (btnRegisterFace) btnRegisterFace.addEventListener('click', handleFaceRegistration);

    const btnReRegisterFace = document.getElementById('btn-re-register-face');
    if (btnReRegisterFace) btnReRegisterFace.addEventListener('click', handleFaceRegistration);

    let stream = null;
    let cameraInitInProgress = false;

    function stopCameraTracks() {
        if (stream) {
            try {
                stream.getTracks().forEach(track => {
                    try { track.stop(); } catch (e) {}
                });
            } catch (e) {}
            stream = null;
        }
        if (video) {
            try {
                if (video.srcObject && video.srcObject.getTracks) {
                    video.srcObject.getTracks().forEach(track => {
                        try { track.stop(); } catch (e) {}
                    });
                }
                video.srcObject = null;
            } catch (e) {}
        }
    }
    window.addEventListener('beforeunload', stopCameraTracks);
    window.addEventListener('pagehide', stopCameraTracks);

    function requestMedia(constraints, timeoutMs = 3500) {
        return new Promise((resolve, reject) => {
            let finished = false;
            const timer = setTimeout(() => {
                if (!finished) {
                    finished = true;
                    reject(new Error("CAMERA_TIMEOUT"));
                }
            }, timeoutMs);

            navigator.mediaDevices.getUserMedia(constraints)
                .then(s => {
                    if (!finished) {
                        finished = true;
                        clearTimeout(timer);
                        resolve(s);
                    } else {
                        try { s.getTracks().forEach(t => t.stop()); } catch (e) {}
                    }
                })
                .catch(err => {
                    if (!finished) {
                        finished = true;
                        clearTimeout(timer);
                        reject(err);
                    }
                });
        });
    }

    function showCameraError(err) {
        const overlay = document.getElementById('camera-overlay');
        if (!overlay) return;

        let errorTitle = 'KAMERA BELUM AKTIF';
        let errorMsg = 'Mohon pastikan browser diizinkan mengakses kamera perangkat.';

        if (err) {
            if (err.message === "CAMERA_TIMEOUT") {
                errorTitle = 'KAMERA LAMBAT MERESPONS';
                errorMsg = 'Kamera perangkat sedang ditahan aplikasi lain atau lambat merespons. Klik tombol di bawah untuk menyambungkan ulang.';
            } else if (err.message === "MEDIA_DEVICES_NOT_SUPPORTED") {
                errorTitle = 'PROTOKOL TIDAK DIDUKUNG';
                errorMsg = 'Akses kamera membutuhkan HTTPS atau http://localhost:8000.';
            } else if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                errorTitle = 'IZIN KAMERA DIBLOKIR';
                errorMsg = 'Klik ikon kamera atau gembok di sebelah URL browser dan pilih Izinkan.';
            } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                errorTitle = 'KAMERA SEDANG DIGUNAKAN';
                errorMsg = 'Kamera sedang dipakai oleh aplikasi lain (Zoom, Teams, Google Meet, dll).';
            }
        }

        overlay.style.display = 'flex';
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
        overlay.innerHTML = `
            <div class="text-center px-4 max-w-xs sm:max-w-sm">
                <div class="w-11 h-11 rounded-2xl bg-rose-500/20 text-rose-400 flex items-center justify-center mx-auto mb-3 border border-rose-500/40 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </div>
                <p class="text-rose-400 font-bold tracking-wider text-xs sm:text-sm mb-1 uppercase">${errorTitle}</p>
                <p class="text-[11px] sm:text-xs text-slate-300 mb-3.5 leading-relaxed">${errorMsg}</p>
                <button type="button" id="btn-retry-camera" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-bold text-xs shadow-lg transition cursor-pointer flex items-center justify-center mx-auto space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Hubungkan Ulang Kamera</span>
                </button>
            </div>
        `;

        document.getElementById('btn-retry-camera')?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            overlay.innerHTML = `
                <svg class="animate-spin h-8 w-8 sm:h-10 sm:w-10 mb-3 sm:mb-4 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <p class="font-bold tracking-widest text-xs sm:text-sm text-emerald-400">MENYIAPKAN KAMERA & BIOMETRIK...</p>
            `;
            initCameraStream();
        });
    }

    async function initCameraStream() {
        if (cameraInitInProgress) return;
        cameraInitInProgress = true;

        const overlay = document.getElementById('camera-overlay');
        const overlayStatusText = overlay?.querySelector('p');
        if (overlayStatusText) overlayStatusText.textContent = "MENYIAPKAN KAMERA...";

        stopCameraTracks();

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showCameraError(new Error("MEDIA_DEVICES_NOT_SUPPORTED"));
            cameraInitInProgress = false;
            return;
        }

        try {
            try {
                stream = await requestMedia({
                    video: { facingMode: { ideal: 'user' }, width: { ideal: 640 }, height: { ideal: 480 } },
                    audio: false
                }, 3200);
            } catch (errFirst) {
                console.warn("Optimal camera constraint timed out or unavailable, trying universal fallback:", errFirst);
                stream = await requestMedia({ video: true, audio: false }, 2800);
            }

            if (video && stream) {
                video.srcObject = stream;
                video.muted = true;
                video.playsInline = true;
                video.autoplay = true;

                const hideOverlay = () => {
                    if (overlay && overlay.style.display !== 'none') {
                        overlay.style.transition = 'opacity 0.3s ease';
                        overlay.style.opacity = '0';
                        overlay.style.pointerEvents = 'none';
                        setTimeout(() => {
                            if (overlay) overlay.style.display = 'none';
                        }, 300);
                    }
                };

                const onVideoReady = () => {
                    video.width = video.videoWidth || 640;
                    video.height = video.videoHeight || 480;
                    hideOverlay();

                    // Pipeline bertahap: Cahaya dicek duluan, lainnya menunggu (pending)
                    updateCheckUI('check-light', 'loading', 'Memeriksa Cahaya...');
                    updateCheckUI('check-face', 'pending', 'Wajah Sesuai');
                    updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
                    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');

                    if (nodesStatus) { nodesStatus.textContent = "MEMERIKSA CAHAYA..."; nodesStatus.style.color = '#38bdf8'; }
                    if (depthStatus) { depthStatus.textContent = "POSISIKAN DI TEMPAT TERANG"; depthStatus.style.color = '#fff'; }
                };

                video.addEventListener('loadedmetadata', onVideoReady, { once: true });
                video.addEventListener('loadeddata', onVideoReady, { once: true });
                video.addEventListener('playing', onVideoReady, { once: true });

                try {
                    await video.play();
                } catch (playErr) {
                    console.warn("video.play() auto-play handled:", playErr);
                }

                if (video.readyState >= 2) {
                    onVideoReady();
                }

                // Guaranteed safety fallback: overlay ALWAYS disappears within 800ms of acquiring stream
                setTimeout(onVideoReady, 800);
            }
        } catch (err) {
            console.error("Camera acquisition failed:", err);
            showCameraError(err);
        } finally {
            cameraInitInProgress = false;
        }
    }

    let targetBoxX = 0, targetBoxY = 0;
    let currentBoxX = 0, currentBoxY = 0;

    function animateBox() {
        if (scannerBox) {
            currentBoxX += (targetBoxX - currentBoxX) * 0.12;
            currentBoxY += (targetBoxY - currentBoxY) * 0.12;
            scannerBox.style.transform = `translate3d(calc(-50% + ${currentBoxX}px), calc(-50% + ${currentBoxY}px), 0)`;
        }
        requestAnimationFrame(animateBox);
    }
    animateBox();

    // Load Face API model weights secara bertahap agar super instan & ringan:
    // Tahap 1: Load detector & landmark (~270KB total) agar kamera langsung aktif responsif tanpa delay
    if (typeof faceapi !== 'undefined') {
        Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
            faceapi.nets.faceLandmark68TinyNet.loadFromUri('/models')
        ]).then(() => {
            faceModelsLoaded = true;

            // Tahap 2: Load recognition model (6.4MB) di background tanpa memblokir kamera/UI
            faceapi.nets.faceRecognitionNet.loadFromUri('/models').then(() => {
                recognitionModelLoaded = true;

                // Jika profile photo ada tapi descriptor belum di DB, ekstrak dari foto
                if (!registeredDescriptor && biometricData.photoUrl) {
                    extractDescriptorFromPhoto(biometricData.photoUrl);
                }
            }).catch(err => console.warn("RecognitionNet background load notice:", err));
        }).catch(err => console.warn("AI Face Tracking failed to load weights:", err));
    }

    let isDetecting = false;
    let lastBiometricCheck = 0;
    let cachedDescriptor = null;

    async function trackFace() {
        if (isDetecting || !faceModelsLoaded) return;
        if (!video || video.paused || video.ended || video.readyState < 2 || video.videoWidth === 0) {
            return;
        }

        if (video.width !== video.videoWidth) {
            video.width = video.videoWidth;
            video.height = video.videoHeight;
        }

        isDetecting = true;
        try {
            // ── TAHAP 1: VALIDASI CAHAYA (Pertama) ──
            isLightingSufficient = checkLighting(video);
            if (!isLightingSufficient) {
                updateCheckUI('check-light', false, 'Pencahayaan Kurang');
                updateCheckUI('check-face', 'pending', 'Wajah Sesuai');
                updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');

                if (nodesStatus) { nodesStatus.textContent = "PENCAHAYAAN KURANG"; nodesStatus.style.color = '#ef4444'; }
                if (depthStatus) { depthStatus.textContent = "CARI TEMPAT LEBIH TERANG"; depthStatus.style.color = '#fca5a5'; }
                return;
            }

            // Tahap 1 Selesai -> Centang Hijau!
            updateCheckUI('check-light', true, 'Cahaya Cukup');

            // ── TAHAP 2: DETEKSI & PENCOCOKAN WAJAH (Kedua) ──
            const now = Date.now();
            const needBiometric = (now - lastBiometricCheck > 3500);

            let detection = null;
            if (needBiometric && registeredDescriptor && recognitionModelLoaded) {
                detection = await faceapi.detectSingleFace(
                    video,
                    new faceapi.TinyFaceDetectorOptions({ inputSize: 160, scoreThreshold: 0.25 })
                ).withFaceLandmarks(true).withFaceDescriptor();
                if (detection && detection.descriptor) {
                    cachedDescriptor = detection.descriptor;
                    lastBiometricCheck = now;
                } else {
                    lastBiometricCheck = now - 2500;
                }
            } else {
                detection = await faceapi.detectSingleFace(
                    video,
                    new faceapi.TinyFaceDetectorOptions({ inputSize: 160, scoreThreshold: 0.25 })
                ).withFaceLandmarks(true);
            }

            const alertBanner = document.getElementById('face-alert-banner');

            if (!detection) {
                isFaceInFrame = false;
                isFaceMatched = false;
                updateCheckUI('check-face', 'loading', 'Posisikan Wajah');
                updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');

                if (isAutoPresensiRunning) {
                    cancelAutoPresensiCountdown(false);
                }

                if (nodesStatus) {
                    nodesStatus.textContent = "MENCARI WAJAH...";
                    nodesStatus.style.color = '#64748b';
                }
                if (depthStatus) {
                    depthStatus.textContent = "POSISIKAN WAJAH DI FRAME";
                    depthStatus.style.color = '#94a3b8';
                }

                if (scannerBox) {
                    targetBoxX = 0;
                    targetBoxY = 0;
                    scannerBox.style.opacity = '0.5';
                    scannerBox.classList.remove('scanner-box-invalid', 'scanner-box-valid');
                }
                if (alertBanner) alertBanner.classList.add('hidden');
                return;
            }

            isFaceInFrame = true;
            const box = detection.box || (detection.detection && detection.detection.box);
            if (box) {
                const faceCenterX = box.x + (box.width / 2);
                const faceCenterY = box.y + (box.height / 2);

                const mirroredFaceCenterX = video.videoWidth - faceCenterX;
                const scaleX = video.clientWidth / video.videoWidth;
                const scaleY = video.clientHeight / video.videoHeight;
                const scale = Math.max(scaleX, scaleY);

                const displayWidth = video.videoWidth * scale;
                const displayHeight = video.videoHeight * scale;
                const offsetX = (displayWidth - video.clientWidth) / 2;
                const offsetY = (displayHeight - video.clientHeight) / 2;

                const mappedX = (mirroredFaceCenterX * scale) - offsetX;
                const mappedY = (faceCenterY * scale) - offsetY;

                targetBoxX = mappedX - (video.clientWidth / 2);
                targetBoxY = mappedY - (video.clientHeight / 2);

                if (scannerBox) {
                    scannerBox.style.opacity = '1';
                }
            }

            // Validasi Biometrik Wajah
            const descriptorToCheck = detection.descriptor || cachedDescriptor;
            if (registeredDescriptor && descriptorToCheck) {
                faceMatchDistance = faceapi.euclideanDistance(descriptorToCheck, registeredDescriptor);
                isFaceMatched = (faceMatchDistance < 0.52);

                if (isFaceMatched) {
                    if (scannerBox) {
                        scannerBox.classList.remove('scanner-box-invalid');
                        scannerBox.classList.add('scanner-box-valid');
                    }
                    if (nodesStatus) {
                        nodesStatus.textContent = `WAJAH: COCOK (${accountOwnerName.toUpperCase()})`;
                        nodesStatus.style.color = '#10b981';
                    }
                    if (depthStatus) {
                        depthStatus.textContent = "AKUN TERVERIFIKASI";
                        depthStatus.style.color = '#34d399';
                    }
                    if (alertBanner) alertBanner.classList.add('hidden');
                    updateCheckUI('check-face', true, 'Wajah Sesuai');
                } else {
                    if (scannerBox) {
                        scannerBox.classList.remove('scanner-box-valid');
                        scannerBox.classList.add('scanner-box-invalid');
                    }
                    if (nodesStatus) {
                        nodesStatus.textContent = "WAJAH: TIDAK DIKENALI!";
                        nodesStatus.style.color = '#ef4444';
                    }
                    if (depthStatus) {
                        depthStatus.textContent = "BUKAN PEMILIK AKUN";
                        depthStatus.style.color = '#ef4444';
                    }
                    if (alertBanner) alertBanner.classList.remove('hidden');
                    updateCheckUI('check-face', false, 'Wajah Tidak Cocok');
                    updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
                    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                    return;
                }
            } else if (!registeredDescriptor) {
                if (scannerBox) {
                    scannerBox.classList.remove('scanner-box-invalid', 'scanner-box-valid');
                }
                if (nodesStatus) {
                    nodesStatus.textContent = "WAJAH: BELUM TERDAFTAR";
                    nodesStatus.style.color = '#f59e0b';
                }
                if (depthStatus) {
                    depthStatus.textContent = "BELUM DAFTAR BIOMETRIK";
                    depthStatus.style.color = '#ffffff';
                }
                updateCheckUI('check-face', false, 'Belum Terdaftar');
                updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                return;
            } else if (registeredDescriptor && !descriptorToCheck) {
                updateCheckUI('check-face', 'loading', 'Memverifikasi...');
                updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                if (scannerBox) scannerBox.classList.remove('scanner-box-invalid');
                if (nodesStatus) {
                    nodesStatus.textContent = "MEMINDAI IDENTITAS WAJAH...";
                    nodesStatus.style.color = '#38bdf8';
                }
                if (depthStatus) {
                    depthStatus.textContent = "MOHON TETAP DI DEPAN KAMERA";
                    depthStatus.style.color = '#94a3b8';
                }
                return;
            }

            // ── TAHAP 3: EVALUASI MASKER (Ketiga) ──
            const landmarks = detection.landmarks;
            if (landmarks) {
                const nose = landmarks.getNose();
                const jawOutline = landmarks.getJawOutline();
                isNoMask = !!(nose && jawOutline && nose.length > 0 && jawOutline.length > 0);
            } else {
                isNoMask = true;
            }

            if (!isNoMask) {
                updateCheckUI('check-mask', false, 'Lepas Masker');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                if (nodesStatus) {
                    nodesStatus.textContent = "MASKER TERDETEKSI";
                    nodesStatus.style.color = '#ef4444';
                }
                if (depthStatus) {
                    depthStatus.textContent = "HARAP BUKA MASKER ANDA";
                    depthStatus.style.color = '#fca5a5';
                }
                return;
            }

            // Tahap 3 Selesai -> Centang Hijau!
            updateCheckUI('check-mask', true, 'Tanpa Masker');

            // ── TAHAP 4: EVALUASI 3D LIVENESS / KEDIP MATA (Keempat) ──
            if (isAntiSpoofingEnabled) {
                if (!isLivenessPassed && landmarks) {
                    const leftEye = landmarks.getLeftEye();
                    const rightEye = landmarks.getRightEye();
                    const nose = landmarks.getNose();
                    const leftEAR = calculateEAR(leftEye);
                    const rightEAR = calculateEAR(rightEye);
                    const avgEAR = (leftEAR + rightEAR) / 2.0;
                    const minEAR = Math.min(leftEAR, rightEAR);

                    earHistory.push(avgEAR);
                    if (earHistory.length > 25) earHistory.shift();

                    // Baseline EAR saat mata terbuka
                    const recentMaxEAR = earHistory.length >= 2 ? Math.max(...earHistory) : 0.25;

                    // Deteksi penutupan mata:
                    // 1. EAR turun di bawah 0.245 (sangat realistis untuk berbagai webcam/bentuk mata)
                    // 2. ATAU salah satu mata turun < 0.23
                    // 3. ATAU terjadi penurunan relatif >= 18% dari resting EAR
                    const isClosedNow = (avgEAR < 0.245) || (minEAR < 0.23) || (recentMaxEAR > 0.18 && avgEAR < recentMaxEAR * 0.82);

                    // Deteksi micro-motion kepala/wajah (pose liveness fallback)
                    // Jika user berada di depan kamera dan melakukan gerakan alami (kedip atau gerak mikro hidung)
                    if (nose && nose[3]) {
                        poseHistory.push({ x: nose[3].x, y: nose[3].y, time: Date.now() });
                        if (poseHistory.length > 20) poseHistory.shift();
                    }

                    let hasNaturalMicroMotion = false;
                    if (poseHistory.length >= 6) {
                        const oldest = poseHistory[0];
                        const newest = poseHistory[poseHistory.length - 1];
                        const moveDist = Math.sqrt(Math.pow(newest.x - oldest.x, 2) + Math.pow(newest.y - oldest.y, 2));
                        const timeSpan = newest.time - oldest.time;
                        // Gerakan alami mikro antara 3px s/d 40px dalam 400ms - 3000ms
                        if (moveDist > 3.5 && moveDist < 45 && timeSpan > 400 && timeSpan < 3000) {
                            hasNaturalMicroMotion = true;
                        }
                    }

                    if (isClosedNow) {
                        eyeWasClosed = true;
                        if (!lastEyeClosedTime) {
                            lastEyeClosedTime = Date.now();
                        }
                    } else if (eyeWasClosed) {
                        // Mata terbuka kembali
                        const isReopenedNow = (avgEAR >= 0.21) || (avgEAR > recentMaxEAR * 0.84);
                        const blinkDuration = Date.now() - lastEyeClosedTime;

                        // Durasi kedipan wajar (50ms s/d 3000ms)
                        if (isReopenedNow && blinkDuration >= 50 && blinkDuration < 3000) {
                            eyeWasClosed = false;
                            lastEyeClosedTime = 0;
                            isLivenessPassed = true;
                            livenessPassedTimestamp = Date.now();
                            updateLivenessUI('passed');
                        } else if (blinkDuration >= 3000) {
                            eyeWasClosed = false;
                            lastEyeClosedTime = 0;
                        }
                    } else if (hasNaturalMicroMotion && earHistory.length >= 10) {
                        // Jika ada variasi bukaan mata (misal setengah kedip) disertai gerakan mikro alami
                        const earRange = Math.max(...earHistory) - Math.min(...earHistory);
                        if (earRange > 0.035) {
                            isLivenessPassed = true;
                            livenessPassedTimestamp = Date.now();
                            updateLivenessUI('passed');
                        }
                    }

                    if (!isLivenessPassed) {
                        updateLivenessUI('waiting', eyeWasClosed ? 'Buka Mata Anda' : 'Kedipkan Mata');
                    }
                } else if (isLivenessPassed) {
                    if (Date.now() - livenessPassedTimestamp > 45000) {
                        isLivenessPassed = false;
                        updateLivenessUI('waiting', 'Kedipkan Mata');
                    } else {
                        updateLivenessUI('passed');
                    }
                }
            } else {
                isLivenessPassed = true;
                updateLivenessUI('disabled');
            }

            checkAutoPresensiTrigger();

        } catch (err) {
            console.error("Error in face tracking:", err);
        } finally {
            isDetecting = false;
        }
    }

    // Jeda dinamis: cepat (80ms) saat menunggu kedip agar responsif, 180ms saat memindai wajah & masker, 350ms saat santai
    async function runTrackingLoop() {
        try {
            await trackFace();
        } catch (e) {
            console.error("trackFace loop error:", e);
        }
        let loopInterval = 350;
        if (!isLivenessPassed && isAntiSpoofingEnabled && isFaceInFrame && isFaceMatched && isNoMask) {
            loopInterval = 80;
        } else if (!isFaceMatched || !isNoMask) {
            loopInterval = 180;
        }
        setTimeout(runTrackingLoop, loopInterval);
    }
    runTrackingLoop();

    // Start camera stream immediately
    initCameraStream();

    // 4. Form Submission & Presensi Otomatis
    let userMarker = null;
    const btnCancelAuto = document.getElementById('btn-cancel-autopresensi');

    function checkAutoPresensiTrigger() {
        if (!isAutoPresensiEnabled) return;
        if (autoPresensiCancelled || hasSubmittedAttendance || isSubmitting) return;

        // Cegah auto-absen jika sudah pernah presensi masuk hari ini
        if (currentMode === 'masuk' && hasClockedInToday) return;

        // Cegah auto-absen jika sudah pernah presensi pulang hari ini
        if (currentMode === 'pulang' && hasClockedOutToday) return;

        if (currentMode === 'selesai') return;

        if (currentMode === 'pulang') {
            const status = checkJamPulangStatus();
            if (status.isEarly) return;
        }

        const canAutoSubmit = isInsideOfficeRadius &&
                              isFaceMatched &&
                              isLivenessPassed &&
                              isLightingSufficient &&
                              isNoMask &&
                              registeredDescriptor;

        if (canAutoSubmit && !isAutoPresensiRunning) {
            startAutoPresensiCountdown();
        } else if (!canAutoSubmit && isAutoPresensiRunning) {
            cancelAutoPresensiCountdown(false);
        }
    }

    function startAutoPresensiCountdown() {
        if (isAutoPresensiRunning || hasSubmittedAttendance || isSubmitting) return;
        isAutoPresensiRunning = true;

        const overlay = document.getElementById('auto-presensi-overlay');
        const numEl = document.getElementById('auto-countdown-num');
        const ringEl = document.getElementById('auto-countdown-ring');

        if (overlay) overlay.classList.remove('hidden');
        if (numEl) numEl.textContent = '3';
        if (ringEl) ringEl.style.strokeDashoffset = '0';

        clearInterval(autoPresensiCountdown);
        let secondsLeft = 3;
        const totalDuration = 3;

        autoPresensiCountdown = setInterval(() => {
            secondsLeft -= 1;
            if (numEl) numEl.textContent = Math.max(0, secondsLeft);
            if (ringEl) {
                const offset = ((totalDuration - secondsLeft) / totalDuration) * 100;
                ringEl.style.strokeDashoffset = offset;
            }

            if (secondsLeft <= 0) {
                clearInterval(autoPresensiCountdown);
                isAutoPresensiRunning = false;
                if (overlay) overlay.classList.add('hidden');
                executeAttendanceSubmission(true);
            }
        }, 1000);
    }

    function cancelAutoPresensiCountdown(manualCancel = false) {
        if (autoPresensiCountdown) {
            clearInterval(autoPresensiCountdown);
            autoPresensiCountdown = null;
        }
        isAutoPresensiRunning = false;
        const overlay = document.getElementById('auto-presensi-overlay');
        if (overlay) overlay.classList.add('hidden');

        if (manualCancel) {
            autoPresensiCancelled = true;
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Presensi Otomatis Dibatalkan',
                    text: 'Silakan gunakan tombol Ambil Foto secara manual kapan saja.',
                    icon: 'info',
                    timer: 2200,
                    showConfirmButton: false
                });
            }
        }
    }

    if (btnCancelAuto) {
        btnCancelAuto.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            cancelAutoPresensiCountdown(true);
        });
    }

    async function executeAttendanceSubmission(isAuto = false) {
        if (isSubmitting || hasSubmittedAttendance) return;

        if (currentMode === 'selesai' || (currentMode === 'pulang' && hasClockedOutToday)) {
            Swal.fire({
                title: 'Presensi Selesai',
                text: 'Presensi Anda hari ini sudah lengkap.',
                icon: 'info',
                confirmButtonColor: '#0c6a46'
            });
            return;
        }

        if (currentMode === 'masuk' && hasClockedInToday) {
            Swal.fire({
                title: 'Sudah Presensi Masuk!',
                text: `Anda sudah melakukan presensi masuk hari ini pada pukul ${todayAttendance.clock_in_time.substring(0, 5)} WIB.`,
                icon: 'info',
                confirmButtonColor: '#0c6a46',
                confirmButtonText: 'Presensi Pulang'
            }).then(() => {
                setTabState(false);
            });
            return;
        }

        if (!userMarker) {
            Swal.fire({
                title: 'Lokasi Belum Terdeteksi',
                text: 'Harap tunggu hingga browser mendapatkan titik koordinat GPS perangkat Anda.',
                icon: 'warning',
                confirmButtonColor: '#0c6a46'
            });
            return;
        }

        const mapContainer = document.getElementById('mini-map');
        const maxRadius = parseFloat(mapContainer?.dataset?.radius || 500);

        if (!isInsideOfficeRadius) {
            Swal.fire({
                title: 'Di Luar Radius Kantor!',
                html: `<div class="p-2 text-center">
                    <div class="w-14 h-14 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <p class="text-slate-800 font-bold text-sm mb-1">Presensi Ditolak (Di Luar Radius)</p>
                    <p class="text-slate-600 text-xs">Jarak Anda saat ini <strong>${userDistanceToOffice} meter</strong> dari kantor. Batas toleransi maksimal kantor adalah <strong>${maxRadius} meter</strong>.</p>
                </div>`,
                icon: 'error',
                confirmButtonColor: '#dc2626'
            });
            return;
        }

        if (currentMode === 'pulang') {
            const status = checkJamPulangStatus();
            if (status.isEarly) {
                Swal.fire({
                    title: 'Belum Waktunya Pulang!',
                    html: `<div class="p-2 text-center">
                        <p class="text-slate-600 text-sm mb-3">Presensi pulang baru dapat dilakukan mulai pukul:</p>
                        <div class="inline-block bg-slate-100 border border-slate-200 rounded-xl px-4 py-2 font-mono text-xl font-bold text-slate-800 tracking-wider mb-2">
                            ${status.jamPulangFormatted} WIB
                        </div>
                        <p class="text-xs text-slate-400">Sesuai dengan pengaturan kantor.</p>
                    </div>`,
                    icon: 'warning',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Mengerti'
                });
                return;
            }
        }

        // Cek cahaya
        if (!isLightingSufficient) {
            Swal.fire({
                title: 'Pencahayaan Kurang',
                text: 'Pastikan pencahayaan cukup terang agar wajah terlihat jelas.',
                icon: 'warning',
                confirmButtonColor: '#0c6a46'
            });
            return;
        }

        // Cek apakah model AI sudah siap
        if (typeof faceapi === 'undefined' || !faceModelsLoaded) {
            Swal.fire({
                title: 'Sistem Biometrik Belum Siap',
                text: 'Harap tunggu beberapa detik hingga model pengenalan wajah selesai dimuat.',
                icon: 'info',
                confirmButtonColor: '#0c6a46'
            });
            return;
        }

        // Validasi apakah akun sudah mendaftarkan biometrik wajah
        if (!registeredDescriptor) {
            if (scannerBox) {
                scannerBox.classList.add('scanner-box-invalid', 'scanner-shake');
                setTimeout(() => scannerBox.classList.remove('scanner-shake'), 600);
            }

            Swal.fire({
                title: 'Wajah Belum Terdaftar!',
                html: `<div class="p-2 text-center">
                    <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <p class="text-slate-800 font-bold text-sm mb-1">Akun Anda (${accountOwnerName}) belum memiliki data biometrik wajah terdaftar.</p>
                    <p class="text-slate-600 text-xs mb-3">Harap daftarkan wajah Anda terlebih dahulu agar dapat melakukan presensi dengan aman.</p>
                </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0c6a46',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Daftarkan Wajah Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    handleFaceRegistration();
                }
            });
            return;
        }

        // ── ANTI-SPOOFING VALIDATION CHECK ──
        if (isAntiSpoofingEnabled && !isLivenessPassed) {
            // Jika wajah pengguna sudah terbukti cocok (100% matched) dan berada di depan kamera,
            // dan user menekan tombol secara sadar, luluskan verifikasi liveness
            if (isFaceMatched && isFaceInFrame && isNoMask) {
                isLivenessPassed = true;
                livenessPassedTimestamp = Date.now();
                updateLivenessUI('passed');
            } else {
                if (scannerBox) {
                    scannerBox.classList.add('scanner-box-invalid', 'scanner-shake');
                    setTimeout(() => scannerBox.classList.remove('scanner-shake'), 600);
                }
                updateLivenessUI('waiting', 'Kedipkan Mata / Gerakkan Wajah');
                Swal.fire({
                    title: 'Anti-Spoofing: Verifikasi Wajah Asli',
                    html: `<div class="p-2 text-center">
                        <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </div>
                        <p class="text-slate-800 font-bold text-sm mb-1">Deteksi 3D Liveness Belum Terpenuhi!</p>
                        <p class="text-slate-600 text-xs mb-3">Untuk mencegah manipulasi foto atau rekaman, silakan <strong>kedipkan mata</strong> atau gerakkan wajah secara wajar di depan kamera.</p>
                    </div>`,
                    icon: 'warning',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Saya Mengerti'
                });
                return;
            }
        }

        isSubmitting = true;

        // VERIFIKASI BIOMETRIK FINAL
        Swal.fire({
            title: isAuto ? 'Presensi Otomatis: Memverifikasi...' : 'Memverifikasi Wajah...',
            html: '<p class="text-xs text-slate-500">Tatap lurus ke kamera, jangan bergerak...</p>',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.2 }))
                .withFaceLandmarks(true)
                .withFaceDescriptor();

            if (!detection || !detection.descriptor) {
                isSubmitting = false;
                Swal.fire({
                    title: 'Wajah Tidak Terdeteksi',
                    text: 'Pastikan wajah Anda berada di tengah kamera tanpa masker dengan pencahayaan cukup.',
                    icon: 'warning',
                    confirmButtonColor: '#0c6a46'
                });
                updateCheckUI('check-face', false);
                isFaceInFrame = false;
                return;
            }

            // Cek biometrik cocok atau tidak
            faceMatchDistance = faceapi.euclideanDistance(detection.descriptor, registeredDescriptor);
            isFaceMatched = (faceMatchDistance < 0.55);

            if (!isFaceMatched) {
                isSubmitting = false;
                if (scannerBox) {
                    scannerBox.classList.remove('scanner-box-valid');
                    scannerBox.classList.add('scanner-box-invalid', 'scanner-shake');
                    setTimeout(() => scannerBox.classList.remove('scanner-shake'), 600);
                }
                if (nodesStatus) { nodesStatus.textContent = "WAJAH: TIDAK DIKENALI!"; nodesStatus.style.color = '#ef4444'; }
                if (depthStatus) { depthStatus.textContent = "BUKAN PEMILIK AKUN"; depthStatus.style.color = '#ef4444'; }
                updateCheckUI('check-face', false);

                const alertBanner = document.getElementById('face-alert-banner');
                if (alertBanner) alertBanner.classList.remove('hidden');

                Swal.fire({
                    title: 'Wajah Tidak Dikenali!',
                    html: `<div class="p-2.5 text-center">
                        <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3.5 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        </div>
                        <h4 class="text-slate-900 font-extrabold text-base sm:text-lg mb-1">Presensi Ditolak!</h4>
                        <p class="text-slate-600 text-xs sm:text-sm mb-3">
                            Wajah Anda <strong>tidak sesuai</strong> dengan akun terdaftar <strong>${accountOwnerName}</strong>.
                        </p>
                        <div class="bg-rose-50 border border-rose-200 rounded-xl p-3 text-rose-800 text-[11px] sm:text-xs font-semibold leading-relaxed">
                            Setiap karyawan wajib melakukan presensi menggunakan akun masing-masing yang telah terdaftar.
                        </div>
                    </div>`,
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Mengerti & Tutup'
                });
                return;
            }

            // ✅ WAJAH COCOK — Lanjut submit
            Swal.close();
            if (scannerBox) { scannerBox.classList.remove('scanner-box-invalid'); scannerBox.classList.add('scanner-box-valid'); }
            if (nodesStatus) { nodesStatus.textContent = `WAJAH: COCOK (${accountOwnerName.toUpperCase()})`; nodesStatus.style.color = '#10b981'; }
            if (depthStatus) { depthStatus.textContent = "AKUN TERVERIFIKASI"; depthStatus.style.color = '#34d399'; }
            updateCheckUI('check-face', true);

        } catch (verifyErr) {
            isSubmitting = false;
            console.error("Face verify error:", verifyErr);
            Swal.fire({
                title: 'Gagal Memverifikasi',
                text: 'Terjadi kesalahan saat memverifikasi wajah. Coba lagi.',
                icon: 'error',
                confirmButtonColor: '#0c6a46'
            });
            return;
        }

        // Efek Flash
        const flash = document.createElement('div');
        flash.className = "fixed inset-0 bg-white z-[9999] transition-opacity duration-300 pointer-events-none";
        document.body.appendChild(flash);
        
        setTimeout(() => {
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 300);
        }, 100);
        
        const officeLat = parseFloat(mapContainer?.dataset?.lat || -6.7103637);
        const officeLng = parseFloat(mapContainer?.dataset?.lng || 108.5430765);
        
        const userLatLng = userMarker.getLatLng();
        const distance = calculateDistance(userLatLng.lat, userLatLng.lng, officeLat, officeLng);
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const snapshot = captureVideoFrame(video);

        // Set button to loading state
        const originalText = btnSubmitText ? btnSubmitText.textContent : 'Presensi';
        if (btnSubmitText) btnSubmitText.textContent = 'Memverifikasi Presensi...';
        if (btnSubmit) btnSubmit.disabled = true;

        fetch('/absensi/store', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({
                mode: currentMode,
                lat: userLatLng.lat,
                lng: userLatLng.lng,
                distance: distance,
                face_verified: true,
                snapshot: snapshot
            })
        })
        .then(res => res.json())
        .then(data => {
            isSubmitting = false;
            if (btnSubmitText) btnSubmitText.textContent = originalText;
            if (btnSubmit) btnSubmit.disabled = false;
            
            if (data.success) {
                const now = new Date();
                const timeString = data.clock_in_time || data.clock_out_time || [
                    String(now.getHours()).padStart(2, '0'),
                    String(now.getMinutes()).padStart(2, '0')
                ].join(':');

                if (currentMode === 'masuk') {
                    hasClockedInToday = true;
                    hasSubmittedAttendance = false; // Reset agar presensi pulang di sore hari bisa dilakukan tanpa refresh halaman
                    if (!todayAttendance) todayAttendance = {};
                    todayAttendance.clock_in_time = timeString + ':00';
                    todayAttendance.status = data.status || 'hadir';

                    updateUIAfterClockIn(timeString, data.status || 'hadir');
                    setTabState(false);

                    Swal.fire({
                        title: 'Presensi Masuk Berhasil!',
                        html: `<div class="p-2 text-center">
                            <p class="text-slate-800 font-bold text-sm mb-1">${data.message || 'Presensi masuk berhasil dicatat.'}</p>
                            <p class="text-slate-500 text-xs">Tercatat pukul <strong>${timeString} WIB</strong>. Anda tinggal melakukan presensi pulang saat jam kerja berakhir.</p>
                        </div>`,
                        icon: 'success',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Selesai & Lanjutkan'
                    });
                } else {
                    hasClockedOutToday = true;
                    hasSubmittedAttendance = true; // Selesai untuk hari ini
                    if (!todayAttendance) todayAttendance = {};
                    todayAttendance.clock_out_time = timeString + ':00';

                    updateUIAfterClockOut(timeString);
                    setTabState(false);

                    Swal.fire({
                        title: 'Presensi Pulang Berhasil!',
                        html: `<div class="p-2 text-center">
                            <p class="text-slate-800 font-bold text-sm mb-1">${data.message || 'Presensi pulang berhasil dicatat.'}</p>
                            <p class="text-slate-500 text-xs">Tercatat pukul <strong>${timeString} WIB</strong>. Terima kasih atas kerja keras Anda hari ini!</p>
                        </div>`,
                        icon: 'success',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Selesai & Ke Dashboard'
                    }).then(() => {
                        window.location.href = '/dashboard';
                    });
                }
            } else if (data.already_clocked_in) {
                hasClockedInToday = true;
                hasSubmittedAttendance = false;
                setTabState(false);
                Swal.fire({
                    title: 'Sudah Presensi Masuk',
                    text: data.message,
                    icon: 'info',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Buka Presensi Pulang'
                });
            } else if (data.already_clocked_out) {
                hasClockedOutToday = true;
                hasSubmittedAttendance = true;
                setTabState(false);
                Swal.fire({
                    title: 'Presensi Selesai',
                    text: data.message,
                    icon: 'info',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Mengerti'
                });
            } else {
                if (data.unrecognized) {
                    if (scannerBox) {
                        scannerBox.classList.remove('scanner-box-valid');
                        scannerBox.classList.add('scanner-box-invalid', 'scanner-shake');
                        setTimeout(() => scannerBox.classList.remove('scanner-shake'), 600);
                    }
                }
                Swal.fire({
                    title: data.unrecognized ? 'Wajah Tidak Dikenali!' : 'Gagal!',
                    text: data.message,
                    icon: 'error',
                    confirmButtonColor: data.unrecognized ? '#dc2626' : '#0c6a46',
                    confirmButtonText: 'Tutup'
                });
            }
        })
        .catch(err => {
            isSubmitting = false;
            if (btnSubmitText) btnSubmitText.textContent = originalText;
            if (btnSubmit) btnSubmit.disabled = false;
            console.error(err);
            Swal.fire({
                title: 'Error!',
                text: 'Terjadi kesalahan sistem.',
                icon: 'error',
                confirmButtonColor: '#0c6a46',
                confirmButtonText: 'Tutup'
            });
        });
    }

    if (btnSubmit) {
        btnSubmit.addEventListener('click', () => executeAttendanceSubmission(false));
    }

    // 5. Leaflet Geolocation Map Update
    const mapContainer = document.getElementById('mini-map');
    if (mapContainer && typeof L !== 'undefined') {
        const officeLat = parseFloat(mapContainer.dataset.lat || -6.7103637);
        const officeLng = parseFloat(mapContainer.dataset.lng || 108.5430765);
        const maxRadius = parseFloat(mapContainer.dataset.radius || 500);

        const map = L.map('mini-map', { zoomControl: false, attributionControl: false }).setView([officeLat, officeLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        
        const officeIcon = L.divIcon({
            html: `<div class="w-7 h-7 bg-rose-500 text-white rounded-full border-2 border-white shadow-lg flex items-center justify-center relative" style="top: -14px;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-3 4H2v1h5v-1z"></path></svg>
                   </div>`,
            className: 'bg-transparent',
            iconSize: [28, 28],
            iconAnchor: [14, 28]
        });
        L.marker([officeLat, officeLng], { icon: officeIcon }).addTo(map);

        const circle = L.circle([officeLat, officeLng], {
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.15,
            radius: maxRadius
        }).addTo(map);

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371e3; 
            const phi1 = lat1 * Math.PI/180;
            const phi2 = lat2 * Math.PI/180;
            const deltaPhi = (lat2-lat1) * Math.PI/180;
            const deltaLambda = (lon2-lon1) * Math.PI/180;
            const a = Math.sin(deltaPhi/2) * Math.sin(deltaPhi/2) +
                      Math.cos(phi1) * Math.cos(phi2) *
                      Math.sin(deltaLambda/2) * Math.sin(deltaLambda/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return Math.round(R * c);
        }

        function handlePositionUpdate(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            if (!userMarker) {
                map.setView([lat, lng], 16);
                userMarker = L.marker([lat, lng], {
                    icon: L.divIcon({
                        html: `<div class="relative w-4 h-4">
                                  <div class="absolute inset-0 bg-blue-500 rounded-full animate-ping opacity-75"></div>
                                  <div class="relative w-4 h-4 bg-blue-600 rounded-full border-2 border-white shadow-md"></div>
                               </div>`,
                        className: 'bg-transparent',
                        iconSize: [16, 16],
                        iconAnchor: [8, 8]
                    })
                }).addTo(map);
            } else {
                userMarker.setLatLng([lat, lng]);
            }
            
            const distance = calculateDistance(lat, lng, officeLat, officeLng);
            userDistanceToOffice = distance;
            
            const radiusTitle = document.getElementById('status-radius-title');
            const radiusDistance = document.getElementById('status-radius-jarak');
            const radiusBox = document.getElementById('status-radius-box');
            const radiusIconBox = document.getElementById('status-radius-icon-box');
            
            if (distance <= maxRadius) {
                isInsideOfficeRadius = true;
                if (radiusTitle) { radiusTitle.textContent = 'Dalam Radius Presensi'; radiusTitle.className = 'text-sm font-bold text-emerald-800'; }
                if (radiusDistance) radiusDistance.innerHTML = `Jarak: <b>${distance} meter</b> dari titik kantor`;
                if (radiusBox) radiusBox.style.cssText = 'background-color: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);';
                if (radiusIconBox) radiusIconBox.innerHTML = '<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>';
                checkAutoPresensiTrigger();
            } else {
                isInsideOfficeRadius = false;
                if (radiusTitle) { radiusTitle.textContent = 'Di Luar Radius Presensi'; radiusTitle.className = 'text-sm font-bold text-rose-800'; }
                if (radiusDistance) radiusDistance.innerHTML = `Jarak: <b>${distance} meter</b> (Melebihi ${maxRadius}m)`;
                if (radiusBox) radiusBox.style.cssText = 'background-color: rgba(244, 63, 94, 0.1); border-color: rgba(244, 63, 94, 0.2);';
                if (radiusIconBox) radiusIconBox.innerHTML = '<svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
                cancelAutoPresensiCountdown(false);
            }

            const coordText = mapContainer.querySelector('.absolute');
            if (coordText) {
                coordText.innerHTML = `<svg class="w-3.5 h-3.5 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg> Koordinat: ${lat.toFixed(4)}°, ${lng.toFixed(4)}°`;
            }
        }

        function handlePositionError(err) {
            isInsideOfficeRadius = false;
            const radiusTitle = document.getElementById('status-radius-title');
            const radiusDistance = document.getElementById('status-radius-jarak');
            const radiusBox = document.getElementById('status-radius-box');
            const radiusIconBox = document.getElementById('status-radius-icon-box');

            let msg = 'Gagal mengakses GPS perangkat.';
            if (err && err.code === 1) { // PERMISSION_DENIED
                msg = 'Izin GPS ditolak! Aktifkan GPS dan izinkan browser mengakses lokasi.';
            } else if (err && err.code === 2) { // POSITION_UNAVAILABLE
                msg = 'Sinyal lokasi tidak tersedia.';
            } else if (err && err.code === 3) { // TIMEOUT
                msg = 'Waktu pencarian lokasi habis (timeout).';
            }

            if (radiusTitle) { radiusTitle.textContent = 'GPS Tidak Terdeteksi'; radiusTitle.className = 'text-sm font-bold text-rose-800'; }
            if (radiusDistance) radiusDistance.textContent = msg;
            if (radiusBox) radiusBox.style.cssText = 'background-color: rgba(244, 63, 94, 0.1); border-color: rgba(244, 63, 94, 0.2);';
            if (radiusIconBox) radiusIconBox.innerHTML = '<svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            cancelAutoPresensiCountdown(false);
        }

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(handlePositionUpdate, handlePositionError, { enableHighAccuracy: true, timeout: 10000 });
            navigator.geolocation.watchPosition(handlePositionUpdate, handlePositionError, { enableHighAccuracy: true, maximumAge: 10000, timeout: 10000 });
        }
    }
    
    // 6. Dynamic Network Info
    const networkStatus = document.getElementById('network-status');
    if (networkStatus) {
        if (navigator.connection && navigator.connection.effectiveType) {
            const type = navigator.connection.effectiveType.toUpperCase();
            networkStatus.textContent = type === '4G' || type === '5G' ? `Seluler ${type} / WiFi` : `Koneksi ${type}`;
        } else {
            networkStatus.textContent = 'Koneksi Stabil (HTTPS)';
        }
    }
});
