@extends('layouts.app')

@section('header')
    Check Out Absensi
@endsection

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                
                <!-- Steps Indicator -->
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col items-center step-item active" id="step1-indicator">
                            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
                            <div class="text-xs mt-1 font-medium">Scan QR</div>
                        </div>
                        <div class="flex-1 h-1 bg-gray-200 mx-2">
                            <div class="h-full bg-blue-600 w-0 transition-all duration-300" id="progress1"></div>
                        </div>
                        <div class="flex flex-col items-center step-item" id="step2-indicator">
                            <div class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold">2</div>
                            <div class="text-xs mt-1 font-medium">Lokasi</div>
                        </div>
                        <div class="flex-1 h-1 bg-gray-200 mx-2">
                            <div class="h-full bg-blue-600 w-0 transition-all duration-300" id="progress2"></div>
                        </div>
                        <div class="flex flex-col items-center step-item" id="step3-indicator">
                            <div class="w-8 h-8 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold">3</div>
                            <div class="text-xs mt-1 font-medium">Selfie</div>
                        </div>
                    </div>
                </div>

                <!-- Error Alert -->
                <div id="error-alert" class="hidden mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline" id="error-message"></span>
                </div>

                <form id="attendance-form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="qr_code" id="qr_code">
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    
                    <!-- Step 1: Scan QR -->
                    <div id="step1" class="step-content">
                        <div class="text-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Scan QR Code Keluar</h3>
                            <p class="text-sm text-gray-500">Arahkan kamera ke QR Code Check-Out yang tersedia.</p>
                        </div>
                        
                        <div id="reader" class="w-full max-w-sm mx-auto overflow-hidden rounded-lg border-2 border-gray-300"></div>
                        
                        <div class="mt-4 text-center">
                            <p id="qr-result" class="text-sm font-medium text-green-600 hidden">QR Code Terdeteksi!</p>
                        </div>
                    </div>

                    <!-- Step 2: Location Validation -->
                    <div id="step2" class="step-content hidden">
                        <div class="text-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Validasi Lokasi</h3>
                            <p class="text-sm text-gray-500">Sistem sedang memverifikasi lokasi Anda...</p>
                        </div>

                        <div class="flex flex-col items-center justify-center py-8">
                            <div id="location-loading" class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mb-4"></div>
                            <div id="location-status" class="text-lg font-medium text-gray-700">Mencari koordinat GPS...</div>
                            <div id="location-details" class="text-sm text-gray-500 mt-2 hidden"></div>
                        </div>
                        
                        <div class="mt-4 text-center hidden" id="location-retry-btn">
                            <button type="button" onclick="getLocation()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                                Coba Lagi
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Selfie -->
                    <div id="step3" class="step-content hidden">
                        <div class="text-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Ambil Foto Selfie Pulang</h3>
                            <p class="text-sm text-gray-500">Pastikan wajah Anda terlihat jelas.</p>
                        </div>

                        <div class="flex flex-col items-center">
                            <div class="relative w-full max-w-sm mx-auto">
                                <video id="camera-stream" class="w-full rounded-lg shadow-lg" autoplay playsinline></video>
                                <canvas id="photo-canvas" class="hidden w-full rounded-lg shadow-lg"></canvas>
                            </div>
                            
                            <div class="mt-6 space-x-4">
                                <button type="button" id="take-photo-btn" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 font-medium shadow-lg flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Ambil Foto
                                </button>
                                
                                <button type="button" id="retake-photo-btn" class="hidden bg-gray-600 text-white px-6 py-2 rounded-full hover:bg-gray-700 font-medium shadow-lg">
                                    Ulangi
                                </button>
                            </div>
                            
                            <div class="mt-8 w-full">
                                <button type="submit" id="submit-btn" class="w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 font-bold text-lg shadow-lg hidden disabled:opacity-50 disabled:cursor-not-allowed">
                                    Kirim Absensi Pulang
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
<script>
    // State
    let currentStep = 1;
    let qrCodeData = null;
    let userLat = null;
    let userLng = null;
    let photoBlob = null;
    let html5QrcodeScanner = null;

    // DOM Elements
    const steps = {
        1: document.getElementById('step1'),
        2: document.getElementById('step2'),
        3: document.getElementById('step3')
    };
    
    const indicators = {
        1: document.getElementById('step1-indicator'),
        2: document.getElementById('step2-indicator'),
        3: document.getElementById('step3-indicator')
    };

    const progress = {
        1: document.getElementById('progress1'),
        2: document.getElementById('progress2')
    };

    // Initialize QR Scanner
    function initScanner() {
        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: {width: 250, height: 250} }
        );
        
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }

    function onScanSuccess(decodedText, decodedResult) {
        // Stop scanning
        html5QrcodeScanner.clear();
        
        // Save data
        qrCodeData = decodedText;
        document.getElementById('qr_code').value = qrCodeData;
        
        // Show success
        document.getElementById('qr-result').classList.remove('hidden');
        
        // Move to next step
        setTimeout(() => {
            goToStep(2);
            getLocation();
        }, 1000);
    }

    function onScanFailure(error) {
        // handle scan failure
    }

    // Geolocation
    function getLocation() {
        document.getElementById('location-loading').classList.remove('hidden');
        document.getElementById('location-status').innerText = "Mencari koordinat GPS...";
        document.getElementById('location-retry-btn').classList.add('hidden');
        document.getElementById('error-alert').classList.add('hidden');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            });
        } else {
            showError({ code: 0, message: "Geolocation is not supported by this browser." });
        }
    }

    function showPosition(position) {
        userLat = position.coords.latitude;
        userLng = position.coords.longitude;
        
        document.getElementById('latitude').value = userLat;
        document.getElementById('longitude').value = userLng;
        
        document.getElementById('location-status').innerText = "Lokasi ditemukan!";
        document.getElementById('location-details').innerText = `Lat: ${userLat.toFixed(6)}, Lng: ${userLng.toFixed(6)}`;
        document.getElementById('location-details').classList.remove('hidden');
        
        // Move to next step
        setTimeout(() => {
            goToStep(3);
            initCamera();
        }, 1000);
    }

    function showError(error) {
        document.getElementById('location-loading').classList.add('hidden');
        document.getElementById('location-retry-btn').classList.remove('hidden');
        
        let msg = "Terjadi kesalahan saat mengambil lokasi.";
        switch(error.code) {
            case error.PERMISSION_DENIED:
                msg = "User denied the request for Geolocation.";
                break;
            case error.POSITION_UNAVAILABLE:
                msg = "Location information is unavailable.";
                break;
            case error.TIMEOUT:
                msg = "The request to get user location timed out.";
                break;
            case error.UNKNOWN_ERROR:
                msg = "An unknown error occurred.";
                break;
        }
        document.getElementById('location-status').innerText = "Gagal mengambil lokasi";
        showErrorAlert(msg);
    }

    // Camera & Selfie
    async function initCamera() {
        const video = document.getElementById('camera-stream');
        
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: "user" }, 
                audio: false 
            });
            video.srcObject = stream;
        } catch (err) {
            console.error("Error accessing camera: ", err);
            showErrorAlert("Gagal mengakses kamera. Pastikan Anda memberikan izin akses kamera.");
        }
    }

    document.getElementById('take-photo-btn').addEventListener('click', function() {
        const video = document.getElementById('camera-stream');
        const canvas = document.getElementById('photo-canvas');
        const context = canvas.getContext('2d');
        
        // Set canvas dimensions to match video
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        // Draw video frame to canvas
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        
        // Convert to blob
        canvas.toBlob(function(blob) {
            photoBlob = blob;
            
            // UI Updates
            video.classList.add('hidden');
            canvas.classList.remove('hidden');
            document.getElementById('take-photo-btn').classList.add('hidden');
            document.getElementById('retake-photo-btn').classList.remove('hidden');
            document.getElementById('submit-btn').classList.remove('hidden');
        }, 'image/jpeg', 0.8);
    });

    document.getElementById('retake-photo-btn').addEventListener('click', function() {
        const video = document.getElementById('camera-stream');
        const canvas = document.getElementById('photo-canvas');
        
        video.classList.remove('hidden');
        canvas.classList.add('hidden');
        document.getElementById('take-photo-btn').classList.remove('hidden');
        document.getElementById('retake-photo-btn').classList.add('hidden');
        document.getElementById('submit-btn').classList.add('hidden');
        
        photoBlob = null;
    });

    // Form Submission
    document.getElementById('attendance-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!qrCodeData || !userLat || !userLng || !photoBlob) {
            showErrorAlert("Data tidak lengkap. Silahkan ulangi proses.");
            return;
        }
        
        const formData = new FormData();
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        formData.append('qr_code', qrCodeData);
        formData.append('latitude', userLat);
        formData.append('longitude', userLng);
        formData.append('photo', photoBlob, 'selfie_out.jpg');
        
        const submitBtn = document.getElementById('submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerText = "Mengirim...";
        
        fetch('{{ route("attendance.check-out.submit") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = '{{ route("dashboard") }}';
            } else {
                showErrorAlert(data.error || "Terjadi kesalahan.");
                submitBtn.disabled = false;
                submitBtn.innerText = "Kirim Absensi Pulang";
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorAlert("Terjadi kesalahan jaringan.");
            submitBtn.disabled = false;
            submitBtn.innerText = "Kirim Absensi Pulang";
        });
    });

    // Navigation Helper
    function goToStep(step) {
        // Hide current step
        steps[currentStep].classList.add('hidden');
        
        // Show next step
        steps[step].classList.remove('hidden');
        
        // Update indicators
        if (step > currentStep) {
            indicators[step].classList.add('bg-blue-600', 'text-white');
            indicators[step].classList.remove('bg-gray-200', 'text-gray-600');
            
            if (step === 2) progress[1].style.width = '100%';
            if (step === 3) progress[2].style.width = '100%';
        }
        
        currentStep = step;
    }

    function showErrorAlert(message) {
        const alert = document.getElementById('error-alert');
        document.getElementById('error-message').innerText = message;
        alert.classList.remove('hidden');
        
        // Scroll to top
        window.scrollTo(0, 0);
    }

    // Start
    initScanner();
</script>
@endpush
