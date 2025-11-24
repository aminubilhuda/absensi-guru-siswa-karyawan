<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kiosk Absensi</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        .pulse-ring {
            animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse-ring {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<body class="antialiased" x-data="kioskApp()">
    
    <!-- Simple Header -->
    <header class="py-6 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-white">Kiosk Absensi</h1>
                    <p class="text-white/80 text-sm">Sistem Absensi Wajah</p>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-white tabular-nums" x-text="currentTime"></p>
                    <p class="text-white/80 text-sm" x-text="currentDate"></p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="px-4 pb-8">
        <div class="max-w-6xl mx-auto">
            
            <!-- Loading State -->
            <div x-show="status === 'loading'" x-cloak class="fade-in">
                <div class="card rounded-3xl p-12 text-center max-w-md mx-auto">
                    <div class="spinner mx-auto mb-6"></div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Memuat Sistem</h2>
                    <p class="text-gray-600" x-text="loadingMessage"></p>
                </div>
            </div>

            <!-- Main Kiosk Interface -->
            <div x-show="status !== 'loading'" x-cloak class="grid lg:grid-cols-2 gap-6">
                
                <!-- Left Column: Camera -->
                <div class="fade-in">
                    <div class="card rounded-3xl overflow-hidden">
                        <div class="relative bg-gray-900" style="aspect-ratio: 4/3;">
                            <video id="video" autoplay muted playsinline class="w-full h-full object-cover"></video>
                            <canvas id="canvas" class="hidden"></canvas>
                            
                            <!-- Processing Overlay -->
                            <div x-show="status === 'processing'" 
                                 class="absolute inset-0 bg-black/80 backdrop-blur-sm flex items-center justify-center z-20"
                                 x-cloak>
                                <div class="text-center">
                                    <div class="spinner mx-auto mb-4"></div>
                                    <p class="text-white font-semibold text-xl" x-text="loadingMessage"></p>
                                </div>
                            </div>

                            <!-- Camera Frame Corners -->
                            <div class="absolute inset-0 pointer-events-none p-6">
                                <div class="w-full h-full relative">
                                    <div class="absolute top-0 left-0 w-12 h-12 border-l-4 border-t-4 border-white/60"></div>
                                    <div class="absolute top-0 right-0 w-12 h-12 border-r-4 border-t-4 border-white/60"></div>
                                    <div class="absolute bottom-0 left-0 w-12 h-12 border-l-4 border-b-4 border-white/60"></div>
                                    <div class="absolute bottom-0 right-0 w-12 h-12 border-r-4 border-b-4 border-white/60"></div>
                                </div>
                            </div>

                            <!-- Detection Status Badge -->
                            <div class="absolute top-4 left-4 right-4 z-10">
                                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full"
                                     :class="detectedFaceName && detectedFaceName !== 'Unknown' ? 'bg-green-500' : 'bg-gray-700/80'">
                                    <div class="w-2 h-2 rounded-full bg-white" 
                                         :class="detectedFaceName && detectedFaceName !== 'Unknown' ? 'pulse-ring' : ''"></div>
                                    <span class="text-white text-sm font-semibold" 
                                          x-text="detectedFaceName && detectedFaceName !== 'Unknown' ? detectedFaceName : 'Menunggu...'"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Info -->
                <div class="space-y-6 fade-in" style="animation-delay: 0.1s;">
                    
                    <!-- Welcome Card -->
                    <div class="card rounded-3xl p-8">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shadow-lg">
                                <span class="material-symbols-rounded text-white text-4xl">person</span>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-500 text-sm font-medium mb-1">Selamat Datang</p>
                                <h2 class="text-2xl font-bold text-gray-800" 
                                    x-text="detectedFaceName && detectedFaceName !== 'Unknown' ? detectedFaceName : 'Silakan Scan Wajah'"></h2>
                            </div>
                        </div>

                        <!-- Current Time Large -->
                        <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-2xl p-6 text-center">
                            <p class="text-gray-600 text-sm font-medium mb-2">Waktu Saat Ini</p>
                            <p class="text-6xl font-bold text-gray-800 tabular-nums mb-2" x-text="currentTime"></p>
                            <p class="text-gray-600 text-lg" x-text="currentDate"></p>
                        </div>
                    </div>

                    <!-- Status Cards -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Location Status -->
                        <div class="card rounded-2xl p-6">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-16 h-16 rounded-full flex items-center justify-center mb-4"
                                     :class="locationStatus === 'OK' ? 'bg-green-100' : 'bg-yellow-100'">
                                    <span class="material-symbols-rounded text-3xl"
                                          :class="locationStatus === 'OK' ? 'text-green-600' : 'text-yellow-600'">
                                        location_on
                                    </span>
                                </div>
                                <p class="text-gray-500 text-xs font-medium mb-2">Status Lokasi</p>
                                <p class="text-gray-800 font-bold text-lg" x-text="locationStatus"></p>
                            </div>
                        </div>

                        <!-- Face Detection Status -->
                        <div class="card rounded-2xl p-6">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-16 h-16 rounded-full flex items-center justify-center mb-4"
                                     :class="detectedFaceName && detectedFaceName !== 'Unknown' ? 'bg-blue-100' : 'bg-gray-100'">
                                    <span class="material-symbols-rounded text-3xl"
                                          :class="detectedFaceName && detectedFaceName !== 'Unknown' ? 'text-blue-600' : 'text-gray-400'">
                                        face
                                    </span>
                                </div>
                                <p class="text-gray-500 text-xs font-medium mb-2">Deteksi Wajah</p>
                                <p class="text-gray-800 font-bold text-lg" 
                                   x-text="detectedFaceName && detectedFaceName !== 'Unknown' ? 'Terdeteksi' : 'Menunggu'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Instructions -->
                    <div class="card rounded-2xl p-6" x-show="status === 'ready'" x-cloak>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-rounded text-blue-600 text-xl">info</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-2">Cara Menggunakan</h3>
                                <ul class="text-gray-600 text-sm space-y-1">
                                    <li>• Posisikan wajah di depan kamera</li>
                                    <li>• Pastikan pencahayaan cukup</li>
                                    <li>• Sistem akan otomatis memproses</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <script>
        function kioskApp() {
            return {
                // Time
                currentTime: '00:00:00',
                currentDate: '',
                
                // Status
                status: 'loading',
                loadingMessage: 'Memulai sistem...',
                errorMessage: '',
                
                // Location
                userLat: null,
                userLng: null,
                locationStatus: 'Mencari GPS...',
                
                detectedFaceName: null,
                isProcessing: false,
                lastProcessTime: 0,
                
                init() {
                    this.startClock();
                    this.initSystem();
                },
                
                startClock() {
                    const updateClock = () => {
                        const now = new Date();
                        this.currentTime = now.toLocaleTimeString('id-ID', { 
                            hour: '2-digit', 
                            minute: '2-digit', 
                            second: '2-digit' 
                        });
                        this.currentDate = now.toLocaleDateString('id-ID', { 
                            weekday: 'long', 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric' 
                        });
                    };
                    updateClock();
                    setInterval(updateClock, 1000);
                },
                
                async initSystem() {
                    try {
                        // Step 1: Camera & Location first
                        this.loadingMessage = 'Mengakses Kamera & Lokasi...';
                        await Promise.all([
                            this.startCamera(),
                            this.getLocation()
                        ]);
                        
                        // Step 2: Load AI Models
                        this.loadingMessage = 'Memuat Model AI...';
                        await this.loadModels();
                        
                        // Step 3: Load User Data
                        this.loadingMessage = 'Mengambil Data User...';
                        await this.loadUserData();
                        
                        this.status = 'ready';
                        this.startDetection();
                        
                    } catch (error) {
                        console.error('Init Error:', error);
                        this.status = 'error';
                        this.errorMessage = error.message || 'Gagal memuat sistem.';
                        
                        Swal.fire({
                            title: 'Error!',
                            html: `<div style="text-align: left;">
                                <p><strong>Pesan Error:</strong></p>
                                <p>${this.errorMessage}</p>
                                <br>
                                <p><strong>Kemungkinan Penyebab:</strong></p>
                                <ul style="text-align: left; padding-left: 20px;">
                                    <li>Tidak ada user dengan foto di database</li>
                                    <li>Kamera tidak diizinkan oleh browser</li>
                                    <li>GPS tidak aktif atau tidak diizinkan</li>
                                    <li>Model AI belum tersedia</li>
                                </ul>
                            </div>`,
                            icon: 'error',
                            confirmButtonText: 'Reload',
                            confirmButtonColor: '#667eea',
                            width: 600
                        }).then(() => {
                            location.reload();
                        });
                    }
                },
                
                async loadModels() {
                    const MODEL_URL = '/models';
                    try {
                        await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                        await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                        await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                    } catch (error) {
                        throw new Error('Gagal memuat model AI. Pastikan folder /public/models tersedia.');
                    }
                },
                
                async loadUserData() {
                    try {
                        const response = await fetch('{{ route("kiosk.data") }}');
                        
                        if (!response.ok) {
                            throw new Error(`HTTP Error: ${response.status}`);
                        }
                        
                        const users = await response.json();
                        
                        if (!Array.isArray(users) || users.length === 0) {
                            throw new Error('Belum ada user dengan foto. Silakan tambahkan foto user di menu Profile atau Admin > Users.');
                        }
                        
                        const descriptors = [];
                        let successCount = 0;
                        let failCount = 0;
                        
                        for (const user of users) {
                            try {
                                console.log(`Loading photo for ${user.name}: ${user.photo_url}`);
                                const img = await faceapi.fetchImage(user.photo_url);
                                
                                const detections = await faceapi.detectSingleFace(
                                    img, 
                                    new faceapi.TinyFaceDetectorOptions({ inputSize: 512, scoreThreshold: 0.3 })
                                )
                                .withFaceLandmarks()
                                .withFaceDescriptor();
                                
                                if (detections) {
                                    descriptors.push(new faceapi.LabeledFaceDescriptors(
                                        user.id.toString() + '|' + user.name,
                                        [detections.descriptor]
                                    ));
                                    successCount++;
                                    console.log(`✓ Berhasil: ${user.name}`);
                                } else {
                                    console.warn(`✗ Tidak ada wajah terdeteksi: ${user.name} (${user.photo_url})`);
                                    failCount++;
                                }
                            } catch (e) {
                                console.error(`✗ Error loading ${user.name}:`, e, `URL: ${user.photo_url}`);
                                failCount++;
                            }
                        }
                        
                        if (descriptors.length === 0) {
                            throw new Error(`Gagal memproses semua foto user (${failCount} gagal). Pastikan foto user menampilkan wajah dengan jelas. Lihat console (F12) untuk detail foto yang gagal.`);
                        }
                        
                        this.labeledFaceDescriptors = descriptors;
                        this.faceMatcher = new faceapi.FaceMatcher(descriptors, 0.6);
                        
                        console.log(`✓ Berhasil memuat ${successCount} wajah, ${failCount} gagal`);
                    } catch (error) {
                        throw new Error(error.message || 'Gagal mengambil data user dari server.');
                    }
                },
                
                async startCamera() {
                    this.video = document.getElementById('video');
                    this.canvas = document.getElementById('canvas');
                    
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        throw new Error('Browser tidak support akses kamera atau koneksi tidak aman (Gunakan HTTPS/localhost).');
                    }

                    const stream = await navigator.mediaDevices.getUserMedia({ 
                        video: { 
                            facingMode: 'user',
                            width: { ideal: 1280 },
                            height: { ideal: 720 }
                        } 
                    });
                    this.video.srcObject = stream;
                    
                    return new Promise((resolve) => {
                        this.video.onloadedmetadata = () => {
                            resolve();
                        };
                    });
                },
                
                async getLocation() {
                    return new Promise((resolve, reject) => {
                        if (!navigator.geolocation) {
                            this.locationStatus = 'GPS Tidak Tersedia';
                            reject(new Error('Geolocation tidak didukung browser.'));
                            return;
                        }

                        navigator.geolocation.getCurrentPosition(
                            (position) => {
                                this.userLat = position.coords.latitude;
                                this.userLng = position.coords.longitude;
                                this.locationStatus = 'OK';
                                resolve();
                            },
                            (error) => {
                                this.locationStatus = 'GPS Error';
                                reject(new Error('Gagal mengambil lokasi GPS. Pastikan GPS aktif dan izin diberikan.'));
                            },
                            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                        );
                    });
                },
                
                startDetection() {
                    setInterval(async () => {
                        if (this.status !== 'ready' || this.isProcessing) return;

                        const detections = await faceapi.detectSingleFace(
                            this.video, 
                            new faceapi.TinyFaceDetectorOptions()
                        )
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                        if (detections) {
                            const bestMatch = this.faceMatcher.findBestMatch(detections.descriptor);
                            
                            if (bestMatch.label !== 'unknown') {
                                const [userId, userName] = bestMatch.label.split('|');
                                this.detectedFaceName = userName;
                                
                                // Auto submit with cooldown (5 seconds)
                                if (bestMatch.distance < 0.5) {
                                    const now = Date.now();
                                    if (now - this.lastProcessTime > 5000) {
                                        this.lastProcessTime = now;
                                        this.processAttendance(userId, userName);
                                    }
                                }
                            } else {
                                this.detectedFaceName = 'Unknown';
                            }
                        } else {
                            this.detectedFaceName = null;
                        }
                    }, 500);
                },
                
                async processAttendance(userId, userName) {
                    if (this.isProcessing) {
                        console.log('Already processing, skipping...');
                        return;
                    }
                    
                    // Check if GPS is ready
                    if (!this.userLat || !this.userLng) {
                        Swal.fire({
                            title: '⚠️ GPS Belum Siap',
                            text: 'Menunggu lokasi GPS. Silakan coba lagi.',
                            icon: 'warning',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        return;
                    }
                    
                    this.isProcessing = true;
                    this.status = 'processing';
                    this.loadingMessage = `Memproses Absensi ${userName}...`;
                    
                    const context = this.canvas.getContext('2d');
                    this.canvas.width = this.video.videoWidth;
                    this.canvas.height = this.video.videoHeight;
                    context.drawImage(this.video, 0, 0);
                    
                    this.canvas.toBlob(async (blob) => {
                        const formData = new FormData();
                        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                        formData.append('user_id', userId);
                        formData.append('latitude', this.userLat);
                        formData.append('longitude', this.userLng);
                        formData.append('photo', blob, 'kiosk-face.jpg');
                        
                        try {
                            const res = await fetch('{{ route("kiosk.check-in") }}', {
                                method: 'POST',
                                body: formData
                            });
                            
                            const data = await res.json();
                            console.log('Server response:', data);
                            
                            if (res.ok && data.success) {
                                this.status = 'success';
                                
                                Swal.fire({
                                    title: data.type === 'check_in' ? '✨ Selamat Datang!' : '👋 Sampai Jumpa!',
                                    html: `<div style="font-size: 18px; margin-top: 10px;">${data.message}</div>`,
                                    icon: 'success',
                                    timer: 3500,
                                    timerProgressBar: true,
                                    showConfirmButton: false,
                                    background: data.type === 'check_in' ? 
                                        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)' : 
                                        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                                    color: '#ffffff',
                                    iconColor: '#ffffff',
                                    customClass: {
                                        popup: 'rounded-3xl'
                                    }
                                }).then(() => {
                                    this.resetToReady();
                                });
                                
                            } else {
                                throw new Error(data.error || data.message || `HTTP ${res.status}: ${res.statusText}`);
                            }
                        } catch (err) {
                            console.error('Attendance error:', err);
                            this.status = 'error';
                            
                            Swal.fire({
                                title: '❌ Gagal!',
                                text: err.message || 'Gagal mengirim data.',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#ef4444',
                                background: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                                color: '#ffffff',
                                iconColor: '#ffffff',
                                allowOutsideClick: false
                            }).then(() => {
                                // Reset with longer cooldown after error (5 seconds)
                                this.lastProcessTime = Date.now();
                                this.resetToReady();
                            });
                        }
                    }, 'image/jpeg');
                },

                resetToReady() {
                    this.status = 'ready';
                    this.isProcessing = false;
                    this.detectedFaceName = null;
                }
            }
        }
    </script>
</body>
</html>
