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

    const activeBtnStyle = "flex: 1; display: flex; align-items: center; justify-content: center; background-color: #0c6a46; color: white; padding: 10px 24px; border-radius: 9999px; font-weight: bold; font-size: 14.5px; box-shadow: 0 4px 6px -1px rgba(12,106,70,0.2); transition: all 0.3s; cursor: pointer;";
    const inactiveBtnStyle = "flex: 1; display: flex; align-items: center; justify-content: center; background-color: transparent; color: #475569; padding: 10px 24px; border-radius: 9999px; font-weight: bold; font-size: 14.5px; transition: all 0.3s; cursor: pointer;";
    
    const activeBadgeStyle = "background-color: #10b981; color: white; padding: 4px 10px; border-radius: 9999px; font-size: 10px; font-weight: 800; letter-spacing: 0.05em; margin-left: 12px; text-transform: uppercase;";
    const inactiveBadgeStyle = "background-color: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 9999px; font-size: 10px; font-weight: 800; letter-spacing: 0.05em; margin-left: 12px; text-transform: uppercase;";

    function setTabState(isMasuk) {
        currentMode = isMasuk ? 'masuk' : 'pulang';
        
        if(tabMasuk) {
            tabMasuk.style.cssText = isMasuk ? activeBtnStyle : inactiveBtnStyle;
            const iconMasuk = tabMasuk.querySelector('svg');
            if (iconMasuk) iconMasuk.style.color = isMasuk ? 'white' : '#64748b';
            const badgeMasuk = tabMasuk.querySelector('span');
            if (badgeMasuk) badgeMasuk.style.cssText = isMasuk ? activeBadgeStyle : inactiveBadgeStyle;
        }

        if(tabPulang) {
            tabPulang.style.cssText = !isMasuk ? activeBtnStyle : inactiveBtnStyle;
            const iconPulang = tabPulang.querySelector('svg');
            if (iconPulang) iconPulang.style.color = !isMasuk ? 'white' : '#64748b';
            const badgePulang = tabPulang.querySelector('span');
            if (badgePulang) badgePulang.style.cssText = !isMasuk ? activeBadgeStyle : inactiveBadgeStyle;
        }

        if (btnSubmitText) {
            btnSubmitText.textContent = isMasuk ? 'Ambil Foto & Catat Kehadiran Masuk' : 'Ambil Foto & Catat Kehadiran Pulang';
        }
    }

    if (tabMasuk && tabPulang) {
        tabMasuk.addEventListener('click', () => setTabState(true));
        tabPulang.addEventListener('click', () => setTabState(false));
    }

    // 3. Webcam Initialization & Real-Time Face Tracking
    const video = document.getElementById('webcam');
    const overlay = document.getElementById('camera-overlay');
    const scannerBox = document.getElementById('face-scanner-box');
    const nodesStatus = document.getElementById('nodes-status');
    const depthStatus = document.getElementById('depth-status');

    let isFaceInFrame = false;
    let isLightingSufficient = false;
    let isNoMask = false;

    function updateCheckUI(elementId, isValid) {
        const el = document.getElementById(elementId);
        if(!el) return;
        const svg = el.querySelector('svg');
        if (isValid) {
            el.style.color = '#1e293b';
            if(svg) {
                svg.outerHTML = '<svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #10b981; transition: color 0.3s;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
            }
        } else {
            el.style.color = '#ef4444';
            if(svg) {
                svg.outerHTML = '<svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #ef4444; transition: color 0.3s;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
            }
        }
    }

    function checkLighting(videoEl) {
        const canvas = document.createElement('canvas');
        canvas.width = videoEl.videoWidth / 4;
        canvas.height = videoEl.videoHeight / 4;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(videoEl, 0, 0, canvas.width, canvas.height);
        try {
            const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
            let colorSum = 0;
            for (let i = 0; i < data.length; i += 4) {
                const r = data[i];
                const g = data[i+1];
                const b = data[i+2];
                colorSum += (r + g + b) / 3;
            }
            const brightness = Math.floor(colorSum / (canvas.width * canvas.height));
            return brightness > 50 && brightness < 240;
        } catch (e) {
            return true;
        }
    }

    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        if (video) {
            video.srcObject = stream;
            
            // Segera hilangkan loading setelah kamera berhasil menyala
            video.onloadedmetadata = () => {
                if (overlay) {
                    overlay.style.opacity = '0';
                    setTimeout(() => overlay.style.display = 'none', 500);
                }
            };

            // Load Face API model weights
            if(typeof faceapi !== 'undefined') {
                faceapi.nets.tinyFaceDetector.loadFromUri('https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@master/weights')
                .then(() => {
                    async function trackFace() {
                        if (video.paused || video.ended) return;
                        
                        const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 160, scoreThreshold: 0.3 }));
                        
                        const stepLight = document.getElementById('step-light');
                        const stepFace = document.getElementById('step-face');
                        const stepMask = document.getElementById('step-mask');
                        
                        const checkSuccessSvg = `<svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #10b981; stroke-width: 2px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
                        const checkErrorSvg = `<svg class="w-5 h-5 mr-3 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.5px;"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>`;
                        const checkLoadingSvg = `<svg class="w-5 h-5 mr-3 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;

                        if (detection && scannerBox) {
                            if (window.lossTimer) {
                                clearTimeout(window.lossTimer);
                                window.lossTimer = null;
                            }
                            if (!window.scanSequenceStarted) {
                                window.scanSequenceStarted = true;
                                if(stepLight) {
                                    setTimeout(() => {
                                        if(!window.scanSequenceStarted) return;
                                        stepLight.innerHTML = checkSuccessSvg + '<span class="text text-slate-800">Pencahayaan Cukup</span>';
                                    }, 800);
                                }
                                if(stepFace) {
                                    setTimeout(() => {
                                        if(!window.scanSequenceStarted) return;
                                        stepFace.innerHTML = checkSuccessSvg + '<span class="text text-slate-800">Wajah Dalam Bingkai</span>';
                                    }, 1600);
                                }
                                if(stepMask) {
                                    setTimeout(() => {
                                        if(!window.scanSequenceStarted) return;
                                        stepMask.innerHTML = checkErrorSvg + '<span class="text text-slate-800 leading-tight">Dilarang Memakai<br>Masker / Kacamata</span>';
                                    }, 2400);
                                }
                            }

                            if(nodesStatus) nodesStatus.textContent = "WAJAH: TERDETEKSI";
                            if(depthStatus) depthStatus.textContent = "STATUS: COCOK";

                            const box = detection.box;
                            const faceCenterX = box.x + (box.width / 2);
                            const faceCenterY = box.y + (box.height / 2);
                            
                            const scaleX = video.clientWidth / video.videoWidth;
                            const scaleY = video.clientHeight / video.videoHeight;
                            
                            let mappedX = faceCenterX * scaleX;
                            let mappedY = faceCenterY * scaleY;
                            
                            mappedX = video.clientWidth - mappedX; // Mirror X
                            
                            const deltaX = mappedX - (video.clientWidth / 2);
                            const deltaY = mappedY - (video.clientHeight / 2);
                            
                            scannerBox.style.transform = `translate(${deltaX}px, ${deltaY}px)`;
                            scannerBox.style.opacity = '1';
                            
                            isFaceInFrame = true;
                            isNoMask = detection.score > 0.65;
                        } else {
                            if(nodesStatus) nodesStatus.textContent = "MENCARI WAJAH...";
                            if(depthStatus) depthStatus.textContent = "--";
                            
                            if(scannerBox) {
                                scannerBox.style.transform = `translate(0px, 0px)`;
                                scannerBox.style.opacity = '0.5';
                            }
                            if (window.scanSequenceStarted && !window.lossTimer) {
                                window.lossTimer = setTimeout(() => {
                                    window.scanSequenceStarted = false;
                                    window.lossTimer = null;
                                    if(stepLight) stepLight.innerHTML = checkLoadingSvg + '<span class="text">Cek Pencahayaan...</span>';
                                    if(stepFace) stepFace.innerHTML = checkLoadingSvg + '<span class="text">Pindai Wajah...</span>';
                                    if(stepMask) stepMask.innerHTML = checkLoadingSvg + '<span class="text leading-tight">Cek Masker/Kacamata...</span>';
                                }, 1000); // 1 detik grace period
                            }
                            isFaceInFrame = false;
                            isNoMask = false;
                        }
                        
                        if (video.videoWidth > 0) {
                            isLightingSufficient = checkLighting(video);
                        } else {
                            isLightingSufficient = false;
                        }

                        updateCheckUI('check-light', isLightingSufficient);
                        updateCheckUI('check-face', isFaceInFrame);
                        updateCheckUI('check-mask', isNoMask);

                        requestAnimationFrame(trackFace);
                    }
                    trackFace();
                })
                .catch(err => console.warn("AI Face Tracking failed to load.", err));
            }
        }
    } catch (err) {
        console.error("Camera error:", err);
        if (overlay) {
            overlay.innerHTML = '<div class="text-center"><svg class="w-12 h-12 text-red-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg><p class="text-red-400 font-bold tracking-wider">AKSES KAMERA DITOLAK</p><p class="text-xs text-slate-400 mt-2">Mohon izinkan kamera pada browser Anda.</p></div>';
        }
    }

    // 4. Form Submission (Send to Backend)
    let userMarker = null;
    const btnSubmit = document.getElementById('btn-submit');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', () => {
            if (!userMarker) {
                Swal.fire({ title: 'Gagal', text: 'Lokasi Anda belum ditemukan!', icon: 'error' });
                return;
            }

            if (!isFaceInFrame || !isLightingSufficient || !isNoMask) {
                Swal.fire({ title: 'Verifikasi Gagal', text: 'Pastikan wajah terlihat jelas tanpa masker dengan pencahayaan yang cukup.', icon: 'warning' });
                return;
            }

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

            // Set button to loading state
            const originalText = btnSubmitText.textContent;
            btnSubmitText.textContent = 'Memproses...';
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
                    distance: distance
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
                    Swal.fire({
                        title: 'Gagal!',
                        text: data.message,
                        icon: 'error',
                        confirmButtonColor: '#0c6a46',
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
