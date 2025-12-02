<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VyberTrack - Edisi Developer</title>
    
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

        /* Animasi Kursor */
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }
        .cursor-blink {
            animation: blink 1s step-end infinite;
        }

        /* Pop Up Animation */
        @keyframes popup {
            0% { transform: scale(0.9); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-popup {
            animation: popup 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>
<body class="antialiased bg-gray-950 text-gray-300 min-h-screen relative overflow-x-hidden selection:bg-green-500 selection:text-black">

    <div class="fixed inset-0 w-full h-full bg-grid opacity-[0.15] pointer-events-none z-0"></div>

    <nav class="relative z-50 w-full px-6 py-5 border-b border-gray-800 bg-gray-950/80 backdrop-blur-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="text-green-500 font-bold text-xl">~/vybertrack</span>
                <span class="w-3 h-5 bg-green-500 cursor-blink"></span>
            </div>

            @if (Route::has('login'))
                <div class="flex items-center gap-4 text-sm font-bold">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-white hover:text-green-400 transition">./dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition">masuk.sh</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2 bg-green-600 hover:bg-green-500 text-black rounded transition shadow-[0_0_15px_rgba(34,197,94,0.4)]">
                                sudo daftar
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <main class="relative z-10 max-w-7xl mx-auto px-6 mt-12 md:mt-20 flex flex-col md:flex-row items-center gap-12 mb-20">
        
        <div class="w-full md:w-1/2 text-left space-y-6">
            <div class="inline-block px-3 py-1 rounded border border-green-500/30 bg-green-900/10 text-green-400 text-xs font-bold mb-2">
                VERSI 1.0.0 STABIL
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold text-white leading-tight">
                <span class="text-blue-400">class</span> <span class="text-yellow-400">PelacakBug</span> <br>
                <span class="text-purple-400">extends</span> <span class="text-white">Sukses</span>
            </h1>

            <p class="text-lg text-gray-400 leading-relaxed border-l-4 border-gray-700 pl-4">
                <span class="text-gray-500">// Deskripsi Sistem</span> <br>
                Platform manajemen tiket open-source untuk tim developer yang butuh kecepatan. 
                Optimalkan alur kerja debugging Anda sekarang.
            </p>

            <div class="flex flex-wrap gap-4 pt-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-white text-black font-bold rounded hover:bg-gray-200 transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Eksekusi App
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-6 py-3 bg-blue-600 text-white font-bold rounded hover:bg-blue-500 transition shadow-lg shadow-blue-900/50">
                        Mulai Proyek
                    </a>
                    <a href="#code" class="px-6 py-3 border border-gray-600 text-gray-300 font-bold rounded hover:border-gray-400 hover:text-white transition">
                        Lihat Source
                    </a>
                @endauth
            </div>
        </div>

        <div class="w-full md:w-1/2 animate-popup animate-float">
            <div class="rounded-xl overflow-hidden bg-[#1e1e1e] border border-gray-700 shadow-2xl shadow-black/50">
                <div class="bg-[#252526] px-4 py-2 flex items-center gap-2 border-b border-gray-700">
                    <div class="flex gap-1.5">
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                    </div>
                    <span class="ml-4 text-xs text-gray-400 font-sans">TicketController.php — VyberTrack</span>
                </div>

                <div class="p-6 text-sm overflow-x-auto">
                    <pre class="text-gray-300">
<span class="text-blue-400">public function</span> <span class="text-yellow-300">simpan</span>(<span class="text-green-400">Request</span> <span class="text-blue-300">$request</span>)
{
    <span class="text-gray-500">// Validasi Input Data</span>
    <span class="text-blue-300">$validasi</span> = <span class="text-blue-300">$request</span>-><span class="text-yellow-300">validate</span>([
        <span class="text-green-300">'judul'</span>  => <span class="text-green-300">'required|max:255'</span>,
        <span class="text-green-300">'status'</span> => <span class="text-green-300">'required'</span>,
    ]);

    <span class="text-gray-500">// Buat Tiket Baru</span>
    <span class="text-blue-300">$tiket</span> = <span class="text-green-400">Ticket</span>::<span class="text-yellow-300">create</span>([
        <span class="text-green-300">'user_id'</span> => <span class="text-blue-400">auth</span>()-><span class="text-yellow-300">id</span>(),
        <span class="text-green-300">'title'</span>   => <span class="text-blue-300">$request</span>->judul,
        <span class="text-green-300">'status'</span>  => <span class="text-green-300">'open'</span>
    ]);

    <span class="text-purple-400">return</span> <span class="text-yellow-300">redirect</span>()-><span class="text-yellow-300">route</span>(<span class="text-green-300">'dashboard'</span>);
}
<span class="animate-pulse text-green-500">|</span></pre>
                </div>
            </div>
            
            <div class="absolute -bottom-6 -right-6 bg-gray-800 border border-gray-600 p-4 rounded-lg shadow-xl flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                <div class="text-xs">
                    <div class="text-gray-400">Status Server</div>
                    <div class="text-white font-bold">127.0.0.1:8000 Berjalan</div>
                </div>
            </div>
        </div>

    </main>

    <section id="code" class="max-w-7xl mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <div class="p-6 bg-gray-900 border border-gray-800 rounded hover:border-blue-500 transition group">
                <div class="text-blue-400 mb-2 text-sm">function <span class="text-yellow-300">dataAman</span>() {</div>
                <p class="text-gray-400 text-sm pl-4 border-l-2 border-gray-800 group-hover:border-blue-500 transition mb-2">
                    Enkripsi kata sandi end-to-end menggunakan standar industri bcrypt yang aman.
                </p>
                <div class="text-blue-400 text-sm">}</div>
            </div>

            <div class="p-6 bg-gray-900 border border-gray-800 rounded hover:border-green-500 transition group">
                <div class="text-green-400 mb-2 text-sm">function <span class="text-yellow-300">lacakCepat</span>() {</div>
                <p class="text-gray-400 text-sm pl-4 border-l-2 border-gray-800 group-hover:border-green-500 transition mb-2">
                    Monitoring status bug secara real-time tanpa perlu loading halaman berulang.
                </p>
                <div class="text-green-400 text-sm">}</div>
            </div>

            <div class="p-6 bg-gray-900 border border-gray-800 rounded hover:border-purple-500 transition group">
                <div class="text-purple-400 mb-2 text-sm">function <span class="text-yellow-300">laporanOtomatis</span>() {</div>
                <p class="text-gray-400 text-sm pl-4 border-l-2 border-gray-800 group-hover:border-purple-500 transition mb-2">
                    Generate laporan PDF siap cetak untuk dokumentasi proyek sekolah/kantor.
                </p>
                <div class="text-purple-400 text-sm">}</div>
            </div>

        </div>
    </section>

    <footer class="border-t border-gray-800 bg-gray-950 py-8">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-gray-500 text-sm">
                <span class="text-green-500">root@vybertrack</span>:<span class="text-blue-400">~</span>$ echo "Hak Cipta &copy; {{ date('Y') }} Yusup Permana"
            </p>
            <div class="mt-2 flex justify-center items-center gap-2 text-xs text-gray-600">
                <span>Dibuat dengan Laravel v{{ Illuminate\Foundation\Application::VERSION }}</span>
                <span>•</span>
                <span>PHP v{{ PHP_VERSION }}</span>
                <span>•</span>
                <span class="flex items-center gap-1">Karya <span class="text-red-500 animate-pulse">❤️</span> Anak Bangsa</span>
            </div>
        </div>
    </footer>

</body>
</html>