<x-hacker-layout>
    
    <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
        <div>
            <div class="inline-block px-3 py-1 rounded border border-blue-500/30 bg-blue-900/10 text-blue-400 text-xs font-bold mb-2">
                SYSTEM DASHBOARD
            </div>
            <h1 class="text-3xl font-bold text-white">
                <span class="text-gray-600">./</span>monitor_aktivitas
            </h1>
        </div>
        
        <div class="flex gap-3">
            {{-- LOGIC TOMBOL HEADER --}}
            @if(auth()->id() !== 1) 
                {{-- KHUSUS KARYAWAN: Tombol Buat Laporan --}}
                <a href="{{ route('tickets.create') }}" class="px-5 py-2.5 bg-green-600 hover:bg-green-500 text-black font-bold rounded transition shadow-lg flex items-center gap-2 hover:-translate-y-1 transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Buat_Laporan_Baru</span>
                </a>
            @else
                {{-- KHUSUS ADMIN: Tombol Download & Badge --}}
                <a href="{{ route('tickets.export') }}" target="_blank" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-lg shadow-lg flex items-center gap-2 transition transform hover:-translate-y-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Export_All_Data.pdf</span>
                </a>

                <div class="px-4 py-2 bg-purple-900/30 border border-purple-500 text-purple-300 rounded-lg text-xs font-mono font-bold shadow-lg flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></span>
                    SUPERVISOR MODE
                </div>
            @endif
        </div>
    </div>

    {{-- KARTU STATISTIK (Otomatis menyesuaikan Admin/User) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="p-6 bg-[#1e1e1e]/80 border border-gray-700 rounded-xl hover:border-blue-500/50 transition duration-300">
            <div class="text-blue-400 text-xs mb-1 font-mono uppercase tracking-wider">
                var <span class="text-yellow-300">{{ $stats['label'] }}_ALL</span> =
            </div>
            <div class="flex items-baseline gap-2">
                <div class="text-4xl font-bold text-white">{{ $stats['total'] }};</div>
                <div class="text-xs text-gray-500 font-mono">records</div>
            </div>
        </div>

        <div class="p-6 bg-[#1e1e1e]/80 border border-gray-700 rounded-xl hover:border-red-500/50 transition duration-300">
            <div class="text-red-400 text-xs mb-1 font-mono uppercase tracking-wider">
                var <span class="text-yellow-300">{{ $stats['label'] }}_PENDING</span> =
            </div>
            <div class="flex items-baseline gap-2">
                <div class="text-4xl font-bold text-white">{{ $stats['pending'] }};</div>
                <div class="text-xs text-gray-500 font-mono">waiting</div>
            </div>
        </div>

        <div class="p-6 bg-[#1e1e1e]/80 border border-gray-700 rounded-xl hover:border-green-500/50 transition duration-300">
            <div class="text-green-400 text-xs mb-1 font-mono uppercase tracking-wider">
                var <span class="text-yellow-300">{{ $stats['label'] }}_DONE</span> =
            </div>
            <div class="flex items-baseline gap-2">
                <div class="text-4xl font-bold text-white">{{ $stats['completed'] }};</div>
                <div class="text-xs text-gray-500 font-mono">completed</div>
            </div>
        </div>
    </div>

    <div class="rounded-xl overflow-hidden bg-[#1e1e1e]/90 backdrop-blur-md border border-gray-700 shadow-2xl relative">
        <div class="bg-[#252526] px-4 py-2 flex items-center gap-2 border-b border-gray-700">
            <div class="flex gap-1.5"><div class="w-3 h-3 rounded-full bg-red-500"></div><div class="w-3 h-3 rounded-full bg-yellow-500"></div><div class="w-3 h-3 rounded-full bg-green-500"></div></div>
            <span class="ml-4 text-xs text-gray-400 font-mono">database_log.json — Read Only</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-black/20 text-gray-500 uppercase text-xs border-b border-gray-800 font-mono">
                    <tr>
                        <th class="px-6 py-4 font-normal">ID</th>
                        <th class="px-6 py-4 font-normal">Judul Isu</th>
                        <th class="px-6 py-4 font-normal text-center">Status ACC</th>
                        <th class="px-6 py-4 font-normal text-center">Pesan Supervisor</th>
                        <th class="px-6 py-4 font-normal text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($tickets as $ticket)
                    <tr class="hover:bg-white/5 transition group">
                        
                        <td class="px-6 py-4 text-blue-400 font-mono">#{{ $ticket->id }}</td>
                        
                        <td class="px-6 py-4 text-gray-200 font-bold">
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="hover:text-green-400 hover:underline decoration-green-500 underline-offset-4 transition">
                                "{{ Str::limit($ticket->title, 25) }}"
                            </a>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="text-[10px] text-yellow-600 font-mono">{{ $ticket->user->name }}</span>
                                @if($ticket->priority == 'critical') <span class="text-[10px] text-red-500 border border-red-500 px-1 rounded">CRITICAL</span> @endif
                            </div>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            @if($ticket->status == 'open') <span class="px-2 py-1 bg-gray-800 text-gray-400 border border-gray-600 rounded text-[10px] font-bold">MENUNGGU</span>
                            @elseif($ticket->status == 'development') <span class="px-2 py-1 bg-yellow-900/30 text-yellow-400 border border-yellow-500 rounded text-[10px] font-bold">✅ DISETUJUI</span>
                            @elseif($ticket->status == 'rejected') <span class="px-2 py-1 bg-red-900/30 text-red-400 border border-red-500 rounded text-[10px] font-bold">❌ DITOLAK</span>
                            @elseif($ticket->status == 'resolved') <span class="px-2 py-1 bg-green-900/30 text-green-400 border border-green-500 rounded text-[10px] font-bold">SELESAI</span>
                            @else <span class="text-gray-500 text-[10px]">CLOSED</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-center">
                            @if($ticket->admin_note)
                                <div class="relative group/note inline-block">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-red-500/20 text-red-400 border border-red-500 animate-pulse cursor-help">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    </div>
                                    <div class="absolute bottom-full mb-2 left-1/2 transform -translate-x-1/2 w-64 p-3 bg-red-900 border border-red-500 text-white text-xs rounded-lg shadow-xl opacity-0 group-hover/note:opacity-100 transition pointer-events-none z-50 text-left">
                                        <span class="font-bold block mb-1 text-red-300">PESAN ADMIN:</span>
                                        "{{ $ticket->admin_note }}"
                                    </div>
                                </div>
                            @else
                                <span class="text-gray-700 text-xs">--</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-right flex justify-end gap-2">
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="p-2 bg-blue-500/10 text-blue-500 border border-blue-500/50 rounded-lg hover:bg-blue-500 hover:text-black transition" title="Lihat Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></a>

                            @if(auth()->id() == 1)
                                {{-- Tombol ACC / Status (Ungu) --}}
                                <button onclick="openStatusModal('{{ $ticket->id }}', '{{ $ticket->status }}')" class="p-2 bg-purple-500/10 text-purple-400 border border-purple-500/50 rounded-lg hover:bg-purple-500 hover:text-black transition" title="Ubah Status (ACC)"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></button>
                                
                                {{-- Tombol Peringatan / Note (Oranye/Merah) --}}
                                <button onclick="openWarningModal('{{ $ticket->id }}', `{{ $ticket->admin_note }}`)" class="p-2 bg-red-500/10 text-red-400 border border-red-500/50 rounded-lg hover:bg-red-500 hover:text-black transition" title="Kirim Peringatan"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg></button>
                                
                                {{-- Tombol Hapus (Abu/Merah) --}}
                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" onsubmit="return confirm('Hapus permanen?');" class="inline">@csrf @method('DELETE')<button class="p-2 bg-gray-800 text-gray-500 border border-gray-600 rounded-lg hover:bg-red-600 hover:text-white transition" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></form>
                            @endif

                            @if(auth()->id() == $ticket->user_id && auth()->id() != 1)
                                <a href="{{ route('tickets.edit', $ticket->id) }}" class="p-2 bg-yellow-500/10 text-yellow-500 border border-yellow-500/50 rounded-lg hover:bg-yellow-500 hover:text-black transition" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg></a>
                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" onsubmit="return confirm('Hapus permanen?');" class="inline">@csrf @method('DELETE')<button class="p-2 bg-red-500/10 text-red-500 border border-red-500/50 rounded-lg hover:bg-red-500 hover:text-black transition" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-800 bg-[#252526]">{{ $tickets->links() }}</div>
    </div>

    <div id="statusModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeStatusModal()"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full max-w-sm">
            <div class="bg-[#1e1e1e] border border-purple-500 rounded-2xl shadow-[0_0_50px_rgba(168,85,247,0.5)] p-6">
                <h3 class="text-xl font-bold text-white mb-4">Update Status</h3>
                <form id="statusForm" method="POST" action="">
                    @csrf @method('PUT')
                    <div class="mb-6">
                        <select name="status" id="modalStatusInput" class="w-full bg-[#0f172a] border border-purple-500/50 text-white rounded-lg p-3 cursor-pointer">
                            <option value="open">⏳ PENDING</option>
                            <option value="development">✅ ACC / PROSES</option>
                            <option value="rejected">❌ TOLAK</option>
                            <option value="resolved">🎉 SELESAI</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeStatusModal()" class="px-4 py-2 bg-gray-700 text-white rounded-lg">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-500">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="warningModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeWarningModal()"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full max-w-lg">
            <div class="bg-[#1e1e1e] border border-red-500 rounded-2xl shadow-[0_0_50px_rgba(239,68,68,0.5)] p-6">
                <h3 class="text-xl font-bold text-red-400 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Kirim Peringatan
                </h3>
                <form id="warningForm" method="POST" action="">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <textarea name="admin_note" id="modalWarningInput" rows="4" class="w-full bg-[#0f172a] border border-red-500/50 text-red-300 rounded-lg p-3 font-mono focus:ring-1 focus:ring-red-500 outline-none" placeholder="Tulis pesan peringatan..."></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeWarningModal()" class="px-4 py-2 bg-gray-700 text-white rounded-lg">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-500">Kirim Pesan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Logic Modal Status
        function openStatusModal(id, status) {
            document.getElementById('statusForm').action = "/tickets/" + id;
            document.getElementById('modalStatusInput').value = status;
            document.getElementById('statusModal').classList.remove('hidden');
        }
        function closeStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }

        // Logic Modal Warning
        function openWarningModal(id, note) {
            document.getElementById('warningForm').action = "/tickets/" + id;
            document.getElementById('modalWarningInput').value = note && note !== 'null' ? note : '';
            document.getElementById('warningModal').classList.remove('hidden');
        }
        function closeWarningModal() {
            document.getElementById('warningModal').classList.add('hidden');
        }
    </script>
</x-hacker-layout>