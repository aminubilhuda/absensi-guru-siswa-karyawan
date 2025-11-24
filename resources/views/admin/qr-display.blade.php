@extends('layouts.app')

@section('header')
    QR Code Generator
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Controls -->
        <div class="md:col-span-1">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Generate QR Code</h3>
                
                <form action="{{ route('admin.qr-codes.show') }}" method="GET">
                    <div class="space-y-4">
                        <div>
                            <label for="location_id" class="block text-sm font-medium text-gray-700">Pilih Lokasi</label>
                            <select name="location_id" id="location_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700">Tipe Absensi</label>
                            <select name="type" id="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="check_in" {{ request('type') == 'check_in' ? 'selected' : '' }}>Check In (Masuk)</option>
                                <option value="check_out" {{ request('type') == 'check_out' ? 'selected' : '' }}>Check Out (Pulang)</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Tampilkan QR Code
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Display -->
        <div class="md:col-span-2">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center min-h-[400px]">
                @if(isset($qrCode) && isset($qrImage))
                    <div class="text-center">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">
                            QR Code {{ request('type') == 'check_in' ? 'Check In' : 'Check Out' }}
                        </h2>
                        <p class="text-gray-600 mb-6">{{ $qrCode->location->name }}</p>
                        
                        <div class="bg-white p-4 border-4 border-gray-800 rounded-lg inline-block mb-6">
                            <img src="data:image/svg+xml;base64,{{ $qrImage }}" alt="QR Code" class="w-64 h-64" id="qr-image">
                        </div>
                        
                        <div class="text-sm text-gray-500 mb-4">
                            Code: <span class="font-mono font-bold">{{ $qrCode->code }}</span>
                        </div>
                        
                        <div class="flex items-center justify-center space-x-2 text-sm text-gray-500 mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Auto-refresh setiap 5 menit</span>
                        </div>

                        <button type="button" onclick="refreshQrCode({{ $qrCode->id }})" class="bg-gray-800 text-white px-6 py-2 rounded-full hover:bg-gray-700 flex items-center mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Refresh Sekarang
                        </button>
                    </div>
                @else
                    <div class="text-center text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p>Silahkan pilih lokasi dan tipe absensi untuk menampilkan QR Code</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function refreshQrCode(id) {
        fetch(`/admin/qr-codes/${id}/refresh`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('qr-image').src = 'data:image/svg+xml;base64,' + data.qr_image;
                // Reload page to update code text if needed, or just update image
                location.reload(); 
            }
        });
    }

    // Auto refresh every 4 minutes 50 seconds (before 5 min expiry)
    @if(isset($qrCode))
        setInterval(() => {
            refreshQrCode({{ $qrCode->id }});
        }, 290000);
    @endif
</script>
@endpush
