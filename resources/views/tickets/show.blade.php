<x-hacker-layout>

    <div class="max-w-6xl mx-auto mb-8 flex flex-col md:flex-row items-center justify-between px-4 gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full border border-blue-500/30 bg-blue-900/10 text-blue-400 text-xs font-bold mb-3">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                READ_ONLY_MODE
            </div>
            <h1 class="text-3xl font-black text-white tracking-tight">
                <span class="text-gray-600">./</span>DETAIL_TIKET <span class="text-blue-500">#{{ $ticket->id }}</span>
            </h1>
        </div>
        
        <div class="flex gap-4">
            <a href="{{ route('tickets.exportOne', $ticket->id) }}" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-white font-mono text-sm font-bold rounded-lg border border-gray-600 transition flex items-center gap-2 shadow-lg hover:-translate-y-1 transform">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                CETAK PDF
            </a>

            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-gray-400 hover:text-white font-mono text-sm border-b border-transparent hover:border-blue-500 transition flex items-center">
                < Kembali
            </a>
        </div>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 pb-20">
        
        <div class="lg:col-span-2 space-y-8">
            
            <div class="bg-[#1e293b]/50 backdrop-blur-md border border-gray-700 rounded-3xl p-8 relative overflow-hidden shadow-2xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl -mr-10 -mt-10 pointer-events-none"></div>
                <h2 class="text-2xl font-bold text-white mb-2 tracking-tight">{{ $ticket->title }}</h2>
                <div class="h-1 w-20 bg-blue-500 rounded-full mb-6"></div>
                <div class="prose prose-invert max-w-none text-gray-300 font-mono text-sm leading-relaxed whitespace-pre-wrap border-l-2 border-gray-700 pl-4">
{{ $ticket->description }}
                </div>
            </div>

            <div class="bg-[#1e293b]/50 backdrop-blur-md border border-gray-700 rounded-3xl p-8 shadow-xl">
                <h3 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    EVIDENCE_FILE_01.JPG
                </h3>
                @if($ticket->image)
                    <div class="rounded-xl overflow-hidden border border-gray-700 relative group">
                        <img src="{{ asset($ticket->image) }}" class="w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    </div>
                @else
                    <div class="h-32 border-2 border-dashed border-gray-700 rounded-xl flex flex-col items-center justify-center text-gray-600 font-mono text-xs bg-black/20">
                        <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                        [DATA CORRUPTED / NO IMAGE]
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            
            @if($ticket->admin_note)
            <div class="bg-red-900/20 border border-red-500 rounded-3xl p-6 relative overflow-hidden animate-pulse">
                <div class="absolute -right-2 -top-2 text-red-500 opacity-20">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </div>
                <h3 class="text-red-400 font-bold text-sm uppercase tracking-widest mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Pesan Supervisor
                </h3>
                <p class="text-white font-mono text-sm border-l-2 border-red-500 pl-3">
                    "{{ $ticket->admin_note }}"
                </p>
            </div>
            @endif

            <div class="bg-[#1e293b]/80 border border-gray-700 rounded-3xl p-6 shadow-lg">
                <h3 class="text-[10px] font-bold text-gray-500 uppercase mb-4 tracking-widest">PARAMETER SISTEM</h3>
                <div class="space-y-6">
                    <div>
                        <span class="text-xs text-gray-400 block mb-2 font-mono">CURRENT_STATUS</span>
                        @if($ticket->status == 'open')
                            <div class="flex items-center gap-3 px-4 py-2 bg-red-500/10 border border-red-500/30 rounded-lg"><span class="relative flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span></span><span class="text-red-400 font-bold text-sm tracking-wider">OPEN</span></div>
                        @elseif($ticket->status == 'development')
                            <div class="flex items-center gap-3 px-4 py-2 bg-yellow-500/10 border border-yellow-500/30 rounded-lg"><span class="h-3 w-3 rounded-full bg-yellow-500"></span><span class="text-yellow-400 font-bold text-sm tracking-wider">DISETUJUI</span></div>
                        @elseif($ticket->status == 'rejected')
                            <div class="flex items-center gap-3 px-4 py-2 bg-red-500/10 border border-red-500/30 rounded-lg"><span class="h-3 w-3 rounded-full bg-red-500"></span><span class="text-red-400 font-bold text-sm tracking-wider">DITOLAK</span></div>
                        @elseif($ticket->status == 'resolved')
                            <div class="flex items-center gap-3 px-4 py-2 bg-green-500/10 border border-green-500/30 rounded-lg"><span class="h-3 w-3 rounded-full bg-green-500"></span><span class="text-green-400 font-bold text-sm tracking-wider">SELESAI</span></div>
                        @else
                            <div class="flex items-center gap-3 px-4 py-2 bg-gray-700/50 border border-gray-600 rounded-lg"><span class="h-3 w-3 rounded-full bg-gray-500"></span><span class="text-gray-300 font-bold text-sm tracking-wider">CLOSED</span></div>
                        @endif
                    </div>

                    <div>
                        <span class="text-xs text-gray-400 block mb-2 font-mono">URGENCY_LEVEL</span>
                        <div class="w-full bg-gray-900 rounded-full h-2 mb-2 overflow-hidden">
                            @php
                                $width = match($ticket->priority) { 'low' => '25%', 'medium' => '50%', 'high' => '75%', 'critical' => '100%' };
                                $color = match($ticket->priority) { 'low' => 'bg-gray-500', 'medium' => 'bg-blue-500', 'high' => 'bg-orange-500', 'critical' => 'bg-red-500' };
                            @endphp
                            <div class="{{ $color }} h-full rounded-full" style="width: {{ $width }}"></div>
                        </div>
                        <span class="text-sm font-mono text-white uppercase">{{ $ticket->priority }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-[#1e293b]/80 border border-gray-700 rounded-3xl p-6 shadow-lg">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg">
                        {{ substr($ticket->user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 font-mono mb-1">REPORTED_BY</p>
                        <p class="text-white font-bold text-sm">{{ $ticket->user->name }}</p>
                        <p class="text-xs text-gray-500 font-mono mt-1">{{ $ticket->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-black/40 border border-gray-800 rounded-3xl p-6 space-y-3">
                @if(auth()->id() == 1 || auth()->id() == $ticket->user_id)
                    <a href="{{ route('tickets.edit', $ticket->id) }}" class="block w-full py-3 text-center bg-yellow-600 hover:bg-yellow-500 text-black font-bold rounded-xl transition shadow-lg shadow-yellow-900/20 hover:-translate-y-1">EDIT DATA ✎</a>
                    <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" onsubmit="return confirm('Hapus permanen?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="block w-full py-3 text-center bg-transparent border border-red-900 text-red-500 hover:bg-red-900/20 hover:border-red-500 font-bold rounded-xl transition hover:-translate-y-1">DELETE DATA 🗑</button>
                    </form>
                @else
                    <button disabled class="block w-full py-3 text-center bg-gray-800 text-gray-500 font-bold rounded-xl cursor-not-allowed">🔒 AKSES TERKUNCI</button>
                @endif
            </div>

        </div>
    </div>

</x-hacker-layout>