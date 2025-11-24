@extends('layouts.app')

@section('header')
    Check In Absensi
@endsection

@section('content')
    <div class="max-w-3xl mx-auto" x-data="attendanceApp()">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                
                <!-- Mode Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                    <!-- QR Mode Card -->
                    <button @click="switchMode('qr')" 
                        class="relative group p-6 rounded-xl border-2 transition-all duration-300 ease-in-out flex flex-col items-center justify-center gap-3 hover:shadow-lg focus:outline-none"
                        :class="mode === 'qr' ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-200 bg-white text-gray-600 hover:border-blue-300 hover:bg-gray-50'">
                        
                        <div class="p-3 rounded-full transition-colors duration-300"
                             :class="mode === 'qr' ? 'bg-blue-200 text-blue-700' : 'bg-gray-100 text-gray-500 group-hover:bg-blue-100 group-hover:text-blue-600'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </div>
                        
                        <div class="text-center">
                            <h3 class="font-bold text-lg">Scan QR Code</h3>
                            <p class="text-xs opacity-80 mt-1">Scan QR di lokasi untuk absen</p>
                        </div>

                        <!-- Active Indicator -->
                        <div x-show="mode === 'qr'" class="absolute top-3 right-3 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>

                    <!-- Face Mode Card -->
                    <button @click="switchMode('face')" 
                        class="relative group p-6 rounded-xl border-2 transition-all duration-300 ease-in-out flex flex-col items-center justify-center gap-3 hover:shadow-lg focus:outline-none"
                        :class="mode === 'face' ? 'border-purple-600 bg-purple-50 text-purple-700' : 'border-gray-200 bg-white text-gray-600 hover:border-purple-300 hover:bg-gray-50'">
                        
                        <div class="p-3 rounded-full transition-colors duration-300"
                             :class="mode === 'face' ? 'bg-purple-200 text-purple-700' : 'bg-gray-100 text-gray-500 group-hover:bg-purple-100 group-hover:text-purple-600'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        
                        <div class="text-center">
                            <h3 class="font-bold text-lg">Face Recognition</h3>
                            <p class="text-xs opacity-80 mt-1">Absen dengan deteksi wajah</p>
                        </div>

                        <!-- Active Indicator -->
                        <div x-show="mode === 'face'" class="absolute top-3 right-3 text-purple-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </button>
                </div>

                <!-- Error Alert -->
                <div x-show="errorMessage" class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert" style="display: none;">
                    <span class="block sm:inline" x-text="errorMessage"></span>
                </div>

                <form id="attendance-form" @submit.prevent="submitAttendance">
                    @csrf
                    <input type="hidden" name="attendance_type" :value="mode">
                    <input type="hidden" name="qr_code" x-model="qrCodeData">
                    <input type="hidden" name="latitude" x-model="userLat">
                    <input type="hidden" name="longitude" x-model="userLng">
                    
                    <!-- ================= QR MODE ================= -->
                    <div x-show="mode === 'qr'" style="display: none;">
                        <!-- Step 1: Scan QR -->
                        <div x-show="qrStep === 1">
                            <div class="text-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Langkah 1: Scan QR Code</h3>
                                <p class="text-sm text-gray-500">Arahkan kamera ke QR Code Lokasi.</p>
                            </div>
                            <div id="reader" class="w-full max-w-sm mx-auto overflow-hidden rounded-lg border-2 border-gray-300"></div>
                        </div>

                        <!-- Step 2: Location & Submit -->
                        <div x-show="qrStep === 2" class="text-center">
                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Langkah 2: Validasi Lokasi</h3>
                                <p class="text-sm text-gray-500">Memverifikasi posisi Anda...</p>
                            </div>
                            
                            <div class="flex flex-col items-center justify-center py-4">
                                <div x-show="loadingLocation" class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                                <div x-text="locationStatus" class="text-lg font-medium text-gray-700"></div>
                                <div x-show="userLat && userLng" class="text-sm text-gray-500 mt-2">
                                    Lat: <span x-text="userLat"></span>, Lng: <span x-text="userLng"></span>
                                </div>
                            </div>

                            <button type="button" @click="getQRLocation()" x-show="!loadingLocation && !userLat" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Ambil Lokasi
                            </button>

                            <button type="submit" x-show="userLat && qrCodeData" class="mt-4 w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-bold text-lg shadow-lg" :disabled="isSubmitting">
                                <span x-text="isSubmitting ? 'Mengirim...' : 'Kirim Absensi (QR)'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- ================= FACE MODE ================= -->
                    <div x-show="mode === 'face'" style="display: none;">
                        <!-- Step 1: Location -->
                        <div x-show="faceStep === 1" class="text-center">
                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Langkah 1: Cek Lokasi</h3>
                                <p class="text-sm text-gray-500">Pastikan Anda berada di area kantor/sekolah.</p>
                            </div>

                            <div class="flex flex-col items-center justify-center py-4">
                                <div x-show="loadingLocation" class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                                <div x-text="locationStatus" class="text-lg font-medium text-gray-700"></div>
                            </div>

                            <button type="button" @click="getFaceLocation()" x-show="!loadingLocation" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                <span x-text="userLat ? 'Update Lokasi' : 'Cek Lokasi Saya'"></span>
                            </button>
                        </div>

                        <!-- Step 2: Face Recognition -->
                        <div x-show="faceStep === 2">
                            <div class="text-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">Langkah 2: Verifikasi Wajah</h3>
                                <p class="text-sm text-gray-500">Sistem mencocokkan wajah Anda.</p>
                            </div>

                            <div class="flex flex-col items-center">
                                <div class="relative w-full max-w-lg mx-auto border-4 border-blue-500 rounded-xl overflow-hidden shadow-2xl">
                                    <video id="camera-stream" class="w-full bg-black" autoplay playsinline></video>
                                    <canvas id="photo-canvas" class="hidden w-full absolute top-0 left-0"></canvas>
                                </div>
                                
                                <div id="face-status" class="mt-2 text-sm font-bold text-center"></div>

                                <div class="mt-6 space-x-4">
                                    <button type="button" id="take-photo-btn" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 font-medium shadow-lg flex items-center opacity-50 cursor-not-allowed" disabled>
                                        Ambil Foto
                                    </button>
                                    
                                    <button type="button" id="retake-photo-btn" class="hidden bg-gray-600 text-white px-6 py-2 rounded-full hover:bg-gray-700 font-medium shadow-lg">
                                        Ulangi
                                    </button>
                                </div>
                                
                                <button type="submit" id="submit-face-btn" class="mt-8 w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-bold text-lg shadow-lg hidden" :disabled="isSubmitting">
                                    <span x-text="isSubmitting ? 'Mengirim...' : 'Kirim Absensi (Wajah)'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
    function attendanceApp() {
        return {
            mode: 'qr', // 'qr' or 'face'
            qrStep: 1,
            faceStep: 1,
            
            // Data
            qrCodeData: null,
            userLat: null,
            userLng: null,
            photoBlob: null,
            
            // UI States
            errorMessage: '',
            loadingLocation: false,
            locationStatus: 'Menunggu...',
            isSubmitting: false,
            
            // Objects
            html5QrcodeScanner: null,
            isFaceModelLoaded: false,
            userFaceDescriptor: null,
            faceDetectionInterval: null,
            videoEl: null,
            canvasEl: null,
            userProfilePhotoUrl: "{{ Auth::user()->photo ? Storage::url(Auth::user()->photo) : '' }}",

            init() {
                this.initQRScanner();
                this.loadFaceModels();
            },

            switchMode(newMode) {
                this.mode = newMode;
                this.errorMessage = '';
                this.resetState();

                if (newMode === 'qr') {
                    this.stopCamera();
                    this.$nextTick(() => this.initQRScanner());
                } else {
                    this.stopQRScanner();
                    this.faceStep = 1;
                    this.locationStatus = 'Silakan Cek Lokasi dulu.';
                }
            },

            resetState() {
                this.qrStep = 1;
                this.faceStep = 1;
                this.qrCodeData = null;
                this.userLat = null;
                this.userLng = null;
                this.photoBlob = null;
                this.locationStatus = 'Menunggu...';
            },

            // ================= QR LOGIC =================
            initQRScanner() {
                if (this.html5QrcodeScanner) this.html5QrcodeScanner.clear();
                
                this.html5QrcodeScanner = new Html5QrcodeScanner(
                    "reader", { fps: 10, qrbox: {width: 250, height: 250} }
                );
                
                this.html5QrcodeScanner.render((decodedText) => {
                    this.qrCodeData = decodedText;
                    this.html5QrcodeScanner.clear();
                    this.qrStep = 2;
                    this.getQRLocation();
                }, (error) => {
                    // console.warn(error);
                });
            },

            stopQRScanner() {
                if (this.html5QrcodeScanner) {
                    this.html5QrcodeScanner.clear().catch(error => console.error(error));
                }
            },

            getQRLocation() {
                this.loadingLocation = true;
                this.locationStatus = "Mencari koordinat GPS...";
                
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.userLat = position.coords.latitude;
                            this.userLng = position.coords.longitude;
                            this.loadingLocation = false;
                            this.locationStatus = "Lokasi Ditemukan!";
                        },
                        (error) => {
                            this.loadingLocation = false;
                            this.locationStatus = "Gagal: " + error.message;
                            this.errorMessage = "Gagal mengambil lokasi. Pastikan GPS aktif.";
                        },
                        { enableHighAccuracy: true }
                    );
                } else {
                    this.loadingLocation = false;
                    this.errorMessage = "Browser tidak support Geolocation.";
                }
            },

            // ================= FACE LOGIC =================
            async loadFaceModels() {
                try {
                    await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
                    await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
                    await faceapi.nets.faceRecognitionNet.loadFromUri('/models');
                    this.isFaceModelLoaded = true;
                    console.log("Face Models Loaded");
                    
                    if (this.userProfilePhotoUrl) {
                        this.loadUserProfileFace();
                    }
                } catch (e) {
                    console.error(e);
                    this.errorMessage = "Gagal memuat model wajah.";
                }
            },

            async loadUserProfileFace() {
                try {
                    const img = await faceapi.fetchImage(this.userProfilePhotoUrl);
                    const detections = await faceapi.detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
                        .withFaceLandmarks()
                        .withFaceDescriptor();
                    
                    if (detections) {
                        this.userFaceDescriptor = detections.descriptor;
                    } else {
                        this.errorMessage = "Wajah tidak terdeteksi di foto profil Anda.";
                    }
                } catch (e) {
                    console.error(e);
                }
            },

            getFaceLocation() {
                this.loadingLocation = true;
                this.locationStatus = "Mencari koordinat GPS...";
                
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.userLat = position.coords.latitude;
                            this.userLng = position.coords.longitude;
                            this.loadingLocation = false;
                            this.locationStatus = "Lokasi Ditemukan! Lanjut ke Wajah...";
                            
                            setTimeout(() => {
                                this.faceStep = 2;
                                this.$nextTick(() => this.initCamera());
                            }, 1000);
                        },
                        (error) => {
                            this.loadingLocation = false;
                            this.locationStatus = "Gagal.";
                            this.errorMessage = "Gagal mengambil lokasi: " + error.message;
                        }
                    );
                }
            },

            async initCamera() {
                this.videoEl = document.getElementById('camera-stream');
                this.canvasEl = document.getElementById('photo-canvas');
                
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } });
                    this.videoEl.srcObject = stream;
                    this.videoEl.onplay = () => this.startFaceDetection();
                } catch (err) {
                    this.errorMessage = "Gagal akses kamera.";
                }
            },

            stopCamera() {
                if (this.videoEl && this.videoEl.srcObject) {
                    this.videoEl.srcObject.getTracks().forEach(track => track.stop());
                }
                if (this.faceDetectionInterval) clearInterval(this.faceDetectionInterval);
            },

            startFaceDetection() {
                if (!this.isFaceModelLoaded || !this.userFaceDescriptor) {
                    this.errorMessage = "Model belum siap atau Foto Profil tidak valid.";
                    return;
                }

                const displaySize = { width: this.videoEl.videoWidth, height: this.videoEl.videoHeight };
                faceapi.matchDimensions(this.canvasEl, displaySize);
                this.canvasEl.classList.remove('hidden');

                const takePhotoBtn = document.getElementById('take-photo-btn');
                const statusMsg = document.getElementById('face-status');

                this.faceDetectionInterval = setInterval(async () => {
                    if (this.videoEl.paused || this.videoEl.ended) return;

                    const detections = await faceapi.detectSingleFace(this.videoEl, new faceapi.TinyFaceDetectorOptions())
                        .withFaceLandmarks()
                        .withFaceDescriptor();
                    
                    const context = this.canvasEl.getContext('2d');
                    context.clearRect(0, 0, this.canvasEl.width, this.canvasEl.height);

                    if (detections) {
                        const resizedDetections = faceapi.resizeResults(detections, displaySize);
                        const faceMatcher = new faceapi.FaceMatcher(this.userFaceDescriptor, 0.6);
                        const match = faceMatcher.findBestMatch(detections.descriptor);

                        if (match.label !== 'unknown') {
                            const score = (1 - match.distance) * 100;
                            statusMsg.innerText = `Cocok! (${score.toFixed(0)}%)`;
                            statusMsg.className = "mt-2 text-sm font-bold text-center text-green-600";
                            
                            takePhotoBtn.disabled = false;
                            takePhotoBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                            
                            const box = resizedDetections.detection.box;
                            new faceapi.draw.DrawBox(box, { label: "Match", boxColor: 'green' }).draw(this.canvasEl);
                        } else {
                            statusMsg.innerText = "Wajah Tidak Cocok";
                            statusMsg.className = "mt-2 text-sm font-bold text-center text-red-600";
                            takePhotoBtn.disabled = true;
                            takePhotoBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        }
                    }
                }, 200);

                // Handle Take Photo
                takePhotoBtn.onclick = () => {
                    clearInterval(this.faceDetectionInterval);
                    const context = this.canvasEl.getContext('2d');
                    this.canvasEl.width = this.videoEl.videoWidth;
                    this.canvasEl.height = this.videoEl.videoHeight;
                    context.drawImage(this.videoEl, 0, 0);
                    
                    this.canvasEl.toBlob((blob) => {
                        this.photoBlob = blob;
                        this.videoEl.classList.add('hidden');
                        this.canvasEl.classList.remove('hidden');
                        takePhotoBtn.classList.add('hidden');
                        document.getElementById('retake-photo-btn').classList.remove('hidden');
                        document.getElementById('submit-face-btn').classList.remove('hidden');
                    }, 'image/jpeg');
                };

                document.getElementById('retake-photo-btn').onclick = () => {
                    this.videoEl.classList.remove('hidden');
                    this.canvasEl.classList.add('hidden');
                    takePhotoBtn.classList.remove('hidden');
                    document.getElementById('retake-photo-btn').classList.add('hidden');
                    document.getElementById('submit-face-btn').classList.add('hidden');
                    this.photoBlob = null;
                    this.startFaceDetection();
                };
            },

            submitAttendance() {
                if (!this.userLat || !this.userLng) {
                    this.errorMessage = "Lokasi belum ditemukan.";
                    return;
                }

                if (this.mode === 'qr' && !this.qrCodeData) {
                    this.errorMessage = "QR Code belum discan.";
                    return;
                }

                if (this.mode === 'face' && !this.photoBlob) {
                    this.errorMessage = "Foto wajah belum diambil.";
                    return;
                }

                this.isSubmitting = true;
                const formData = new FormData();
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                formData.append('attendance_type', this.mode);
                formData.append('latitude', this.userLat);
                formData.append('longitude', this.userLng);
                
                if (this.mode === 'qr') {
                    formData.append('qr_code', this.qrCodeData);
                }
                
                if (this.mode === 'face') {
                    formData.append('photo', this.photoBlob, 'face-rec.jpg');
                }

                fetch('{{ route("attendance.check-in.submit") }}', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = '{{ route("dashboard") }}';
                    } else {
                        this.errorMessage = data.error || "Terjadi kesalahan.";
                        this.isSubmitting = false;
                    }
                })
                .catch(err => {
                    this.errorMessage = "Koneksi error.";
                    this.isSubmitting = false;
                });
            }
        }
    }
</script>
@endpush
