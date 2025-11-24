<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sistem Absensi') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0f172a;
            color: #ffffff;
        }
        
        /* Animated Background */
        .bg-gradient-animate {
            background: linear-gradient(-45deg, #0f172a, #1e1b4b, #312e81, #0f172a);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        
        .glass-card:hover {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transform: translateY(-5px);
            box-shadow: 0 15px 40px 0 rgba(0, 0, 0, 0.5);
        }

        /* Text Gradient */
        .text-gradient {
            background: linear-gradient(to right, #60a5fa, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Floating Animation */
        .float-slow { animation: float 8s ease-in-out infinite; }
        .float-medium { animation: float 6s ease-in-out infinite; }
        .float-fast { animation: float 4s ease-in-out infinite; }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        /* Glow Effect */
        .glow-point {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            z-index: -1;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col relative overflow-hidden bg-gradient-animate">

    <!-- Ambient Glows -->
    <div class="glow-point bg-blue-600 w-96 h-96 top-0 left-0 animate-pulse"></div>
    <div class="glow-point bg-purple-600 w-96 h-96 bottom-0 right-0 animate-pulse" style="animation-delay: 2s;"></div>
    <div class="glow-point bg-pink-600 w-64 h-64 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 opacity-20"></div>

    <!-- Navbar -->
    <nav class="w-full py-6 px-8 flex justify-between items-center z-10">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center shadow-lg shadow-blue-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span class="text-xl font-bold tracking-tight">Absensi<span class="text-blue-400">Pintar</span></span>
        </div>
        <div class="text-sm text-slate-400 font-medium">
            {{ Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center px-4 relative z-10">
        <div class="max-w-5xl w-full">
            
            <!-- Hero Text -->
            <div class="text-center mb-16 space-y-4">
                <div class="inline-block px-4 py-1.5 rounded-full border border-slate-700 bg-slate-800/50 backdrop-blur-sm text-xs font-medium text-slate-300 mb-4 tracking-wide uppercase">
                    Sistem Manajemen Kehadiran Terpadu
                </div>
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight leading-tight">
                    Absensi Masa Depan <br>
                    <span class="text-gradient">Cepat, Aman, Akurat</span>
                </h1>
                <p class="text-lg md:text-xl text-slate-400 max-w-2xl mx-auto leading-relaxed">
                    Platform absensi modern dengan teknologi pengenalan wajah berbasis AI dan validasi lokasi real-time.
                </p>
            </div>

            <!-- Action Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10">
                
                <!-- Kiosk Mode Card -->
                <a href="{{ route('kiosk') }}" class="group relative block">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-500"></div>
                    <div class="relative glass-card rounded-2xl p-8 h-full flex flex-col transition-all duration-300">
                        <div class="flex items-start justify-between mb-8">
                            <div class="p-3 bg-blue-500/10 rounded-xl border border-blue-500/20 group-hover:bg-blue-500/20 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-xs font-semibold text-blue-300">
                                Tanpa Login
                            </span>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-blue-300 transition-colors">Kiosk Mode</h3>
                        <p class="text-slate-400 mb-8 flex-grow">
                            Mode cepat untuk perangkat bersama. Scan wajah Anda untuk check-in otomatis dalam hitungan detik.
                        </p>
                        
                        <div class="flex items-center text-blue-400 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                            Mulai Absensi
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </a>

                <!-- Admin Login Card -->
                <a href="{{ route('login') }}" class="group relative block">
                    <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-500"></div>
                    <div class="relative glass-card rounded-2xl p-8 h-full flex flex-col transition-all duration-300">
                        <div class="flex items-start justify-between mb-8">
                            <div class="p-3 bg-purple-500/10 rounded-xl border border-purple-500/20 group-hover:bg-purple-500/20 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-xs font-semibold text-purple-300">
                                Admin & Guru
                            </span>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-purple-300 transition-colors">Dashboard Login</h3>
                        <p class="text-slate-400 mb-8 flex-grow">
                            Akses panel admin untuk mengelola data siswa, guru, laporan kehadiran, dan pengaturan sistem.
                        </p>
                        
                        <div class="flex items-center text-purple-400 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                            Masuk Dashboard
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </a>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full py-6 text-center relative z-10">
        <p class="text-slate-500 text-sm">
            &copy; {{ date('Y') }} Sistem Absensi Pintar. Built with Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
        </p>
    </footer>

</body>
</html>
