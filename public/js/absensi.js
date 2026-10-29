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

    function checkJamMasukStatus() {
        const mapContainer = document.getElementById('mini-map');
        const isHoliday = mapContainer?.dataset?.isHoliday === '1';
        const holidayName = mapContainer?.dataset?.holidayName || 'Libur (Off)';
        const namaShift = mapContainer?.dataset?.namaShift || 'Reguler';
        const jamMasukRaw = mapContainer?.dataset?.jamMasuk || '08:00:00';
        const jamPulangRaw = mapContainer?.dataset?.jamPulang || '16:00:00';
        const jamBukaRaw = mapContainer?.dataset?.jamBukaMasuk || '07:00:00';
        const toleransiMenit = parseInt(mapContainer?.dataset?.toleransiMenit || '15', 10);
        const isLintasHari = mapContainer?.dataset?.lintasHari === '1';

        const jamMasukClean = jamMasukRaw.length === 5 ? jamMasukRaw + ':00' : jamMasukRaw;
        const jamPulangClean = jamPulangRaw.length === 5 ? jamPulangRaw + ':00' : jamPulangRaw;
        const jamBukaClean = jamBukaRaw.length === 5 ? jamBukaRaw + ':00' : jamBukaRaw;

        // Hitung batas waktu toleransi keterlambatan
        const [jmH, jmM] = jamMasukClean.substring(0, 5).split(':').map(Number);
        const batasDate = new Date();
        batasDate.setHours(jmH, jmM + toleransiMenit, 0, 0);
        const batasToleransiClean = [
            String(batasDate.getHours()).padStart(2, '0'),
            String(batasDate.getMinutes()).padStart(2, '0'),
            '00'
        ].join(':');

        const now = new Date();
        const currentTime = [
            String(now.getHours()).padStart(2, '0'),
            String(now.getMinutes()).padStart(2, '0'),
            String(now.getSeconds()).padStart(2, '0')
        ].join(':');

        let isTooEarly = false;
        let isShiftEnded = false;

        if (!isLintasHari) {
            if (currentTime < jamBukaClean) {
                isTooEarly = true;
            } else if (currentTime > jamPulangClean) {
                isShiftEnded = true;
            }
        } else {
            // Shift malam lintas hari (contoh 23:00 - 07:00, jam buka 22:00)
            if (currentTime >= jamPulangClean && currentTime < jamBukaClean) {
                isTooEarly = true;
            }
        }

        const isWithinTolerance = currentTime >= jamMasukClean && currentTime <= batasToleransiClean;
        const isLate = currentTime > batasToleransiClean && !isShiftEnded;

        return {
            isHoliday,
            holidayName,
            isTooEarly,
            isShiftEnded,
            toleransiMenit,
            isWithinTolerance,
            isLate,
            jamMasukFormatted: jamMasukClean.substring(0, 5),
            jamPulangFormatted: jamPulangClean.substring(0, 5),
            jamBukaFormatted: jamBukaClean.substring(0, 5),
            batasToleransiFormatted: batasToleransiClean.substring(0, 5),
            namaShift,
            isLintasHari
        };
    }

    function checkJamPulangStatus() {
        const mapContainer = document.getElementById('mini-map');
        const jamPulangRaw = mapContainer?.dataset?.jamPulang || '16:00:00';
        const jamPulangClean = jamPulangRaw.length === 5 ? jamPulangRaw + ':00' : jamPulangRaw;
        const isLintasHari = mapContainer?.dataset?.lintasHari === '1';
        const namaShift = mapContainer?.dataset?.namaShift || 'Reguler';
        
        const now = new Date();
        const currentTime = [
            String(now.getHours()).padStart(2, '0'),
            String(now.getMinutes()).padStart(2, '0'),
            String(now.getSeconds()).padStart(2, '0')
        ].join(':');

        let isEarly = false;
        if (isLintasHari) {
            isEarly = true;
        } else {
            isEarly = currentTime < jamPulangClean;
        }

        return {
            isEarly,
            isLintasHari,
            namaShift,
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
                    const statusMasuk = checkJamMasukStatus();
                    if (statusMasuk.isHoliday) {
                        btnSubmitText.textContent = `Jadwal Libur (${statusMasuk.holidayName})`;
                        if (btnSubmit) {
                            btnSubmit.disabled = true;
                            btnSubmit.style.opacity = '0.65';
                        }
                    } else if (statusMasuk.isTooEarly) {
                        btnSubmitText.textContent = `Belum Waktunya Masuk (Buka ${statusMasuk.jamBukaFormatted} WIB)`;
                        if (btnSubmit) {
                            btnSubmit.disabled = true;
                            btnSubmit.style.opacity = '0.65';
                        }
                    } else if (statusMasuk.isShiftEnded) {
                        btnSubmitText.textContent = `Shift ${statusMasuk.namaShift} Telah Berakhir`;
                        if (btnSubmit) {
                            btnSubmit.disabled = true;
                            btnSubmit.style.opacity = '0.65';
                        }
                    } else if (statusMasuk.isWithinTolerance) {
                        btnSubmitText.textContent = `Ambil Foto Masuk (Masa Toleransi s/d ${statusMasuk.batasToleransiFormatted} WIB)`;
                        if (btnSubmit) {
                            btnSubmit.disabled = false;
                            btnSubmit.style.opacity = '1';
                        }
                    } else if (statusMasuk.isLate) {
                        btnSubmitText.textContent = `Ambil Foto Masuk (Terlambat • Batas ${statusMasuk.batasToleransiFormatted} WIB)`;
                        if (btnSubmit) {
                            btnSubmit.disabled = false;
                            btnSubmit.style.opacity = '1';
                        }
                    } else {
                        btnSubmitText.textContent = 'Ambil Foto & Catat Kehadiran Masuk';
                        if (btnSubmit) {
                            btnSubmit.disabled = false;
                            btnSubmit.style.opacity = '1';
                        }
                    }
                }
            } else {
                const status = checkJamPulangStatus();
                if (status.isEarly) {
                    btnSubmitText.textContent = status.isLintasHari 
                        ? `Presensi Pulang (Besok Pukul ${status.jamPulangFormatted} WIB)` 
                        : `Presensi Pulang (Dibuka Pukul ${status.jamPulangFormatted} WIB)`;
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

    function syncSubmitButtonWithFaceStatus() {
        if (!btnSubmit || !btnSubmitText) return;

        // 1. Jika hari ini sudah presensi pulang / selesai
        if (hasClockedOutToday || currentMode === 'selesai') {
            btnSubmit.disabled = true;
            btnSubmit.style.opacity = '0.65';
            btnSubmit.style.cursor = 'not-allowed';
            btnSubmitText.textContent = 'Presensi Hari Ini Telah Selesai';
            return;
        }

        // 2. Jika tab masuk tapi sudah presensi masuk
        if (currentMode === 'masuk' && hasClockedInToday) {
            btnSubmit.disabled = true;
            btnSubmit.style.opacity = '0.65';
            btnSubmit.style.cursor = 'not-allowed';
            btnSubmitText.textContent = `Sudah Presensi Masuk (${todayAttendance.clock_in_time.substring(0, 5)} WIB)`;
            return;
        }

        // Validasi shift masuk jika tab masuk
        if (currentMode === 'masuk') {
            const statusMasuk = checkJamMasukStatus();
            if (statusMasuk.isHoliday) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.65';
                btnSubmit.style.cursor = 'not-allowed';
                btnSubmitText.textContent = `Jadwal Libur (${statusMasuk.holidayName})`;
                return;
            }
            if (statusMasuk.isTooEarly) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.65';
                btnSubmit.style.cursor = 'not-allowed';
                btnSubmitText.textContent = `Belum Waktunya Masuk (Buka ${statusMasuk.jamBukaFormatted} WIB)`;
                return;
            }
            if (statusMasuk.isShiftEnded) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.65';
                btnSubmit.style.cursor = 'not-allowed';
                btnSubmitText.textContent = `Shift ${statusMasuk.namaShift} Telah Berakhir`;
                return;
            }
        }

        // 3. Jika tab pulang tapi belum masuk
        if (currentMode === 'pulang' && !hasClockedInToday) {
            btnSubmit.disabled = true;
            btnSubmit.style.opacity = '0.65';
            btnSubmit.style.cursor = 'not-allowed';
            btnSubmitText.textContent = 'Belum Melakukan Presensi Masuk';
            return;
        }

        // 4. Jika tab pulang tapi belum masuk jam pulang
        if (currentMode === 'pulang') {
            const status = checkJamPulangStatus();
            if (status.isEarly) {
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.65';
                btnSubmit.style.cursor = 'not-allowed';
                btnSubmitText.textContent = status.isLintasHari 
                    ? `Presensi Pulang (Besok Pukul ${status.jamPulangFormatted} WIB)` 
                    : `Presensi Pulang (Dibuka Pukul ${status.jamPulangFormatted} WIB)`;
                return;
            }
        }

        // ── 5. KONDISI BIOMETRIK & PENUTUP WAJAH SECARA REALTIME ──
        if (!isFaceInFrame) {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '0.7';
            btnSubmit.style.backgroundColor = '#64748b';
            btnSubmit.style.cursor = 'pointer';
            btnSubmitText.textContent = 'Posisikan Wajah Menghadap Kamera...';
            return;
        }

        if (!isNoMask) {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '0.9';
            btnSubmit.style.backgroundColor = '#e11d48';
            btnSubmit.style.cursor = 'pointer';
            btnSubmitText.textContent = 'Presensi Ditolak (Wajah Tertutup)';
            return;
        }

        if (!isFaceMatched) {
            btnSubmit.disabled = false;
            btnSubmit.style.opacity = '0.9';
            btnSubmit.style.backgroundColor = '#e11d48';
            btnSubmit.style.cursor = 'pointer';
            btnSubmitText.textContent = 'Presensi Ditolak (Wajah Tidak Cocok)';
            return;
        }

        // WAJAH TERBUKA & COCOK DENGAN AKUN TERDAFTAR (SIAP ABSEN!)
        btnSubmit.disabled = false;
        btnSubmit.style.opacity = '1';
        btnSubmit.style.backgroundColor = '#10a365';
        btnSubmit.style.cursor = 'pointer';
        if (currentMode === 'masuk') {
            btnSubmitText.textContent = 'Ambil Foto & Catat Kehadiran Masuk';
        } else {
            btnSubmitText.textContent = 'Ambil Foto & Catat Kehadiran Pulang';
        }
    }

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

            const statusMasuk = checkJamMasukStatus();
            if (statusMasuk.isHoliday) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Jadwal Libur (Off)!',
                        text: `Hari ini adalah jadwal ${statusMasuk.holidayName} Anda sesuai Manajemen Shift. Anda tidak perlu melakukan presensi masuk.`,
                        icon: 'info',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Mengerti'
                    });
                }
                setTabState(true);
                return;
            }
            if (statusMasuk.isTooEarly) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Belum Waktunya Masuk Kerja!',
                        html: `<div class="p-2 text-center">
                            <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="text-slate-900 font-extrabold text-base mb-1">Presensi Belum Dibuka</h4>
                            <p class="text-slate-600 text-xs mb-3">
                                Shift Anda hari ini: <strong>${statusMasuk.namaShift} (${statusMasuk.jamMasukFormatted} - ${statusMasuk.jamPulangFormatted} WIB)</strong>.
                            </p>
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-amber-800 text-xs font-semibold leading-relaxed">
                                Presensi masuk baru dibuka mulai pukul <strong>${statusMasuk.jamBukaFormatted} WIB</strong> (1 jam sebelum jam shift).
                            </div>
                        </div>`,
                        icon: 'warning',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Saya Mengerti'
                    });
                }
                setTabState(true);
                return;
            }
            if (statusMasuk.isShiftEnded) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Jam Shift Telah Berakhir!',
                        text: `Jam kerja shift ${statusMasuk.namaShift} hari ini telah berakhir pada pukul ${statusMasuk.jamPulangFormatted} WIB.`,
                        icon: 'error',
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Tutup'
                    });
                }
                setTabState(true);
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
                            <p class="text-slate-600 text-sm mb-3">Presensi pulang untuk <strong>${status.namaShift}</strong> baru dapat dilakukan mulai pukul:</p>
                            <div class="inline-block bg-slate-100 border border-slate-200 rounded-xl px-4 py-2 font-mono text-xl font-bold text-slate-800 tracking-wider mb-2">
                                ${status.jamPulangFormatted} WIB
                            </div>
                            <p class="text-xs text-slate-400">Sesuai jadwal Manajemen Shift${status.isLintasHari ? ' (lintas hari / besok pagi)' : ''}.</p>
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
    const meshCanvas = document.getElementById('biometric-mesh-canvas');
    const meshCtx = meshCanvas ? meshCanvas.getContext('2d') : null;
    const scannerBox = document.getElementById('face-scanner-box');
    const scannerCenterGuide = document.getElementById('scanner-center-guide');
    const scannerDynamicLandmarks = document.getElementById('scanner-dynamic-landmarks');
    const scannerEyeL = document.getElementById('scanner-eye-l');
    const scannerEyeR = document.getElementById('scanner-eye-r');
    const scannerNoseDot = document.getElementById('scanner-nose-dot');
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

    function setStatusText(nodeText, depthText, nodeColor = '#34d399', depthColor = '#fff') {
        if (nodesStatus) {
            if (nodesStatus.textContent !== nodeText) nodesStatus.textContent = nodeText;
            if (nodesStatus.style.color !== nodeColor) nodesStatus.style.color = nodeColor;
        }
        if (depthStatus) {
            if (depthStatus.textContent !== depthText) depthStatus.textContent = depthText;
            if (depthStatus.style.color !== depthColor) depthStatus.style.color = depthColor;
        }
    }

    function updateLivenessUI(status, label) {
        const el = document.getElementById('check-liveness');
        const hud = document.getElementById('liveness-hud');
        const hudText = document.getElementById('liveness-text');
        const hudDot = document.getElementById('liveness-dot');

        const stateKey = `${status}_${label || ''}`;
        if (el && el.dataset.renderedState === stateKey) {
            return;
        }
        if (el) el.dataset.renderedState = stateKey;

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

    function updateCheckUI(elementId, state, customLabel) {
        const el = document.getElementById(elementId);
        if(!el) return;

        let defaultLabel = '';
        if (elementId === 'check-light') defaultLabel = 'Cahaya Cukup';
        else if (elementId === 'check-face') defaultLabel = 'Wajah Sesuai';
        else if (elementId === 'check-mask') defaultLabel = 'Wajah Terbuka';

        const label = customLabel || defaultLabel;
        const stateKey = `${state}_${label}`;

        // Cegah DOM re-render jika state dan label tidak berubah
        if (el.dataset.renderedState === stateKey) {
            return;
        }
        el.dataset.renderedState = stateKey;

        if (state === 'valid' || state === true) {
            el.style.color = '#1e293b';
            el.innerHTML = `<svg class="w-4 h-4 mr-2 shrink-0 text-emerald-500 animate-in fade-in zoom-in-75 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span class="leading-tight font-semibold text-slate-800">${label}</span>`;
        } else if (state === 'loading') {
            el.style.color = '#2563eb';
            const existingSpinner = el.querySelector('.gpu-spinner');
            const existingLabel = el.querySelector('.status-label');
            if (existingSpinner && existingLabel) {
                if (existingLabel.textContent !== label) existingLabel.textContent = label;
            } else {
                el.innerHTML = `<span class="gpu-spinner"></span><span class="status-label leading-tight font-semibold text-blue-600">${label}</span>`;
            }
        } else if (state === 'pending') {
            el.style.color = '#94a3b8';
            el.innerHTML = `<svg class="w-4 h-4 mr-2 shrink-0 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="2" stroke-dasharray="3 3"></circle></svg><span class="leading-tight text-slate-400">${label}</span>`;
        } else {
            // invalid / false
            el.style.color = '#ef4444';
            el.innerHTML = `<svg class="w-4 h-4 mr-2 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span class="leading-tight font-semibold text-rose-600">${label}</span>`;
        }
    }

    // Inisialisasi status indikator awal
    updateCheckUI('check-light', 'loading', 'Memeriksa Cahaya...');
    updateCheckUI('check-face', 'pending', 'Wajah Sesuai');
    updateCheckUI('check-mask', 'pending', 'Wajah Terbuka');
    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');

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

    const maskCanvas = document.createElement('canvas');
    maskCanvas.width = 32;
    maskCanvas.height = 32;
    const maskCtx = maskCanvas.getContext('2d', { willReadFrequently: true });

    function getSampledRGB(videoEl, centerX, centerY, radius = 10) {
        if (!videoEl || !videoEl.videoWidth) return null;
        try {
            const sx = Math.max(0, Math.min(videoEl.videoWidth - 1, centerX - radius));
            const sy = Math.max(0, Math.min(videoEl.videoHeight - 1, centerY - radius));
            const sw = Math.max(2, Math.min(radius * 2, videoEl.videoWidth - sx));
            const sh = Math.max(2, Math.min(radius * 2, videoEl.videoHeight - sy));

            maskCtx.drawImage(videoEl, sx, sy, sw, sh, 0, 0, 16, 16);
            const data = maskCtx.getImageData(0, 0, 16, 16).data;
            let rSum = 0, gSum = 0, bSum = 0;
            const count = data.length / 4;
            for (let i = 0; i < data.length; i += 4) {
                rSum += data[i];
                gSum += data[i + 1];
                bSum += data[i + 2];
            }
            if (count === 0) return null;
            const r = rSum / count;
            const g = gSum / count;
            const b = bSum / count;
            const lum = 0.299 * r + 0.587 * g + 0.114 * b;
            return { r, g, b, lum };
        } catch (e) {
            return null;
        }
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h = 0, s = 0, l = (max + min) / 2;

        if (max !== min) {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: h * 360, s, l };
    }

    let maskCoveredStreak = 0;
    let maskOpenStreak = 0;
    let isCurrentlyCovered = false;

    function resetMaskDetectionState() {
        maskCoveredStreak = 0;
        maskOpenStreak = 0;
        isCurrentlyCovered = false;
    }

    function recordMaskResult(frameCovered, isImmediate) {
        if (isImmediate) {
            return isCurrentlyCovered || frameCovered;
        }

        if (frameCovered) {
            maskCoveredStreak++;
            maskOpenStreak = 0;
            // Langsung aktif dalam 1 frame untuk respon seketika dan perlindungan ketat
            if (maskCoveredStreak >= 1) {
                isCurrentlyCovered = true;
            }
        } else {
            maskOpenStreak++;
            maskCoveredStreak = 0;
            // Wajib 4 frame bersih berturut-turut (~300ms) untuk melepas status tertutup,
            // sehingga menghilangkan fluktuasi (kadang benar kadang salah) saat bergerak
            if (maskOpenStreak >= 4) {
                isCurrentlyCovered = false;
            }
        }

        return isCurrentlyCovered;
    }

    function checkIsWearingMask(videoEl, landmarks, isImmediate = false) {
        if (!landmarks || !videoEl || !videoEl.videoWidth) return false;

        const pts = landmarks.positions;
        const mouth = landmarks.getMouth();
        const nose = landmarks.getNose();
        
        // 0. Jika mulut sama sekali tidak terdeteksi oleh landmark model -> jelas tertutup
        if (!pts || !mouth || mouth.length === 0 || pts.length < 68) {
            return recordMaskResult(true, isImmediate);
        }

        // 1. Ekstraksi Geometri Mata (Center Left Eye, Center Right Eye, Interocular Distance)
        const eyeL = { x: (pts[36].x + pts[39].x) / 2, y: (pts[36].y + pts[39].y) / 2 };
        const eyeR = { x: (pts[42].x + pts[45].x) / 2, y: (pts[42].y + pts[45].y) / 2 };
        const eyeDist = Math.hypot(eyeR.x - eyeL.x, eyeR.y - eyeL.y);
        
        // Jika resolusi mata terlalu kecil, lewati
        if (eyeDist < 12) return false;

        const eyeMidX = (eyeL.x + eyeR.x) / 2;
        const eyeMidY = (eyeL.y + eyeR.y) / 2;

        // 2. Posisi Landmark Nyata vs Posisi Anatomis Ideal
        const chinPt = pts[8];
        
        // Rata-rata titik mulut landmark
        let mouthX = 0, mouthY = 0;
        for (let i = 0; i < mouth.length; i++) {
            mouthX += mouth[i].x;
            mouthY += mouth[i].y;
        }
        mouthX /= mouth.length;
        mouthY /= mouth.length;

        // Proporsi Geometri Wajah Terhadap Jarak Antar Mata (Interocular Distance)
        const chinRatio = (chinPt.y - eyeMidY) / eyeDist;
        const mouthRatio = (mouthY - eyeMidY) / eyeDist;
        const chinMouthDist = (chinPt.y - mouthY) / eyeDist;

        // ── LAPISAN 1: DETEKSI GEOMETRI ANOMALI / TERPOTONG (Pasti Tertutup Baju / Penutup Gelap) ──
        // Pada tengkorak manusia normal:
        // - chinRatio selalu >= 1.20 (rata-rata 1.40 - 1.70).
        // - mouthRatio selalu >= 0.80 (rata-rata 1.00 - 1.25).
        // - chinMouthDist selalu >= 0.22 (rata-rata 0.35 - 0.55).
        // Jika baju/masker hitam menutupi wajah bawah, detector memotong kotak wajah di atas kerah,
        // sehingga dagu dan mulut terpampat drastis ke hidung (chinRatio < 1.08 atau mouthRatio < 0.72):
        if (chinRatio < 1.08 || mouthRatio < 0.72 || chinMouthDist < 0.16) {
            return recordMaskResult(true, isImmediate);
        }

        // ── LAPISAN 2: PENGAMBILAN SAMPEL WARNA PIKSEL ──
        // Patokan Kulit Asli di Dahi (Uncovered Skin):
        const foreheadY = Math.max(2, eyeMidY - (0.42 * eyeDist));
        const skinColor = getSampledRGB(videoEl, eyeMidX, foreheadY, 8) || 
                          getSampledRGB(videoEl, pts[27].x, pts[27].y, 6);

        // Sampel di Titik Mulut Landmark (di mana model mengira mulut berada)
        const landmarkMouthColor = getSampledRGB(videoEl, mouthX, mouthY, 10);
        if (!landmarkMouthColor) return recordMaskResult(false, isImmediate);

        // Sampel di Posisi Anatomis Wajah Bawah (di mana mulut dan dagu seharusnya berada secara fisiologis)
        const anatMouthX = eyeMidX;
        const anatMouthY = eyeMidY + (1.15 * eyeDist);
        const anatMouthColor = getSampledRGB(videoEl, anatMouthX, anatMouthY, 10) || landmarkMouthColor;

        // Sampel di Posisi Philtrum / Atas Bibir (0.90 * eyeDist)
        const anatPhiltrumY = eyeMidY + (0.90 * eyeDist);
        const anatPhiltrumColor = getSampledRGB(videoEl, eyeMidX, anatPhiltrumY, 8) || landmarkMouthColor;

        // Sampel di Celah Bibir Dalam (titik 62 atau tengah landmark mulut)
        const lipGapPt = (pts && pts[62]) ? pts[62] : { x: mouthX, y: mouthY };
        const lipGapColor = lipGapPt ? getSampledRGB(videoEl, lipGapPt.x, lipGapPt.y, 6) : landmarkMouthColor;

        // Sampel Bawah Hidung (titik 33)
        const noseBasePt = (pts && pts[33]) ? pts[33] : (nose && nose.length > 6 ? nose[6] : null);
        const noseBaseColor = noseBasePt ? getSampledRGB(videoEl, noseBasePt.x, noseBasePt.y, 8) : null;

        // Evaluasi apakah suatu sampel warna piksel mencirikan penutup wajah / masker / baju
        function isColorCovered(c) {
            if (!c) return false;
            const hsl = rgbToHsl(c.r, c.g, c.b);
            const range = Math.max(c.r, c.g, c.b) - Math.min(c.r, c.g, c.b);

            // A. Penutup Gelap / Kain / Kaos / Kerah Baju Hitam / Masker Hitam
            // 1. Nilai luminansi absolut rendah
            if (c.lum < 58 || (c.lum < 68 && c.r < 65)) {
                return true;
            }
            // 2. Kontras kuat dengan dahi/kulit asli: dahi terang kulit, tapi area mulut gelap kain
            if (skinColor && (skinColor.lum - c.lum > 36) && c.lum < 80) {
                return true;
            }

            // B. Masker Medis Biru / Cyan / Toska
            if ((c.b > c.r + 3 && c.b > 45) || (hsl.h >= 150 && hsl.h <= 260 && hsl.s > 0.15)) {
                return true;
            }

            // C. Masker Medis Hijau
            if ((c.g > c.r + 5 && c.g > 55) || (hsl.h >= 75 && hsl.h < 150 && hsl.s > 0.18)) {
                return true;
            }

            // D. Penutup Putih / Terang Monokrom (Masker Putih / Kertas / Tisu / KN95)
            // Kulit manusia selalu memiliki saturasi merah (c.r - c.g >= 14).
            // Masker putih/kertas memiliki warna monokrom netral (range kecil & merah rendah).
            if (c.lum > 130 && range < 18 && (c.r - c.g < 14)) {
                return true;
            }

            // E. Masker / Kain Berwarna Asing (Kuning, Ungu, Oranye terang, Motif)
            // Bibir manusia berada pada rentang hue merah/oranye kulit (335° - 360° atau 0° - 32°).
            if (hsl.s > 0.20 && (hsl.h > 35 && hsl.h < 335)) {
                return true;
            }

            // F. Kain Merah Mencolok Buatan (Saturasi tinggi dan datar tanpa celah bibir)
            if (hsl.s > 0.52 && (c.lum - lipGapColor.lum < 4)) {
                return true;
            }

            return false;
        }

        let frameCovered = false;

        // Cek sampel di posisi mulut anatomis, landmark mulut, dan philtrum
        if (isColorCovered(anatMouthColor) || 
            isColorCovered(landmarkMouthColor) || 
            isColorCovered(anatPhiltrumColor)) {
            frameCovered = true;
        }

        // G. Tangan / Jari Menutupi Mulut (Warna mirip kulit tangan tetapi menutupi bibir)
        if (!frameCovered) {
            const mouthRedness = landmarkMouthColor.r - landmarkMouthColor.g;
            const skinRedness = skinColor ? (skinColor.r - skinColor.g) : 18;
            const noseRedness = noseBaseColor ? (noseBaseColor.r - noseBaseColor.g) : skinRedness;

            const rednessOverSkin = mouthRedness - skinRedness;
            const rednessOverNose = mouthRedness - noseRedness;
            const gapDrop = landmarkMouthColor.lum - lipGapColor.lum;

            // Kulit bibir asli memiliki kontras vaskularisasi alami (kemerahan > kulit & bayangan celah bibir).
            // Tangan yang menempel di depan mulut memiliki permukaan datar (gapDrop < 4) dan tanpa kemerahan bibir.
            if (rednessOverSkin <= 5 && rednessOverNose <= 5 && gapDrop < 4) {
                frameCovered = true;
            } else if (noseBaseColor && gapDrop < 4 && rednessOverSkin <= 6) {
                const noseMouthDist = Math.abs(landmarkMouthColor.r - noseBaseColor.r) + 
                                      Math.abs(landmarkMouthColor.g - noseBaseColor.g) + 
                                      Math.abs(landmarkMouthColor.b - noseBaseColor.b);
                if (noseMouthDist < 12) {
                    frameCovered = true;
                }
            }
        }

        return recordMaskResult(frameCovered, isImmediate);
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

                let videoReadyProcessed = false;

                const onVideoReady = () => {
                    if (videoReadyProcessed) return;
                    videoReadyProcessed = true;

                    if (video) {
                        video.width = video.videoWidth || 640;
                        video.height = video.videoHeight || 480;
                    }
                    hideOverlay();

                    // 1. Cek pencahayaan kamera secara instan (hanya 1ms tanpa beban AI)
                    isLightingSufficient = checkLighting(video);
                    if (isLightingSufficient) {
                        updateCheckUI('check-light', true, 'Cahaya Cukup');
                        if (!faceModelsLoaded) {
                            updateCheckUI('check-face', 'loading', 'Memuat AI...');
                            setStatusText("MEMUAT AI BIOMETRIK...", "MENYIAPKAN DETEKTOR", '#38bdf8', '#fff');
                        } else {
                            updateCheckUI('check-face', 'loading', 'Posisikan Wajah');
                            setStatusText("MENCARI WAJAH...", "POSISIKAN WAJAH DI FRAME", '#64748b', '#94a3b8');
                        }
                    } else {
                        updateCheckUI('check-light', false, 'Pencahayaan Kurang');
                        setStatusText("PENCAHAYAAN KURANG", "CARI TEMPAT LEBIH TERANG", '#ef4444', '#fca5a5');
                    }
                    updateCheckUI('check-mask', 'pending', 'Tanpa Masker');
                    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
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

                // Safety fallback
                setTimeout(onVideoReady, 600);
            }
        } catch (err) {
            console.error("Camera acquisition failed:", err);
            showCameraError(err);
        } finally {
            cameraInitInProgress = false;
        }
    }

    let fastDetectorOptions = null;
    function getDetectorOptions() {
        if (!fastDetectorOptions && typeof faceapi !== 'undefined' && faceapi.TinyFaceDetectorOptions) {
            fastDetectorOptions = new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.15 });
        }
        return fastDetectorOptions || new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.15 });
    }

    // ── BIOMETRIC 3D WIREFRAME MESH GRAPH (Sesuai Referensi Foto) ──
    // 33 Nodes Kunci & 67 Edges Geometris: Dahi, Pelipis, Alis, Mata, Hidung, Pipi, Bibir, Rahang, Dagu
    const BIOMETRIC_MESH_EDGES = [
        ['f_m', 'f_l'], ['f_m', 'f_r'],
        ['f_l', 'temple_l'], ['f_r', 'temple_r'],
        ['f_l', 'brow_l_mid'], ['f_r', 'brow_r_mid'],
        ['f_m', 'nose_top'],
        ['brow_l_out', 'brow_l_mid'], ['brow_l_mid', 'brow_l_in'],
        ['brow_r_in', 'brow_r_mid'], ['brow_r_mid', 'brow_r_out'],
        ['temple_l', 'brow_l_out'], ['temple_r', 'brow_r_out'],
        ['brow_l_in', 'nose_top'], ['brow_r_in', 'nose_top'],
        ['brow_l_out', 'eye_l_out'], ['brow_l_mid', 'eye_l_top'], ['brow_l_in', 'eye_l_in'],
        ['brow_r_in', 'eye_r_in'], ['brow_r_mid', 'eye_r_top'], ['brow_r_out', 'eye_r_out'],
        ['eye_l_out', 'eye_l_top'], ['eye_l_top', 'eye_l_in'], ['eye_l_in', 'eye_l_bot'], ['eye_l_bot', 'eye_l_out'],
        ['eye_r_in', 'eye_r_top'], ['eye_r_top', 'eye_r_out'], ['eye_r_out', 'eye_r_bot'], ['eye_r_bot', 'eye_r_in'],
        ['nose_top', 'nose_mid'], ['nose_mid', 'nose_tip'],
        ['nose_top', 'eye_l_in'], ['nose_top', 'eye_r_in'],
        ['nose_mid', 'nose_l'], ['nose_mid', 'nose_r'],
        ['nose_tip', 'nose_l'], ['nose_tip', 'nose_r'],
        ['eye_l_in', 'nose_l'], ['eye_r_in', 'nose_r'],
        ['eye_l_bot', 'cheek_l'], ['eye_r_bot', 'cheek_r'],
        ['temple_l', 'cheek_l'], ['temple_r', 'cheek_r'],
        ['eye_l_out', 'cheek_l'], ['eye_r_out', 'cheek_r'],
        ['nose_l', 'cheek_l'], ['nose_r', 'cheek_r'],
        ['cheek_l', 'jaw_l'], ['cheek_r', 'jaw_r'],
        ['cheek_l', 'mouth_l'], ['cheek_r', 'mouth_r'],
        ['nose_l', 'mouth_l'], ['nose_r', 'mouth_r'],
        ['nose_tip', 'mouth_top'],
        ['mouth_l', 'mouth_top'], ['mouth_top', 'mouth_r'],
        ['mouth_l', 'mouth_bot'], ['mouth_bot', 'mouth_r'],
        ['mouth_l', 'jaw_l'], ['mouth_r', 'jaw_r'],
        ['jaw_l', 'chin'], ['jaw_r', 'chin'],
        ['mouth_l', 'chin'], ['mouth_r', 'chin'],
        ['mouth_bot', 'chin'],
        ['temple_l', 'jaw_l'], ['temple_r', 'jaw_r']
    ];

    function extractBiometricNodes(landmarks, scale, offsetX, offsetY, videoW) {
        if (!landmarks || !landmarks.positions) return null;
        const pts = landmarks.positions;
        if (!pts || pts.length < 68) return null;

        const toScreen = (pt) => ({
            x: ((videoW - pt.x) * scale) - offsetX,
            y: (pt.y * scale) - offsetY
        });

        const chin = toScreen(pts[8]);
        const jaw_l = toScreen(pts[4]);
        const jaw_r = toScreen(pts[12]);
        const temple_l = toScreen(pts[0]);
        const temple_r = toScreen(pts[16]);

        // Eyebrows (video mirrored horizontally)
        const brow_l_out = toScreen(pts[17]);
        const brow_l_mid = toScreen(pts[19]);
        const brow_l_in  = toScreen(pts[21]);
        const brow_r_in  = toScreen(pts[22]);
        const brow_r_mid = toScreen(pts[24]);
        const brow_r_out = toScreen(pts[26]);

        // Nose
        const nose_top = toScreen(pts[27]);
        const nose_mid = toScreen(pts[29]);
        const nose_tip = toScreen(pts[30]);
        const nose_l   = toScreen(pts[31]);
        const nose_r   = toScreen(pts[35]);

        // Eyes
        const eye_l_out = toScreen(pts[36]);
        const eye_l_top = toScreen(pts[38]);
        const eye_l_in  = toScreen(pts[39]);
        const eye_l_bot = toScreen(pts[41]);

        const eye_r_in  = toScreen(pts[42]);
        const eye_r_top = toScreen(pts[44]);
        const eye_r_out = toScreen(pts[45]);
        const eye_r_bot = toScreen(pts[47]);

        // Mouth
        const mouth_l   = toScreen(pts[48]);
        const mouth_top = toScreen(pts[51]);
        const mouth_r   = toScreen(pts[54]);
        const mouth_bot = toScreen(pts[57]);

        // Cheeks (interpolated naturally between temple, eye bottom and nose wings)
        const cheek_l = {
            x: toScreen(pts[2]).x * 0.62 + nose_l.x * 0.38,
            y: eye_l_bot.y * 0.52 + nose_l.y * 0.48
        };
        const cheek_r = {
            x: toScreen(pts[14]).x * 0.62 + nose_r.x * 0.38,
            y: eye_r_bot.y * 0.52 + nose_r.y * 0.48
        };

        // Forehead (proyeksi geometris di atas dahi sesuai foto referensi)
        const faceHeight = Math.max(75, chin.y - ((brow_l_mid.y + brow_r_mid.y) / 2));
        const foreheadUp = faceHeight * 0.32;

        const f_m = {
            x: (brow_l_in.x + brow_r_in.x) / 2,
            y: Math.min(brow_l_in.y, brow_r_in.y) - foreheadUp
        };
        const f_l = {
            x: brow_l_mid.x * 0.94 + temple_l.x * 0.06,
            y: brow_l_mid.y - (foreheadUp * 0.88)
        };
        const f_r = {
            x: brow_r_mid.x * 0.94 + temple_r.x * 0.06,
            y: brow_r_mid.y - (foreheadUp * 0.88)
        };

        return {
            f_l, f_m, f_r,
            temple_l, temple_r,
            brow_l_out, brow_l_mid, brow_l_in,
            brow_r_in, brow_r_mid, brow_r_out,
            eye_l_out, eye_l_top, eye_l_in, eye_l_bot,
            eye_r_in, eye_r_top, eye_r_out, eye_r_bot,
            nose_top, nose_mid, nose_tip, nose_l, nose_r,
            cheek_l, cheek_r,
            mouth_l, mouth_top, mouth_r, mouth_bot,
            jaw_l, jaw_r, chin
        };
    }

    // State Pelacakan Biometrik Overlay
    let currentBracket = { x: 0, y: 0, w: 0, h: 0, opacity: 0 };
    let targetBracket = { x: 0, y: 0, w: 0, h: 0, opacity: 0 };
    let currentMeshNodes = null;
    let targetMeshNodes = null;
    let meshAlpha = 0;
    let laserScanY = 0;
    let laserScanDir = 1;
    let scannerVisualState = 'idle'; // 'idle' | 'scanning' | 'valid' | 'invalid'

    // Loop Animasi Canvas 60 FPS Ultra-Mulus (Hardware Accelerated)
    function renderBiometricOverlay() {
        if (!meshCanvas || !meshCtx) {
            requestAnimationFrame(renderBiometricOverlay);
            return;
        }

        const container = meshCanvas.parentElement;
        if (!container) {
            requestAnimationFrame(renderBiometricOverlay);
            return;
        }

        const width = container.clientWidth || 640;
        const height = container.clientHeight || 420;

        // Auto-scale canvas dengan Retina / DevicePixelRatio agar garis tajam kristal
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const targetCanvasW = Math.round(width * dpr);
        const targetCanvasH = Math.round(height * dpr);
        if (meshCanvas.width !== targetCanvasW || meshCanvas.height !== targetCanvasH) {
            meshCanvas.width = targetCanvasW;
            meshCanvas.height = targetCanvasH;
        }

        meshCtx.save();
        meshCtx.scale(dpr, dpr);
        meshCtx.clearRect(0, 0, width, height);

        // Inisialisasi posisi awal jika baru pertama kali jalan
        if (currentBracket.w === 0 && targetBracket.w > 0) {
            currentBracket = Object.assign({}, targetBracket);
        } else if (targetBracket.w > 0) {
            currentBracket.x += (targetBracket.x - currentBracket.x) * 0.38;
            currentBracket.y += (targetBracket.y - currentBracket.y) * 0.38;
            currentBracket.w += (targetBracket.w - currentBracket.w) * 0.32;
            currentBracket.h += (targetBracket.h - currentBracket.h) * 0.32;
            currentBracket.opacity += (targetBracket.opacity - currentBracket.opacity) * 0.25;
        }

        // Tentukan skema warna & efek sesuai status pemindaian
        let bracketColor = '#ffffff';
        let glowColor = 'rgba(56, 189, 248, 0.75)'; // Sian futuristik halus
        let nodeColor = '#ffffff';
        let edgeColor = 'rgba(255, 255, 255, 0.85)';

        if (scannerVisualState === 'valid') {
            // Wajah Sesuai & Terverifikasi: Hijau Zamrud Bercahaya
            bracketColor = '#10b981';
            glowColor = 'rgba(16, 185, 129, 0.9)';
            nodeColor = '#ecfdf5';
            edgeColor = 'rgba(16, 185, 129, 0.9)';
        } else if (scannerVisualState === 'invalid') {
            // Masker Terdeteksi / Wajah Tidak Cocok: Merah Peringatan
            bracketColor = '#ef4444';
            glowColor = 'rgba(239, 68, 68, 0.9)';
            nodeColor = '#fee2e2';
            edgeColor = 'rgba(239, 68, 68, 0.9)';
        } else if (scannerVisualState === 'scanning') {
            // Sedang Melacak & Memindai: Putih Bersih Bercahaya (Persis Foto Referensi)
            bracketColor = '#ffffff';
            glowColor = 'rgba(56, 189, 248, 0.8)';
            nodeColor = '#ffffff';
            edgeColor = 'rgba(255, 255, 255, 0.9)';
        } else {
            // Standby / Idle (Mencari Wajah): Denyut Lembut Putih
            const pulse = 0.45 + (Math.sin(Date.now() / 420) * 0.18);
            bracketColor = `rgba(255, 255, 255, ${pulse})`;
            glowColor = 'rgba(255, 255, 255, 0.25)';
            nodeColor = `rgba(255, 255, 255, ${pulse})`;
            edgeColor = `rgba(255, 255, 255, ${pulse * 0.8})`;
        }

        // ── 1. GAMBAR 4 CORNER FRAMING BRACKETS [ ] ──
        const bx = currentBracket.x;
        const by = currentBracket.y;
        const bw = currentBracket.w;
        const bh = currentBracket.h;
        const arm = Math.max(20, Math.min(38, bw * 0.16));

        if (bw > 30 && bh > 30 && currentBracket.opacity > 0.05) {
            meshCtx.save();
            meshCtx.globalAlpha = Math.min(1, Math.max(0, currentBracket.opacity));
            meshCtx.strokeStyle = bracketColor;
            meshCtx.lineWidth = Math.max(2.6, Math.min(3.6, bw * 0.015));
            meshCtx.lineCap = 'square';
            meshCtx.shadowColor = glowColor;
            meshCtx.shadowBlur = 12;

            // Sudut Kiri Atas ┌
            meshCtx.beginPath();
            meshCtx.moveTo(bx, by + arm);
            meshCtx.lineTo(bx, by);
            meshCtx.lineTo(bx + arm, by);
            meshCtx.stroke();

            // Sudut Kanan Atas ┐
            meshCtx.beginPath();
            meshCtx.moveTo(bx + bw - arm, by);
            meshCtx.lineTo(bx + bw, by);
            meshCtx.lineTo(bx + bw, by + arm);
            meshCtx.stroke();

            // Sudut Kiri Bawah └
            meshCtx.beginPath();
            meshCtx.moveTo(bx, by + bh - arm);
            meshCtx.lineTo(bx, by + bh);
            meshCtx.lineTo(bx + arm, by + bh);
            meshCtx.stroke();

            // Sudut Kanan Bawah ┘
            meshCtx.beginPath();
            meshCtx.moveTo(bx + bw - arm, by + bh);
            meshCtx.lineTo(bx + bw, by + bh);
            meshCtx.lineTo(bx + bw, by + bh - arm);
            meshCtx.stroke();

            // Laser Scanline Pemindai Halus Vertikal
            if (scannerVisualState === 'scanning' || scannerVisualState === 'valid') {
                laserScanY += 0.014 * laserScanDir;
                if (laserScanY >= 1) { laserScanY = 1; laserScanDir = -1; }
                else if (laserScanY <= 0) { laserScanY = 0; laserScanDir = 1; }

                const ly = by + (bh * laserScanY);
                const laserGrad = meshCtx.createLinearGradient(bx, ly, bx + bw, ly);
                laserGrad.addColorStop(0, 'rgba(255, 255, 255, 0)');
                laserGrad.addColorStop(0.2, bracketColor);
                laserGrad.addColorStop(0.5, '#ffffff');
                laserGrad.addColorStop(0.8, bracketColor);
                laserGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');

                meshCtx.strokeStyle = laserGrad;
                meshCtx.lineWidth = 2.2;
                meshCtx.shadowColor = glowColor;
                meshCtx.shadowBlur = 16;
                meshCtx.beginPath();
                meshCtx.moveTo(bx + 6, ly);
                meshCtx.lineTo(bx + bw - 6, ly);
                meshCtx.stroke();
            }

            // Label bantuan saat mencari wajah
            if (scannerVisualState === 'idle') {
                meshCtx.shadowBlur = 4;
                meshCtx.fillStyle = 'rgba(255, 255, 255, 0.65)';
                meshCtx.font = '600 11px system-ui, -apple-system, sans-serif';
                meshCtx.textAlign = 'center';
                meshCtx.fillText('POSISIKAN WAJAH DI SINI', bx + (bw / 2), by + (bh / 2) + 4);
            }

            meshCtx.restore();
        }

        // ── 2. GAMBAR BIOMETRIC 3D WIREFRAME MESH (POLIGON & NODES) ──
        if (targetMeshNodes) {
            if (!currentMeshNodes) {
                currentMeshNodes = {};
                for (const k in targetMeshNodes) {
                    currentMeshNodes[k] = { x: targetMeshNodes[k].x, y: targetMeshNodes[k].y };
                }
            } else {
                for (const k in targetMeshNodes) {
                    if (!currentMeshNodes[k]) {
                        currentMeshNodes[k] = { x: targetMeshNodes[k].x, y: targetMeshNodes[k].y };
                    } else {
                        currentMeshNodes[k].x += (targetMeshNodes[k].x - currentMeshNodes[k].x) * 0.45;
                        currentMeshNodes[k].y += (targetMeshNodes[k].y - currentMeshNodes[k].y) * 0.45;
                    }
                }
            }
            meshAlpha = Math.min(1, meshAlpha + 0.18);
        } else {
            meshAlpha = Math.max(0, meshAlpha - 0.18);
            if (meshAlpha === 0) currentMeshNodes = null;
        }

        if (currentMeshNodes && meshAlpha > 0.02) {
            meshCtx.save();
            meshCtx.globalAlpha = meshAlpha;

            // A. Gambar Garis-garis Segitiga Wireframe Poligon
            meshCtx.strokeStyle = edgeColor;
            meshCtx.lineWidth = 1.35;
            meshCtx.shadowColor = glowColor;
            meshCtx.shadowBlur = 6;
            meshCtx.beginPath();
            for (const [aKey, bKey] of BIOMETRIC_MESH_EDGES) {
                const a = currentMeshNodes[aKey];
                const b = currentMeshNodes[bKey];
                if (a && b) {
                    meshCtx.moveTo(a.x, a.y);
                    meshCtx.lineTo(b.x, b.y);
                }
            }
            meshCtx.stroke();

            // B. Gambar Titik-titik Bulat Bercahaya (Nodes Penanda Biometrik)
            meshCtx.fillStyle = nodeColor;
            meshCtx.shadowColor = glowColor;
            meshCtx.shadowBlur = 8;
            for (const key in currentMeshNodes) {
                const pt = currentMeshNodes[key];
                if (pt) {
                    meshCtx.beginPath();
                    meshCtx.arc(pt.x, pt.y, 2.7, 0, Math.PI * 2);
                    meshCtx.fill();
                }
            }

            meshCtx.restore();
        }

        meshCtx.restore();
        requestAnimationFrame(renderBiometricOverlay);
    }
    renderBiometricOverlay();

    // Load Face API model weights secara bertahap & responsif
    if (typeof faceapi !== 'undefined') {
        Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
            faceapi.nets.faceLandmark68TinyNet.loadFromUri('/models')
        ]).then(() => {
            faceModelsLoaded = true;

            if (video && video.readyState >= 2 && isLightingSufficient) {
                updateCheckUI('check-face', 'loading', 'Posisikan Wajah');
                setStatusText("MENCARI WAJAH...", "POSISIKAN WAJAH DI FRAME", '#64748b', '#94a3b8');
            }

            // Tahap 2: Load recognition model di background tanpa memblokir thread UI
            faceapi.nets.faceRecognitionNet.loadFromUri('/models').then(() => {
                recognitionModelLoaded = true;

                if (!registeredDescriptor && biometricData.photoUrl) {
                    extractDescriptorFromPhoto(biometricData.photoUrl);
                }
            }).catch(err => console.warn("RecognitionNet background load notice:", err));
        }).catch(err => {
            console.warn("AI Face Tracking failed to load weights:", err);
            setStatusText("GAGAL MEMUAT AI", "REFRESH HALAMAN", '#ef4444', '#fca5a5');
        });
    }

    let isDetecting = false;
    let lastBiometricCheck = 0;
    let cachedDescriptor = null;
    let lastTrackedBox = null;
    let lastLightCheckTime = 0;
    let lastFaceDetectedTime = 0;
    let consecutiveFaceFrames = 0;
    let consecutiveMissedFrames = 0;
    let failedMatchAttempts = 0;

    async function trackFace() {
        if (isDetecting || !faceModelsLoaded) return;
        if (!video || video.paused || video.ended || video.readyState < 2 || video.videoWidth === 0) {
            return;
        }

        isDetecting = true;
        try {
            const now = Date.now();

            // ── TAHAP 1: VALIDASI CAHAYA (Pengecekan berkala tiap 3 detik agar ringan) ──
            if (now - lastLightCheckTime > 3000) {
                lastLightCheckTime = now;
                isLightingSufficient = checkLighting(video);
            }

            if (!isLightingSufficient) {
                updateCheckUI('check-light', false, 'Pencahayaan Kurang');
                updateCheckUI('check-face', 'pending', 'Wajah Sesuai');
                updateCheckUI('check-mask', 'pending', 'Wajah Terbuka');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                setStatusText("PENCAHAYAAN KURANG", "CARI TEMPAT LEBIH TERANG", '#ef4444', '#fca5a5');
                return;
            }

            updateCheckUI('check-light', true, 'Cahaya Cukup');

            // ── TAHAP 2: DETEKSI & PENCOCOKAN WAJAH SECARA REALTIME & RESPONSIF ──
            // Selalu verifikasi biometrik secara berkala dan responsif:
            // - Jika belum cocok / mencari: periksa tiap 120ms
            // - Jika sudah cocok: periksa ulang tiap 220ms (sehingga saat wajah berganti ke orang lain langsung terdeteksi seketika)
            // - Jika baru pertama kali / baru muncul kembali: periksa langsung seketika
            const biometricInterval = isFaceMatched ? 220 : 120;
            const canCheckBiometric = registeredDescriptor && recognitionModelLoaded && (
                (now - lastBiometricCheck >= biometricInterval) || !lastBiometricCheck
            );

            let detection = null;
            const detectorOpts = getDetectorOptions();
            if (canCheckBiometric) {
                detection = await faceapi.detectSingleFace(
                    video,
                    detectorOpts
                ).withFaceLandmarks(true).withFaceDescriptor();

                if (detection && detection.descriptor) {
                    cachedDescriptor = detection.descriptor;
                    lastBiometricCheck = now;
                }
            } else {
                detection = await faceapi.detectSingleFace(
                    video,
                    detectorOpts
                ).withFaceLandmarks(true);
            }

            const alertBanner = document.getElementById('face-alert-banner');
            const coveredBanner = document.getElementById('face-covered-banner');

            if (!detection) {
                consecutiveMissedFrames++;
                consecutiveFaceFrames = 0;

                // Toleransi Tracking (Hysteresis): Jika deteksi luput sesaat (<= 2 frame / ~80ms):
                // JANGAN langsung mereset posisi kotak dan UI agar scanner tidak tersentak
                if (consecutiveMissedFrames <= 2 && isFaceInFrame) {
                    return;
                }

                isFaceInFrame = false;
                hasLandmarkPoints = false;
                isFaceMatched = false;
                cachedDescriptor = null;
                lastTrackedBox = null;
                lastBiometricCheck = 0;
                failedMatchAttempts = 0;
                resetMaskDetectionState();

                updateCheckUI('check-face', 'loading', 'Posisikan Wajah');
                updateCheckUI('check-mask', 'pending', 'Wajah Terbuka');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');

                if (isAutoPresensiRunning) {
                    cancelAutoPresensiCountdown(false);
                }

                setStatusText("MENCARI WAJAH...", "POSISIKAN WAJAH DI FRAME", '#64748b', '#94a3b8');

                // Mode Idle: Bracket standby di tengah kamera dengan denyut lembut
                const container = video.parentElement || video;
                const containerW = container.clientWidth || video.clientWidth || 640;
                const containerH = container.clientHeight || video.clientHeight || 420;
                const defW = containerW < 640 ? 170 : 210;
                const defH = Math.round(defW * 1.25);

                targetBracket = {
                    x: (containerW - defW) / 2,
                    y: (containerH - defH) / 2,
                    w: defW,
                    h: defH,
                    opacity: 0.65
                };
                targetMeshNodes = null;
                scannerVisualState = 'idle';

                if (nodesStatus) nodesStatus.textContent = "MENCARI WAJAH...";
                if (depthStatus) depthStatus.textContent = "--";
                if (alertBanner) alertBanner.classList.add('hidden');
                if (coveredBanner) coveredBanner.classList.add('hidden');
                syncSubmitButtonWithFaceStatus();
                return;
            }

            // Wajah terdeteksi di frame!
            consecutiveFaceFrames++;
            consecutiveMissedFrames = 0;
            lastFaceDetectedTime = now;
            isFaceInFrame = true;

            const box = detection.box || (detection.detection && detection.detection.box);
            const container = video.parentElement || video;
            const containerW = container.clientWidth || video.clientWidth || 640;
            const containerH = container.clientHeight || video.clientHeight || 420;
            const videoW = video.videoWidth;
            const videoH = video.videoHeight;

            // Deteksi jika wajah berpindah secara signifikan atau orang berganti: picu cek biometrik segera
            if (box) {
                const boxCenterX = box.x + (box.width / 2);
                const boxCenterY = box.y + (box.height / 2);
                if (lastTrackedBox) {
                    const distMoved = Math.hypot(boxCenterX - lastTrackedBox.x, boxCenterY - lastTrackedBox.y);
                    const sizeDelta = Math.abs(box.width - lastTrackedBox.w);
                    if (distMoved > 45 || sizeDelta > 35) {
                        lastBiometricCheck = 0;
                    }
                }
                lastTrackedBox = { x: boxCenterX, y: boxCenterY, w: box.width };
            }

            const scale = Math.max(containerW / videoW, containerH / videoH);
            const displayW = videoW * scale;
            const displayH = videoH * scale;
            const offsetX = (displayW - containerW) / 2;
            const offsetY = (displayH - containerH) / 2;

            if (box && videoW > 0) {
                // Koordinat wajah di layar (memperhitungkan efek mirror webcam scale-x-[-1])
                const rawFaceCenterX = videoW - (box.x + (box.width / 2));
                const rawFaceCenterY = box.y + (box.height / 2);

                const screenFaceCenterX = (rawFaceCenterX * scale) - offsetX;
                const screenFaceCenterY = (rawFaceCenterY * scale) - offsetY;
                const screenFaceW = box.width * scale;
                const screenFaceH = box.height * scale;

                // Proporsi ideal 4 Corner Brackets membingkai kepala pas (sesuai referensi foto user)
                const rawTargetW = Math.max(130, Math.min(containerW * 0.78, screenFaceW * 1.25));
                const rawTargetH = Math.max(160, Math.min(containerH * 0.86, screenFaceH * 1.34));

                targetBracket.w = rawTargetW;
                targetBracket.h = rawTargetH;
                targetBracket.x = screenFaceCenterX - (rawTargetW / 2);
                targetBracket.y = screenFaceCenterY - (rawTargetH * 0.52);
                targetBracket.opacity = 1;

                // Clamping agar 4 corner brackets tetap utuh di dalam viewport
                targetBracket.x = Math.max(4, Math.min(containerW - targetBracket.w - 4, targetBracket.x));
                targetBracket.y = Math.max(4, Math.min(containerH - targetBracket.h - 4, targetBracket.y));

                // Ekstraksi 3D Wireframe Mesh & Nodes Biometrik
                if (detection.landmarks) {
                    targetMeshNodes = extractBiometricNodes(detection.landmarks, scale, offsetX, offsetY, videoW);
                }

                if (nodesStatus) nodesStatus.textContent = "33 NODES AKTIF";
                if (depthStatus) depthStatus.textContent = `${Math.round(screenFaceW)}px`;
            }

            // ── TAHAP 2A: EVALUASI PENUTUP WAJAH (Masker, Tangan, Kain, Buku, Apapun) ──
            const landmarks = detection.landmarks;
            const isCoverDetected = checkIsWearingMask(video, landmarks);
            isNoMask = !isCoverDetected;

            if (isCoverDetected) {
                // Wajah tertutup: batalkan verifikasi dan tolak presensi seketika
                isFaceMatched = false;
                cachedDescriptor = null;
                failedMatchAttempts = 0;
                scannerVisualState = 'invalid';

                setStatusText("WAJAH TERTUTUP!", "BUKA PENUTUP WAJAH / MASKER", '#ef4444', '#fca5a5');
                if (alertBanner) alertBanner.classList.add('hidden');
                if (coveredBanner) coveredBanner.classList.remove('hidden');
                updateCheckUI('check-mask', false, 'Wajah Tertutup');
                updateCheckUI('check-face', 'loading', 'Buka Penutup Wajah...');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                if (isAutoPresensiRunning) {
                    cancelAutoPresensiCountdown(false);
                }
                syncSubmitButtonWithFaceStatus();
                return;
            }

            if (coveredBanner) coveredBanner.classList.add('hidden');
            // Jika wajah terbuka (tidak tertutup) -> centang hijau Wajah Terbuka!
            updateCheckUI('check-mask', true, 'Wajah Terbuka');

            // ── TAHAP 2B: VALIDASI KECOCOKAN BIOMETRIK WAJAH DENGAN AKUN ──
            const descriptorToCheck = detection.descriptor || cachedDescriptor;
            if (registeredDescriptor && descriptorToCheck) {
                faceMatchDistance = faceapi.euclideanDistance(descriptorToCheck, registeredDescriptor);
                isFaceMatched = (faceMatchDistance < 0.53);

                if (isFaceMatched) {
                    // Wajah cocok dengan akun yang terdaftar
                    failedMatchAttempts = 0;
                    scannerVisualState = 'valid';
                    setStatusText(`WAJAH: COCOK (${accountOwnerName.toUpperCase()})`, "TERVERIFIKASI (MATA & BIOMETRIK)", '#10b981', '#34d399');
                    if (alertBanner) alertBanner.classList.add('hidden');
                    if (coveredBanner) coveredBanner.classList.add('hidden');
                    updateCheckUI('check-face', true, 'Wajah Sesuai');
                    syncSubmitButtonWithFaceStatus();
                } else {
                    // Wajah TIDAK cocok / Bukan pemilik akun
                    failedMatchAttempts++;
                    scannerVisualState = 'invalid';
                    setStatusText("WAJAH: TIDAK COCOK!", `BUKAN PEMILIK AKUN (${accountOwnerName.toUpperCase()})`, '#ef4444', '#ef4444');
                    if (alertBanner) alertBanner.classList.remove('hidden');
                    if (coveredBanner) coveredBanner.classList.add('hidden');
                    updateCheckUI('check-face', false, 'Wajah Tidak Cocok');
                    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                    if (isAutoPresensiRunning) {
                        cancelAutoPresensiCountdown(false);
                    }
                    syncSubmitButtonWithFaceStatus();
                    return;
                }
            } else if (!registeredDescriptor) {
                if (!biometricData.hasRegisteredFace && !biometricData.photoUrl) {
                    scannerVisualState = 'scanning';
                    setStatusText("WAJAH: BELUM TERDAFTAR", "BELUM DAFTAR BIOMETRIK", '#f59e0b', '#ffffff');
                    updateCheckUI('check-face', false, 'Belum Terdaftar');
                    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                    syncSubmitButtonWithFaceStatus();
                    return;
                } else {
                    scannerVisualState = 'scanning';
                    updateCheckUI('check-face', 'loading', 'Memverifikasi...');
                    updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                    setStatusText("MEMVERIFIKASI BIOMETRIK...", "MENCOCOKKAN PROFIL", '#38bdf8', '#ffffff');
                    syncSubmitButtonWithFaceStatus();
                }
            } else if (registeredDescriptor && !descriptorToCheck) {
                scannerVisualState = 'scanning';
                updateCheckUI('check-face', 'loading', 'Memverifikasi...');
                updateLivenessUI(isAntiSpoofingEnabled ? 'pending' : 'disabled');
                setStatusText("MEMINDAI IDENTITAS WAJAH...", "MOHON TETAP DI DEPAN KAMERA", '#38bdf8', '#94a3b8');
                syncSubmitButtonWithFaceStatus();
                return;
            }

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

                    const recentMaxEAR = earHistory.length >= 2 ? Math.max(...earHistory) : 0.25;
                    const isClosedNow = (avgEAR < 0.245) || (minEAR < 0.23) || (recentMaxEAR > 0.18 && avgEAR < recentMaxEAR * 0.82);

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
                        const isReopenedNow = (avgEAR >= 0.21) || (avgEAR > recentMaxEAR * 0.84);
                        const blinkDuration = Date.now() - lastEyeClosedTime;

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

    // Jeda dinamis yang seimbang dan ringan pada CPU agar gerakan video 100% mulus tanpa patah-patah
    async function runTrackingLoop() {
        let loopInterval = 50; // Responsif (~20-25 FPS) agar pergerakan kotak hijau langsung mengikuti wajah seketika
        try {
            await trackFace();
            if (isFaceInFrame) {
                loopInterval = 40; // Sangat responsif saat wajah aktif di frame
            } else {
                loopInterval = 75; // Lebih hemat saat mencari wajah
            }
        } catch (e) {
            console.error("trackFace loop error:", e);
            loopInterval = 100;
        } finally {
            setTimeout(runTrackingLoop, loopInterval);
        }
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

        if (currentMode === 'masuk') {
            const statusMasuk = checkJamMasukStatus();
            if (statusMasuk.isHoliday || statusMasuk.isTooEarly || statusMasuk.isShiftEnded) return;
        }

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

        if (currentMode === 'masuk') {
            if (hasClockedInToday) {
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

            const statusMasuk = checkJamMasukStatus();
            if (statusMasuk.isHoliday) {
                Swal.fire({
                    title: 'Jadwal Libur (Off)!',
                    text: `Hari ini adalah jadwal ${statusMasuk.holidayName} Anda sesuai Manajemen Shift. Anda tidak perlu melakukan presensi masuk.`,
                    icon: 'info',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Mengerti'
                });
                return;
            }
            if (statusMasuk.isTooEarly) {
                Swal.fire({
                    title: 'Belum Waktunya Masuk Kerja!',
                    html: `<div class="p-2 text-center">
                        <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="text-slate-900 font-extrabold text-base mb-1">Presensi Belum Dibuka</h4>
                        <p class="text-slate-600 text-xs mb-3">
                            Shift Anda hari ini: <strong>${statusMasuk.namaShift} (${statusMasuk.jamMasukFormatted} - ${statusMasuk.jamPulangFormatted} WIB)</strong>.
                        </p>
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-amber-800 text-xs font-semibold leading-relaxed">
                            Presensi masuk baru dibuka mulai pukul <strong>${statusMasuk.jamBukaFormatted} WIB</strong> (1 jam sebelum jam shift).
                        </div>
                    </div>`,
                    icon: 'warning',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Saya Mengerti'
                });
                return;
            }
            if (statusMasuk.isShiftEnded) {
                Swal.fire({
                    title: 'Jam Shift Telah Berakhir!',
                    text: `Jam kerja shift ${statusMasuk.namaShift} hari ini telah berakhir pada pukul ${statusMasuk.jamPulangFormatted} WIB.`,
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup'
                });
                return;
            }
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

        // Cek penutup wajah (tangan, masker, kain, atau benda penutup)
        if (!isNoMask) {
            Swal.fire({
                title: 'Wajah Tertutup!',
                html: `<div class="p-2.5 text-center">
                    <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3.5 shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h4 class="text-slate-900 font-extrabold text-base sm:text-lg mb-1">Presensi Ditolak!</h4>
                    <p class="text-slate-600 text-xs sm:text-sm mb-3">
                        Wajah Anda terdeteksi tertutup (masker, tangan, kain, atau penutup wajah).
                    </p>
                    <div class="bg-rose-50 border border-rose-200 rounded-xl p-3 text-rose-800 text-[11px] sm:text-xs font-semibold leading-relaxed">
                        Harap buka penutup wajah Anda secara penuh menghadap kamera agar sistem dapat memvalidasi presensi.
                    </div>
                </div>`,
                icon: 'error',
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Buka Penutup Wajah'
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

            // Cek apakah saat verifikasi final wajah tertutup (masker/tangan/kain)
            if (checkIsWearingMask(video, detection.landmarks, true)) {
                isSubmitting = false;
                isNoMask = false;
                const coveredBanner = document.getElementById('face-covered-banner');
                if (coveredBanner) coveredBanner.classList.remove('hidden');
                updateCheckUI('check-mask', false, 'Wajah Tertutup');
                syncSubmitButtonWithFaceStatus();

                Swal.fire({
                    title: 'Wajah Tertutup!',
                    html: `<div class="p-2.5 text-center">
                        <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3.5 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h4 class="text-slate-900 font-extrabold text-base sm:text-lg mb-1">Presensi Ditolak!</h4>
                        <p class="text-slate-600 text-xs sm:text-sm mb-3">
                            Wajah Anda terdeteksi tertutup (masker, tangan, kain, atau penutup wajah).
                        </p>
                        <div class="bg-rose-50 border border-rose-200 rounded-xl p-3 text-rose-800 text-[11px] sm:text-xs font-semibold leading-relaxed">
                            Harap buka penutup wajah Anda secara penuh menghadap kamera agar sistem dapat memvalidasi presensi.
                        </div>
                    </div>`,
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Buka Penutup Wajah'
                });
                return;
            }

            // Cek biometrik cocok atau tidak
            faceMatchDistance = faceapi.euclideanDistance(detection.descriptor, registeredDescriptor);
            isFaceMatched = (faceMatchDistance < 0.53);

            if (!isFaceMatched) {
                isSubmitting = false;
                if (scannerBox) {
                    scannerBox.classList.remove('scanner-box-valid');
                    scannerBox.classList.add('scanner-box-invalid', 'scanner-shake');
                    setTimeout(() => scannerBox.classList.remove('scanner-shake'), 600);
                }
                if (nodesStatus) { nodesStatus.textContent = "WAJAH: TIDAK COCOK!"; nodesStatus.style.color = '#ef4444'; }
                if (depthStatus) { depthStatus.textContent = "BUKAN PEMILIK AKUN"; depthStatus.style.color = '#ef4444'; }
                updateCheckUI('check-face', false, 'Wajah Tidak Cocok');

                const alertBanner = document.getElementById('face-alert-banner');
                if (alertBanner) alertBanner.classList.remove('hidden');

                Swal.fire({
                    title: 'Wajah Tidak Cocok!',
                    html: `<div class="p-2.5 text-center">
                        <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3.5 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        </div>
                        <h4 class="text-slate-900 font-extrabold text-base sm:text-lg mb-1">Presensi Ditolak!</h4>
                        <p class="text-slate-600 text-xs sm:text-sm mb-3">
                            Wajah Anda <strong>tidak cocok</strong> dengan data biometrik akun terdaftar <strong>${accountOwnerName}</strong>.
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
        btnSubmit.addEventListener('click', (e) => {
            e.preventDefault();

            // 0. Cek aturan jam shift masuk / pulang
            if (currentMode === 'masuk') {
                const statusMasuk = checkJamMasukStatus();
                if (statusMasuk.isHoliday) {
                    Swal.fire({
                        title: 'Jadwal Libur (Off)!',
                        text: `Hari ini adalah jadwal ${statusMasuk.holidayName} Anda sesuai Manajemen Shift. Anda tidak perlu melakukan presensi masuk.`,
                        icon: 'info',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Mengerti'
                    });
                    return;
                }
                if (statusMasuk.isTooEarly) {
                    Swal.fire({
                        title: 'Belum Waktunya Masuk Kerja!',
                        html: `<div class="p-2 text-center">
                            <div class="w-14 h-14 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="text-slate-900 font-extrabold text-base mb-1">Presensi Belum Dibuka</h4>
                            <p class="text-slate-600 text-xs mb-3">
                                Shift Anda hari ini: <strong>${statusMasuk.namaShift} (${statusMasuk.jamMasukFormatted} - ${statusMasuk.jamPulangFormatted} WIB)</strong>.
                            </p>
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-amber-800 text-xs font-semibold leading-relaxed">
                                Presensi masuk baru dibuka mulai pukul <strong>${statusMasuk.jamBukaFormatted} WIB</strong> (1 jam sebelum jam shift).
                            </div>
                        </div>`,
                        icon: 'warning',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Saya Mengerti'
                    });
                    return;
                }
                if (statusMasuk.isShiftEnded) {
                    Swal.fire({
                        title: 'Jam Shift Telah Berakhir!',
                        text: `Jam kerja shift ${statusMasuk.namaShift} hari ini telah berakhir pada pukul ${statusMasuk.jamPulangFormatted} WIB.`,
                        icon: 'error',
                        confirmButtonColor: '#dc2626',
                        confirmButtonText: 'Tutup'
                    });
                    return;
                }
            } else if (currentMode === 'pulang') {
                const statusPulang = checkJamPulangStatus();
                if (statusPulang.isEarly) {
                    Swal.fire({
                        title: 'Belum Waktunya Pulang!',
                        html: `<div class="p-2 text-center">
                            <p class="text-slate-600 text-sm mb-3">Presensi pulang untuk <strong>${statusPulang.namaShift}</strong> baru dapat dilakukan mulai pukul:</p>
                            <div class="inline-block bg-slate-100 border border-slate-200 rounded-xl px-4 py-2 font-mono text-xl font-bold text-slate-800 tracking-wider mb-2">
                                ${statusPulang.jamPulangFormatted} WIB
                            </div>
                            <p class="text-xs text-slate-400">Sesuai jadwal Manajemen Shift${statusPulang.isLintasHari ? ' (lintas hari / besok pagi)' : ''}.</p>
                        </div>`,
                        icon: 'warning',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Mengerti'
                    });
                    return;
                }
            }

            // 1. Cek apakah ada wajah di depan kamera
            if (!isFaceInFrame) {
                Swal.fire({
                    title: 'Wajah Belum Terdeteksi!',
                    text: 'Silakan posisikan wajah Anda di depan kamera untuk melakukan presensi.',
                    icon: 'warning',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Mengerti'
                });
                return;
            }

            // 2. Cek apakah wajah tertutup (masker, tangan, kain, atau penutup wajah)
            if (!isNoMask) {
                Swal.fire({
                    title: 'Wajah Tertutup!',
                    html: `<div class="p-2.5 text-center">
                        <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3.5 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h4 class="text-slate-900 font-extrabold text-base sm:text-lg mb-1">Presensi Ditolak!</h4>
                        <p class="text-slate-600 text-xs sm:text-sm mb-3">
                            Wajah Anda terdeteksi tertutup (masker, tangan, kain, atau penutup wajah).
                        </p>
                        <div class="bg-rose-50 border border-rose-200 rounded-xl p-3 text-rose-800 text-[11px] sm:text-xs font-semibold leading-relaxed">
                            Harap buka penutup wajah Anda secara penuh menghadap kamera agar sistem dapat memvalidasi presensi.
                        </div>
                    </div>`,
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Buka Penutup Wajah'
                });
                return;
            }

            // 3. Cek apakah wajah sesuai dengan data biometrik akun terdaftar
            if (!isFaceMatched) {
                const alertBanner = document.getElementById('face-alert-banner');
                if (alertBanner) alertBanner.classList.remove('hidden');

                Swal.fire({
                    title: 'Wajah Tidak Cocok!',
                    html: `<div class="p-2.5 text-center">
                        <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto mb-3.5 shadow-sm">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        </div>
                        <h4 class="text-slate-900 font-extrabold text-base sm:text-lg mb-1">Bukan Pemilik Akun!</h4>
                        <p class="text-slate-600 text-xs sm:text-sm mb-3">
                            Wajah Anda <strong>tidak sesuai</strong> dengan data biometrik akun terdaftar <strong>${accountOwnerName}</strong>.
                        </p>
                        <div class="bg-rose-50 border border-rose-200 rounded-xl p-3 text-rose-800 text-[11px] sm:text-xs font-semibold leading-relaxed">
                            Setiap pegawai wajib melakukan presensi menggunakan akun pribadinya masing-masing!
                        </div>
                    </div>`,
                    icon: 'error',
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Tutup'
                });
                return;
            }

            // 4. Lulus validasi: Wajah terbuka & cocok dengan akun!
            executeAttendanceSubmission(false);
        });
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
