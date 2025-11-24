@extends('layouts.app')

@section('header')
    Dashboard
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Status Hari Ini -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 col-span-1 md:col-span-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Status Absensi Hari Ini</h3>
            
            @if($todayAttendance)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <div class="text-sm text-green-600 font-medium">Check In</div>
                        <div class="text-2xl font-bold text-green-800">
                            {{ $todayAttendance->check_in_time ? $todayAttendance->check_in_time->format('H:i') : '-' }}
                        </div>
                        <div class="text-xs text-green-600 mt-1">
                            {{ $todayAttendance->location->name }}
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                        <div class="text-sm text-blue-600 font-medium">Check Out</div>
                        <div class="text-2xl font-bold text-blue-800">
                            {{ $todayAttendance->check_out_time ? $todayAttendance->check_out_time->format('H:i') : '-' }}
                        </div>
                        @if(!$todayAttendance->check_out_time)
                            <a href="{{ route('attendance.check-out') }}" class="text-xs text-blue-600 underline mt-1 block">
                                Lakukan Check Out
                            </a>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200 flex justify-between items-center">
                    <div>
                        <div class="text-yellow-800 font-medium">Anda belum melakukan absensi hari ini</div>
                        <div class="text-sm text-yellow-600 mt-1">Silahkan melakukan check-in untuk mencatat kehadiran.</div>
                    </div>
                    <a href="{{ route('attendance.check-in') }}" class="bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-700 transition-colors">
                        Check In Sekarang
                    </a>
                </div>
            @endif
        </div>

        <!-- Statistik Bulanan -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Bulan Ini</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Hadir</span>
                    <span class="font-bold text-green-600">{{ $monthlyStats['hadir'] }} hari</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Izin</span>
                    <span class="font-bold text-yellow-600">{{ $monthlyStats['izin'] }} hari</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Sakit</span>
                    <span class="font-bold text-blue-600">{{ $monthlyStats['sakit'] }} hari</span>
                </div>
            </div>
        </div>

        <!-- Riwayat Terakhir -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 col-span-1 md:col-span-2">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Riwayat 7 Hari Terakhir</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Masuk</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Pulang</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recentAttendance as $attendance)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $attendance->date->format('d M Y') }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500">
                                    {{ $attendance->check_in_time ? $attendance->check_in_time->format('H:i') : '-' }}
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-500">
                                    {{ $attendance->check_out_time ? $attendance->check_out_time->format('H:i') : '-' }}
                                </td>
                                <td class="px-4 py-2">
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
                                <td colspan="4" class="px-4 py-2 text-center text-sm text-gray-500">Belum ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
