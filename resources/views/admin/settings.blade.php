@extends('layouts.app')

@section('header')
    Pengaturan Sistem
@endsection

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    
                    <div class="space-y-6">
                        <div class="border-b pb-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Waktu Check In</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="check_in_start_time" class="block text-sm font-medium text-gray-700">Waktu Mulai</label>
                                    <input type="time" name="check_in_start_time" id="check_in_start_time" value="{{ $settings['check_in_start'] }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                </div>
                                <div>
                                    <label for="check_in_end_time" class="block text-sm font-medium text-gray-700">Waktu Selesai</label>
                                    <input type="time" name="check_in_end_time" id="check_in_end_time" value="{{ $settings['check_in_end'] }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Rentang waktu di mana pengguna diizinkan untuk melakukan check-in.</p>
                        </div>

                        <div class="border-b pb-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Waktu Check Out</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="check_out_start_time" class="block text-sm font-medium text-gray-700">Waktu Mulai</label>
                                    <input type="time" name="check_out_start_time" id="check_out_start_time" value="{{ $settings['check_out_start'] }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                </div>
                                <div>
                                    <label for="check_out_end_time" class="block text-sm font-medium text-gray-700">Waktu Selesai</label>
                                    <input type="time" name="check_out_end_time" id="check_out_end_time" value="{{ $settings['check_out_end'] }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Rentang waktu di mana pengguna diizinkan untuk melakukan check-out.</p>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Validasi Lokasi</h3>
                            <div>
                                <label for="default_location_radius" class="block text-sm font-medium text-gray-700">Radius Default (meter)</label>
                                <input type="number" name="default_location_radius" id="default_location_radius" value="{{ $defaultRadius }}" min="1" max="1000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <p class="text-xs text-gray-500 mt-2">Jarak maksimal yang diizinkan dari titik lokasi absensi.</p>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
