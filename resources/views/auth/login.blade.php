@extends('layouts.guest')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-semibold text-base text-gray-700 mb-2">
                Email
            </label>
            <input 
                id="email" 
                class="block w-full px-4 py-4 text-lg rounded-xl border-2 border-gray-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition duration-200" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                placeholder="nama@email.com"
                required 
                autofocus 
            />
            @error('email')
                <p class="text-red-600 text-sm mt-2 flex items-center gap-1">
                    <span>⚠️</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block font-semibold text-base text-gray-700 mb-2">
                Password
            </label>
            <input 
                id="password" 
                class="block w-full px-4 py-4 text-lg rounded-xl border-2 border-gray-300 focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition duration-200" 
                type="password" 
                name="password" 
                placeholder="Masukkan password"
                required 
                autocomplete="current-password" 
            />
            @error('password')
                <p class="text-red-600 text-sm mt-2 flex items-center gap-1">
                    <span>⚠️</span>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input 
                id="remember_me" 
                type="checkbox" 
                class="w-5 h-5 rounded border-gray-300 text-purple-600 focus:ring-purple-500 focus:ring-2" 
                name="remember"
            >
            <label for="remember_me" class="ml-3 text-base text-gray-700 cursor-pointer select-none">
                Ingat Saya
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button 
                type="submit" 
                class="w-full py-4 px-6 text-lg font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl hover:from-purple-700 hover:to-indigo-700 focus:outline-none focus:ring-4 focus:ring-purple-300 transform hover:scale-[1.02] transition duration-200 shadow-lg"
            >
                Masuk
            </button>
        </div>

        <!-- Demo Credentials -->
        <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-lg">
            <p class="text-sm font-semibold text-blue-800 mb-2">Demo Credentials:</p>
            <div class="text-sm text-blue-700 space-y-1">
                <p><strong>Admin:</strong> admin@absensi.com / password</p>
                <p><strong>Guru:</strong> guru@absensi.com / password</p>
                <p><strong>Siswa:</strong> aminu@absensi.com / password</p>
            </div>
        </div>
    </form>
@endsection
