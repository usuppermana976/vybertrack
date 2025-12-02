<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'VyberTrack') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'JetBrains Mono', monospace; }
        
        /* Background Grid */
        .bg-grid {
            background-size: 40px 40px;
            background-image: linear-gradient(to right, #1f2937 1px, transparent 1px),
                              linear-gradient(to bottom, #1f2937 1px, transparent 1px);
        }

        /* Fireflies Animation */
        .firefly {
            position: absolute; width: 4px; height: 4px; background-color: #22c55e;
            border-radius: 50%; box-shadow: 0 0 10px #22c55e, 0 0 20px #22c55e;
            opacity: 0; animation: fly linear infinite;
        }
        .firefly:nth-child(3n) { background-color: #3b82f6; box-shadow: 0 0 10px #3b82f6; }
        .firefly:nth-child(3n+1) { background-color: #a855f7; box-shadow: 0 0 10px #a855f7; }

        @keyframes fly {
            0% { transform: translate(0, 0) scale(1); opacity: 0; }
            10% { opacity: 1; }
            50% { opacity: 0.5; }
            90% { opacity: 1; }
            100% { transform: translate(var(--x), var(--y)) scale(0); opacity: 0; }
        }

        /* Pagination Hack */
        nav[role="navigation"] span, nav[role="navigation"] a {
            background-color: #111827 !important; border-color: #374151 !important; color: #9ca3af !important;
        }
        nav[role="navigation"] span[aria-current="page"] > span {
            background-color: #22c55e !important; color: black !important; font-weight: bold; border-color: #22c55e !important;
        }
        nav[role="navigation"] a:hover { background-color: #1f2937 !important; color: #22c55e !important; }
        @media (max-width: 640px) { nav[role="navigation"] div:first-child { display: none; } }
    </style>
</head>
<body class="antialiased bg-gray-950 text-gray-300 min-h-screen relative overflow-x-hidden selection:bg-green-500 selection:text-black">

    <div class="fixed inset-0 w-full h-full bg-grid opacity-[0.15] pointer-events-none z-0"></div>

    <div class="fixed inset-0 w-full h-full pointer-events-none z-0">
        <div class="firefly" style="top: 10%; left: 10%; --x: 100px; --y: 200px; animation-duration: 7s;"></div>
        <div class="firefly" style="top: 50%; left: 50%; --x: -200px; --y: -100px; animation-duration: 10s;"></div>
        <div class="firefly" style="top: 80%; left: 20%; --x: 300px; --y: -50px; animation-duration: 12s;"></div>
        <div class="firefly" style="top: 20%; left: 80%; --x: -100px; --y: 100px; animation-duration: 8s;"></div>
        <div class="firefly" style="top: 90%; left: 90%; --x: -50px; --y: -200px; animation-duration: 15s;"></div>
        <div class="firefly" style="top: 60%; left: 10%; --x: 200px; --y: -80px; animation-duration: 14s;"></div>
    </div>

    <nav class="relative z-50 w-full px-6 py-5 border-b border-gray-800 bg-gray-950/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-8">
                <a href="/dashboard" class="flex items-center gap-3 hover:opacity-80 transition group">
                    <span class="text-green-500 font-bold text-xl">~/vybertrack</span>
                    <span class="w-3 h-5 bg-green-500 animate-pulse"></span>
                </a>
                <div class="hidden md:flex gap-6 text-sm font-mono font-bold">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'text-white border-b-2 border-green-500' : 'text-gray-500 hover:text-white' }} transition py-1">Dashboard</a>
                    <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'text-white border-b-2 border-purple-500' : 'text-gray-500 hover:text-white' }} transition py-1">Data_Personil</a>
                </div>
            </div>
            <div class="flex items-center gap-6 text-sm font-bold">
                <span class="text-gray-500 hidden md:inline">user: <span class="text-white">{{ Auth::user()->name }}</span></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 transition flex items-center gap-2">exit()</button>
                </form>
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" class="fixed top-24 right-6 z-50 animate-bounce">
            <div class="bg-green-500/20 border border-green-500 text-green-400 px-6 py-4 rounded-xl shadow-lg flex items-center gap-3 backdrop-blur-md">
                <div class="bg-green-500 rounded-full p-1"><svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                <div><h4 class="font-bold text-sm">SUCCESS_EXECUTION</h4><p class="text-xs font-mono">{{ session('success') }}</p></div>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" class="fixed top-24 right-6 z-50 animate-pulse">
            <div class="bg-red-500/20 border border-red-500 text-red-400 px-6 py-4 rounded-xl shadow-lg flex items-center gap-3 backdrop-blur-md">
                <div class="bg-red-500 rounded-full p-1"><svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg></div>
                <div><h4 class="font-bold text-sm">SYSTEM_ERROR</h4><p class="text-xs font-mono">{{ session('error') }}</p></div>
            </div>
        </div>
    @endif

    <main class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20">
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-800 bg-gray-950 py-6 text-center text-xs text-gray-600">
        <span class="text-green-500">system</span>:<span class="text-blue-400">~</span>$ status ok | &copy; {{ date('Y') }} VyberTrack
    </footer>
</body>
</html>