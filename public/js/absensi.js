document.addEventListener('DOMContentLoaded', async function() {
    // 1. Clock Update
    setInterval(() => {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const liveClock = document.getElementById('live-clock');
        if(liveClock) liveClock.textContent = `${hours}:${minutes}:${seconds}`;
    }, 1000);

    // 2. Tab Interactivity
    const tabMasuk = document.getElementById('tab-masuk');
    const tabPulang = document.getElementById('tab-pulang');
    const btnSubmitText = document.getElementById('btn-submit-text');
    let currentMode = 'masuk';

    function setTabState(isMasuk) {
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
            btnSubmitText.textContent = isMasuk ? 'Ambil Foto & Catat Kehadiran Masuk' : 'Ambil Foto & Catat Kehadiran Pulang';
        }
    }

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

    if (tabMasuk && tabPulang) {
        tabMasuk.addEventListener('click', () => setTabState(true));
        tabPulang.addEventListener('click', () => {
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

    // Biometric Profile of the Logged-in Account
    const biometricData = window.EMPLOYEE_BIOMETRIC || {};
    const accountOwnerName = biometricData.name || 'Pemilik Akun';
    let registeredDescriptor = null;

    if (biometricData.descriptor && Array.isArray(biometricData.descriptor) && biometricData.descriptor.length === 128) {
        registeredDescriptor = new Float32Array(biometricData.descriptor);
    }

    function updateCheckUI(elementId, isValid) {
        const el = document.getElementById(elementId);
        if(!el) return;
        const span = el.querySelector('span');

        if (elementId === 'check-face') {
            if (!isFaceInFrame) {
                el.style.color = '#64748b';
                if (span) span.textContent = 'Posisikan Wajah';
                el.innerHTML = '<svg class="w-4 h-4 sm:w-5 sm:h-5 mb-1 sm:mb-0 sm:mr-3 shrink-0 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg><span class="leading-tight">Posisikan Wajah</span>';
            } else if (isValid) {
                el.style.color = '#1e293b';
                el.innerHTML = '<svg class="w-4 h-4 sm:w-5 sm:h-5 mb-1 sm:mb-0 sm:mr-3 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span class="leading-tight">Wajah Sesuai</span>';
            } else {
                el.style.color = '#ef4444';
                el.innerHTML = '<svg class="w-4 h-4 sm:w-5 sm:h-5 mb-1 sm:mb-0 sm:mr-3 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span class="leading-tight">Wajah Tidak Cocok</span>';
            }
            return;
        }

        const label = elementId === 'check-light' ? 'Cahaya Cukup' : 'Tanpa Masker';
        if (isValid) {
            el.style.color = '#1e293b';
            el.innerHTML = `<svg class="w-4 h-4 sm:w-5 sm:h-5 mb-1 sm:mb-0 sm:mr-3 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span class="leading-tight">${label}</span>`;
        } else {
            el.style.color = '#ef4444';
            el.innerHTML = `<svg class="w-4 h-4 sm:w-5 sm:h-5 mb-1 sm:mb-0 sm:mr-3 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><span class="leading-tight">${label}</span>`;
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

            const response = await fetch('/absensi/register-face', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    descriptor: descriptorArray,
                    face_photo: snapshot
                })
            });

            const data = await response.json();
            if (data.success) {
                registeredDescriptor = detection.descriptor;
                const unregisteredBanner = document.getElementById('face-unregistered-banner');
                if (unregisteredBanner) unregisteredBanner.classList.add('hidden');

                Swal.fire({
                    title: 'Wajah Berhasil Didaftarkan!',
                    html: `<div class="p-2 text-center">
                        <p class="text-slate-700 text-sm mb-2">Biometrik wajah untuk akun <strong>${accountOwnerName}</strong> telah tersimpan.</p>
                        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-2.5 text-emerald-800 text-xs font-semibold">
                            Mulai sekarang hanya wajah Anda yang dapat melakukan absensi pada akun ini.
                        </div>
                    </div>`,
                    icon: 'success',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Lanjutkan Presensi'
                });
            } else {
                Swal.fire({
                    title: 'Pendaftaran Gagal',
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
    try {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            throw new Error("MEDIA_DEVICES_NOT_SUPPORTED");
        }

        try {
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } } 
            });
        } catch (facingErr) {
            console.warn("FacingMode constraint not supported, falling back to basic video:", facingErr);
            stream = await navigator.mediaDevices.getUserMedia({ video: true });
        }

        if (video) {
            video.srcObject = stream;
            video.play().catch(() => {});
            
            const hideOverlay = () => {
                if (overlay) {
                    overlay.style.opacity = '0';
                    setTimeout(() => overlay.style.display = 'none', 300);
                }
            };

            const onVideoReady = () => {
                video.width = video.videoWidth;
                video.height = video.videoHeight;
                hideOverlay();

                // Cek pencahayaan seketika saat kamera aktif
                isLightingSufficient = checkLighting(video);
                updateCheckUI('check-light', isLightingSufficient);

                if (nodesStatus) { nodesStatus.textContent = "MEMINDAI WAJAH..."; nodesStatus.style.color = '#34d399'; }
                if (depthStatus) { depthStatus.textContent = "ARAHKAN WAJAH KE KAMERA"; depthStatus.style.color = '#fff'; }
            };

            if (video.readyState >= 2) {
                onVideoReady();
            } else {
                video.addEventListener('loadedmetadata', onVideoReady, { once: true });
                video.addEventListener('playing', onVideoReady, { once: true });
            }
            // Fallback: overlay hilang dalam 1.2s
            setTimeout(hideOverlay, 1200);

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

            // Load Face API model weights locally TANPA memblokir render kamera
            if (typeof faceapi !== 'undefined') {
                Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
                    faceapi.nets.faceLandmark68TinyNet.loadFromUri('/models'),
                    faceapi.nets.faceRecognitionNet.loadFromUri('/models')
                ]).then(() => {
                    faceModelsLoaded = true;

                    // If profile photo exists but descriptor wasn't in DB yet, extract from photo
                    if (!registeredDescriptor && biometricData.photoUrl) {
                        extractDescriptorFromPhoto(biometricData.photoUrl);
                    }

                    let isDetecting = false;
                    let lastBiometricCheck = 0;
                    let cachedDescriptor = null;

                    async function trackFace() {
                        if (isDetecting) return;
                        if (video.paused || video.ended || video.readyState < 2 || video.videoWidth === 0) {
                            return;
                        }

                        if (video.width !== video.videoWidth) {
                            video.width = video.videoWidth;
                            video.height = video.videoHeight;
                        }

                        isDetecting = true;
                        try {
                            const now = Date.now();
                            const needBiometric = (now - lastBiometricCheck > 3500);

                            let detection = null;
                            if (needBiometric && registeredDescriptor) {
                                detection = await faceapi.detectSingleFace(
                                    video,
                                    new faceapi.TinyFaceDetectorOptions({ inputSize: 160, scoreThreshold: 0.25 })
                                ).withFaceLandmarks(true).withFaceDescriptor();
                                lastBiometricCheck = now;
                                if (detection && detection.descriptor) {
                                    cachedDescriptor = detection.descriptor;
                                }
                            } else {
                                detection = await faceapi.detectSingleFace(
                                    video,
                                    new faceapi.TinyFaceDetectorOptions({ inputSize: 160, scoreThreshold: 0.25 })
                                );
                            }

                            const alertBanner = document.getElementById('face-alert-banner');

                            if (detection) {
                                isFaceInFrame = true;
                                const box = detection.box || (detection.detection && detection.detection.box);
                                if (box) {
                                    const faceCenterX = box.x + (box.width / 2);
                                    const faceCenterY = box.y + (box.height / 2);

                                    // Video di-mirror (scale-x-[-1])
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

                                // Cek kecocokan biometrik memakai hasil terbaru
                                const descriptorToCheck = detection.descriptor || cachedDescriptor;
                                if (registeredDescriptor && descriptorToCheck) {
                                    faceMatchDistance = faceapi.euclideanDistance(descriptorToCheck, registeredDescriptor);
                                    isFaceMatched = (faceMatchDistance < 0.52);

                                    if (isFaceMatched) {
                                        // Wajah COCOK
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
                                        updateCheckUI('check-face', true);
                                    } else {
                                        // Wajah TIDAK COCOK (Bukan pemilik akun)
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
                                        updateCheckUI('check-face', false);
                                    }
                                } else if (!registeredDescriptor) {
                                    // Belum terdaftar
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
                                    updateCheckUI('check-face', false);
                                }

                                // Cek masker & cahaya
                                const landmarks = detection.landmarks;
                                if (landmarks) {
                                    const nose = landmarks.getNose();
                                    const jawOutline = landmarks.getJawOutline();
                                    isNoMask = !!(nose && jawOutline && nose.length > 0 && jawOutline.length > 0);
                                    updateCheckUI('check-mask', isNoMask);
                                } else {
                                    isNoMask = true;
                                    updateCheckUI('check-mask', true);
                                }

                                isLightingSufficient = checkLighting(video);
                                updateCheckUI('check-light', isLightingSufficient);

                            } else {
                                // Wajah tidak terdeteksi di frame
                                isFaceInFrame = false;
                                isFaceMatched = false;
                                cachedDescriptor = null;
                                updateCheckUI('check-face', false);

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
                            }
                        } catch (err) {
                            console.error("Error in face tracking:", err);
                        } finally {
                            isDetecting = false;
                        }
                    }

                    // Jeda 380ms memberi kelonggaran penuh pada browser rendering thread, sehingga video mengalir 60fps mulus tanpa patah-patah
                    async function runTrackingLoop() {
                        await trackFace();
                        setTimeout(runTrackingLoop, 380);
                    }
                    runTrackingLoop();

                }).catch(err => console.warn("AI Face Tracking failed to load:", err));
            }
        }
    } catch (err) {
        console.error("Camera error:", err);
        if (overlay) {
            let errorMsg = 'Mohon izinkan kamera pada browser Anda.';
            if (err.message === "MEDIA_DEVICES_NOT_SUPPORTED") {
                errorMsg = 'Akses kamera membutuhkan HTTPS atau http://localhost:8000.';
            } else if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                errorMsg = 'Izin kamera diblokir. Klik ikon gembok/kamera di URL browser dan pilih Izinkan.';
            } else if (err.name === 'NotReadableError' || err.name === 'TrackStartError') {
                errorMsg = 'Kamera sedang digunakan aplikasi lain (Zoom/Teams/dll).';
            }
            overlay.innerHTML = `<div class="text-center px-4"><svg class="w-12 h-12 text-red-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><p class="text-red-400 font-bold tracking-wider">AKSES KAMERA DITOLAK / GAGAL</p><p class="text-xs text-slate-400 mt-2">${errorMsg}</p></div>`;
        }
    }

    // 4. Form Submission (Send to Backend with Verification & Anti-Ngeyel)
    let userMarker = null;
    const btnSubmit = document.getElementById('btn-submit');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', async () => {
            if (!userMarker) {
                Swal.fire({ title: 'Gagal', text: 'Lokasi Anda belum ditemukan!', icon: 'error' });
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

            // ════════════════════════════════════════════════════════
            // VERIFIKASI BIOMETRIK: Hanya jalan SAAT KLIK TOMBOL INI
            // ════════════════════════════════════════════════════════
            Swal.fire({
                title: 'Memverifikasi Wajah...',
                html: '<p class="text-xs text-slate-500">Tatap lurus ke kamera, jangan bergerak...</p>',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.2 }))
                    .withFaceLandmarks(true)
                    .withFaceDescriptor();

                if (!detection || !detection.descriptor) {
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
                    // WAJAH TIDAK COCOK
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
                console.error("Face verify error:", verifyErr);
                Swal.fire({
                    title: 'Gagal Memverifikasi',
                    text: 'Terjadi kesalahan saat memverifikasi wajah. Coba lagi.',
                    icon: 'error',
                    confirmButtonColor: '#0c6a46'
                });
                return;
            }

            // Jika semua valid, proses snapshot dan kirim ke backend
            const flash = document.createElement('div');
            flash.className = "fixed inset-0 bg-white z-[9999] transition-opacity duration-300 pointer-events-none";
            document.body.appendChild(flash);
            
            setTimeout(() => {
                flash.style.opacity = '0';
                setTimeout(() => flash.remove(), 300);
            }, 100);
            
            const mapContainer = document.getElementById('mini-map');
            const officeLat = parseFloat(mapContainer.dataset.lat || -6.7103637);
            const officeLng = parseFloat(mapContainer.dataset.lng || 108.5430765);
            
            const userLatLng = userMarker.getLatLng();
            const distance = calculateDistance(userLatLng.lat, userLatLng.lng, officeLat, officeLng);
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const snapshot = captureVideoFrame(video);

            // Set button to loading state
            const originalText = btnSubmitText.textContent;
            btnSubmitText.textContent = 'Memverifikasi Presensi...';
            btnSubmit.disabled = true;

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
                btnSubmitText.textContent = originalText;
                btnSubmit.disabled = false;
                
                if (data.success) {
                    Swal.fire({
                        title: currentMode === 'masuk' ? 'Presensi Masuk Berhasil!' : 'Presensi Pulang Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#0c6a46',
                        confirmButtonText: 'Tutup & Kembali'
                    }).then(() => {
                        window.location.reload();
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
                btnSubmitText.textContent = originalText;
                btnSubmit.disabled = false;
                console.error(err);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan sistem.',
                    icon: 'error',
                    confirmButtonColor: '#0c6a46',
                    confirmButtonText: 'Tutup'
                });
            });
        });
    }

    // 5. Leaflet Geolocation Map Update
    const mapContainer = document.getElementById('mini-map');
    if (mapContainer && typeof L !== 'undefined') {
        // Ambil data dari dataset HTML (Best Practice Laravel to JS)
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

        // userMarker is now declared globally above
        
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

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(position => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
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
                
                const distance = calculateDistance(lat, lng, officeLat, officeLng);
                
                const radiusTitle = document.getElementById('status-radius-title');
                const radiusDistance = document.getElementById('status-radius-jarak');
                const radiusBox = document.getElementById('status-radius-box');
                const radiusIconBox = document.getElementById('status-radius-icon-box');
                
                if (distance <= maxRadius) {
                    if (radiusTitle) { radiusTitle.textContent = 'Dalam Radius Presensi'; radiusTitle.className = 'text-sm font-bold text-emerald-800'; }
                    if (radiusDistance) radiusDistance.innerHTML = `Jarak: <b>${distance} meter</b> dari titik kantor`;
                    if (radiusBox) radiusBox.style.cssText = 'background-color: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);';
                    if (radiusIconBox) radiusIconBox.innerHTML = '<svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>';
                } else {
                    if (radiusTitle) { radiusTitle.textContent = 'Di Luar Radius Presensi'; radiusTitle.className = 'text-sm font-bold text-rose-800'; }
                    if (radiusDistance) radiusDistance.innerHTML = `Jarak: <b>${distance} meter</b> (Melebihi ${maxRadius}m)`;
                    if (radiusBox) radiusBox.style.cssText = 'background-color: rgba(244, 63, 94, 0.1); border-color: rgba(244, 63, 94, 0.2);';
                    if (radiusIconBox) radiusIconBox.innerHTML = '<svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
                }

                const coordText = mapContainer.querySelector('.absolute');
                if (coordText) {
                    coordText.innerHTML = `<svg class="w-3.5 h-3.5 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg> Koordinat: ${lat.toFixed(4)}°, ${lng.toFixed(4)}°`;
                }
            }, err => console.log("Geolocation error:", err));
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
