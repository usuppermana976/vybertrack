<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'VyberTrack') }}</title>

        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'JetBrains Mono', monospace; }
            
            /* Grid Background */
            .bg-grid {
                background-size: 40px 40px;
                background-image: linear-gradient(to right, #374151 1px, transparent 1px),
                                  linear-gradient(to bottom, #374151 1px, transparent 1px);
            }

            /* Input Style Override */
            input {
                background-color: #111827 !important; /* gray-900 */
                border-color: #374151 !important; /* gray-700 */
                color: #22c55e !important; /* green-500 */
            }
            input:focus {
                border-color: #22c55e !important;
                box-shadow: 0 0 0 1px #22c55e !important;
            }
        </style>
    </head>
    <body class="font-mono text-gray-300 antialiased">
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-950 relative overflow-hidden">
            <div class="fixed inset-0 w-full h-full bg-grid opacity-[0.1] pointer-events-none"></div>

            <div class="mb-6 z-10 text-center">
                <a href="/" class="flex flex-col items-center gap-2 group">
                    <div class="text-3xl font-bold text-green-500 tracking-tighter group-hover:text-green-400 transition">
                        ~/vybertrack
                    </div>
                    <div class="text-xs text-gray-500">:: auth_system ::</div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-[#1e1e1e] border border-gray-700 shadow-[0_0_50px_rgba(0,0,0,0.5)] overflow-hidden sm:rounded-lg z-10 relative">
                
                <div class="absolute top-4 left-4 flex gap-2">
                    <div class="w-3 h-3 rounded-full bg-red-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500/50"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500/50"></div>
                </div>

                <div class="mt-4">
                    {{ $slot }}
                </div>

            </div>

            <div class="mt-8 text-xs text-gray-600 z-10">
                &copy; {{ date('Y') }} VyberTrack Security Layer
            </div>
        </div>
    </body>
</html>