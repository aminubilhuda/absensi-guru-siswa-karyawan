<div class="w-64 bg-gray-800 min-h-screen text-white flex flex-col">
    <div class="p-4 border-b border-gray-700">
        <h1 class="text-2xl font-bold">Absensi App</h1>
        <p class="text-sm text-gray-400">{{ Auth::user()->role }}</p>
    </div>

    <nav class="flex-1 p-4 space-y-2">
        <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
            Dashboard
        </a>
        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('profile.*') ? 'bg-gray-700' : '' }}">
            Profil Saya
        </a>

        @if(Auth::user()->role !== 'admin')
            <div class="pt-4 pb-2 text-xs text-gray-500 uppercase">Absensi</div>
            
            <a href="{{ route('attendance.check-in') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('attendance.check-in') ? 'bg-gray-700' : '' }}">
                Check In
            </a>
            <a href="{{ route('attendance.check-out') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('attendance.check-out') ? 'bg-gray-700' : '' }}">
                Check Out
            </a>
            <a href="{{ route('attendance.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('attendance.index') ? 'bg-gray-700' : '' }}">
                Riwayat Absensi
            </a>
            
            <div class="pt-4 pb-2 text-xs text-gray-500 uppercase">Perizinan</div>
            <a href="{{ route('leave-requests.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('leave-requests.*') ? 'bg-gray-700' : '' }}">
                Pengajuan Izin
            </a>
        @endif

        @if(Auth::user()->role === 'admin')
            <div class="pt-4 pb-2 text-xs text-gray-500 uppercase">Admin Menu</div>
            
            <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.users.*') ? 'bg-gray-700' : '' }}">
                Manage Users
            </a>
            <a href="{{ route('admin.locations.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.locations.*') ? 'bg-gray-700' : '' }}">
                Manage Locations
            </a>
            <a href="{{ route('admin.qr-codes.show') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.qr-codes.*') ? 'bg-gray-700' : '' }}">
                QR Code Generator
            </a>
            <a href="{{ route('admin.reports.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.reports.*') ? 'bg-gray-700' : '' }}">
                Laporan
            </a>
            <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.settings.*') ? 'bg-gray-700' : '' }}">
                Pengaturan
            </a>
            
            <div class="pt-4 pb-2 text-xs text-gray-500 uppercase">Approval</div>
            <a href="{{ route('leave-requests.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('leave-requests.*') ? 'bg-gray-700' : '' }}">
                Approval Izin
            </a>
        @endif

        @if(Auth::user()->role === 'guru' && Auth::user()->role !== 'admin')
            <div class="pt-4 pb-2 text-xs text-gray-500 uppercase">Guru Menu</div>
            <a href="{{ route('reports.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('reports.*') ? 'bg-gray-700' : '' }}">
                Laporan Siswa
            </a>
             <a href="{{ route('leave-requests.index') }}" class="block px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('leave-requests.*') ? 'bg-gray-700' : '' }}">
                Approval Izin Siswa
            </a>
        @endif
    </nav>
</div>
