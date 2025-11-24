@extends('layouts.app')

@section('header')
    Dashboard Admin
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <!-- Total Users -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-gray-500 text-sm font-medium uppercase">Total Users</div>
            <div class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</div>
        </div>

        <!-- Hadir Hari Ini -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-green-600 text-sm font-medium uppercase">Hadir Hari Ini</div>
            <div class="mt-2 text-3xl font-bold text-green-700">{{ $stats['total_hadir'] }}</div>
        </div>

        <!-- Izin/Sakit Hari Ini -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-yellow-600 text-sm font-medium uppercase">Izin/Sakit</div>
            <div class="mt-2 text-3xl font-bold text-yellow-700">{{ $stats['total_izin'] }}</div>
        </div>

        <!-- Alpha/Belum Absen -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-red-600 text-sm font-medium uppercase">Belum Absen</div>
            <div class="mt-2 text-3xl font-bold text-red-700">{{ $stats['total_alpha'] }}</div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Absensi Terbaru Hari Ini</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lokasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($recent_attendance as $attendance)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $attendance->user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $attendance->user->nip_nis }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    {{ ucfirst($attendance->user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $attendance->location->name }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $attendance->status === 'hadir' ? 'bg-green-100 text-green-800' : 
                                       ($attendance->status === 'izin' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($attendance->status === 'sakit' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')) }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">Belum ada data absensi hari ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
