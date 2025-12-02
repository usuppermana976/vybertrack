<x-hacker-layout>
    
    <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4">
        <div>
            <div class="inline-block px-3 py-1 rounded border border-purple-500/30 bg-purple-900/10 text-purple-400 text-xs font-bold mb-2">
                DATABASE PENGGUNA
            </div>
            <h1 class="text-3xl font-bold text-white">
                <span class="text-gray-600">./</span>data_personil
            </h1>
        </div>
        
        <div class="p-3 bg-[#1e1e1e]/80 border border-gray-700 rounded-xl flex items-center gap-3 shadow-lg">
            <div class="p-2 bg-blue-500/20 rounded-full text-blue-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-mono">TOTAL_USER</p>
                <p class="text-xl font-bold text-white">{{ $users->total() }}</p>
            </div>
        </div>
    </div>

    <div class="rounded-xl overflow-hidden bg-[#1e1e1e]/90 backdrop-blur-md border border-gray-700 shadow-2xl relative">
        
        <div class="bg-[#252526] px-4 py-2 flex items-center gap-2 border-b border-gray-700">
            <div class="flex gap-1.5"><div class="w-3 h-3 rounded-full bg-red-500"></div><div class="w-3 h-3 rounded-full bg-yellow-500"></div><div class="w-3 h-3 rounded-full bg-green-500"></div></div>
            <span class="ml-4 text-xs text-gray-400 font-mono">users_table.sql — Read Only</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-400">
                <thead class="bg-black/20 text-gray-500 uppercase text-xs border-b border-gray-800 font-mono">
                    <tr>
                        <th class="px-6 py-4 font-normal">ID</th>
                        <th class="px-6 py-4 font-normal">Identitas</th>
                        <th class="px-6 py-4 font-normal">Kontak Email</th>
                        <th class="px-6 py-4 font-normal">Bergabung</th>
                        <th class="px-6 py-4 font-normal text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($users as $user)
                    <tr class="hover:bg-white/5 transition group">
                        
                        <td class="px-6 py-4 text-purple-400 font-mono">#{{ $user->id }}</td>
                        
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center text-xs text-white font-bold border border-gray-600">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <span class="font-bold text-gray-200 block">{{ $user->name }}</span>
                                    @if(auth()->id() == $user->id)
                                        <span class="text-[10px] text-green-400 font-mono tracking-wider">[CURRENT_SESSION]</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4 font-mono text-xs text-yellow-600">{{ $user->email }}</td>
                        
                        <td class="px-6 py-4 text-xs font-mono text-gray-500">{{ $user->created_at->format('d M Y') }}</td>

                        <td class="px-6 py-4 text-right">
                            {{-- LOGIC BARU: Cek apakah user yang login adalah ADMIN (ID 1) --}}
                            @if(auth()->id() === 1)
                                
                                {{-- Admin bisa hapus semua KECUALI dirinya sendiri --}}
                                @if($user->id !== 1)
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('ADMIN WARNING: Yakin ingin menghapus user ini beserta seluruh tiketnya?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-500/10 text-red-500 border border-red-500/50 rounded-lg hover:bg-red-500 hover:text-black transition shadow-lg" title="Hapus User">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-600 text-xs font-mono italic cursor-not-allowed opacity-50">protected</span>
                                @endif

                            @else
                                {{-- Jika Karyawan Biasa (Bukan ID 1), tidak lihat tombol apapun --}}
                                <span class="text-gray-700 text-[10px] font-mono italic">-- read only --</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-gray-800 bg-[#252526]">
            {{ $users->links() }}
        </div>
    </div>

</x-hacker-layout>