<x-hacker-layout>
    
    <style>
        /* CSS INPUT */
        .super-input {
            width: 100%;
            background-color: #0f172a !important;
            border: 2px solid #334155 !important;
            color: #facc15 !important; /* Kuning */
            padding: 20px 25px !important; 
            border-radius: 20px !important; 
            font-family: 'JetBrains Mono', monospace;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none !important;
            box-shadow: none !important;
        }
        .super-input:focus {
            border-color: #eab308 !important;
            box-shadow: 0 0 20px rgba(234, 179, 8, 0.15) !important;
        }
        
        /* STYLE KHUSUS READONLY (Untuk Admin saat lihat teks user) */
        .super-input:read-only {
            background-color: #1e293b !important; /* Abu gelap */
            color: #94a3b8 !important; /* Teks abu */
            border-color: #1e293b !important;
            cursor: not-allowed;
        }

        /* UPLOAD AREA */
        .super-upload {
            background-color: #0f172a;
            border: 2px dashed #334155;
            border-radius: 20px;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        .super-upload:hover { border-color: #eab308; background-color: rgba(234, 179, 8, 0.05); }
        .super-upload.has-file { border-style: solid; border-color: #eab308; }

        .label-text {
            font-size: 0.8rem; font-weight: 800; letter-spacing: 0.1em; color: #64748b;
            margin-bottom: 12px; display: block; margin-left: 10px;
        }
    </style>

    <div class="max-w-5xl mx-auto mb-10 flex items-center justify-between px-4">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight flex items-center gap-3">
                <span class="w-3 h-8 bg-yellow-500 rounded-full"></span>
                @if(auth()->id() == 1)
                    Review & Approval Tiket
                @else
                    Edit Tiket Saya
                @endif
            </h1>
            <p class="text-gray-500 font-mono text-sm ml-6 mt-1">ID TIKET: #{{ $ticket->id }}</p>
        </div>
        
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white font-mono text-sm border-b border-transparent hover:border-yellow-500 transition pb-1">
            < Batalkan
        </a>
    </div>

    <div class="max-w-5xl mx-auto bg-[#1e293b]/50 backdrop-blur-md border border-gray-700 rounded-[30px] shadow-2xl p-8 md:p-14 relative">
        
        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="space-y-12">
            @csrf
            @method('PUT')

            @php $is_admin = auth()->id() == 1; @endphp

            <div>
                <label class="label-text text-yellow-500">01 // Judul Isu</label>
                <input type="text" name="title" class="super-input" value="{{ $ticket->title }}" 
                       {{ $is_admin ? 'readonly' : 'required' }}>
            </div>

            <div>
                <label class="label-text text-blue-500">02 // Detail Kejadian</label>
                <textarea name="description" rows="5" class="super-input" 
                          {{ $is_admin ? 'readonly' : 'required' }}>{{ $ticket->description }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                
                <div class="relative">
                    <label class="label-text text-orange-500">03 // Tingkat Urgensi</label>
                    <select name="priority" class="super-input cursor-pointer" {{ $is_admin ? 'disabled' : '' }}>
                        <option value="low" {{ $ticket->priority == 'low' ? 'selected' : '' }}>🟢 LOW</option>
                        <option value="medium" {{ $ticket->priority == 'medium' ? 'selected' : '' }}>🔵 MEDIUM</option>
                        <option value="high" {{ $ticket->priority == 'high' ? 'selected' : '' }}>🟠 HIGH</option>
                        <option value="critical" {{ $ticket->priority == 'critical' ? 'selected' : '' }}>🔴 CRITICAL</option>
                    </select>
                    @if($is_admin) <input type="hidden" name="priority" value="{{ $ticket->priority }}"> @endif
                </div>

                @if(!$is_admin)
                <div class="relative">
                    <label class="label-text text-white">04 // Status Saat Ini</label>
                    <div class="super-input flex items-center gap-2 cursor-not-allowed opacity-80">
                        @if($ticket->status == 'open') 🔴 OPEN
                        @elseif($ticket->status == 'development') 🟡 DISETUJUI (PROSES)
                        @elseif($ticket->status == 'rejected') ❌ DITOLAK
                        @elseif($ticket->status == 'resolved') 🟢 SELESAI
                        @else ⚪ CLOSED
                        @endif
                    </div>
                    <input type="hidden" name="status" value="{{ $ticket->status }}">
                </div>
                @endif
            </div>

            @if($is_admin)
            <div class="p-8 bg-black/40 border border-purple-500/50 rounded-3xl relative overflow-hidden mt-8 shadow-xl">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <svg class="w-32 h-32 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                
                <h3 class="text-purple-400 font-bold text-lg mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 rounded-full bg-purple-500 animate-pulse"></span>
                    PANEL KONTROL SUPERVISOR
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="label-text text-purple-400">KEPUTUSAN ADMIN</label>
                        <select name="status" class="super-input cursor-pointer bg-purple-900/10 border-purple-500/50 focus:border-purple-400 text-white">
                            <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>⏳ PENDING (Tahan)</option>
                            <option value="development" {{ $ticket->status == 'development' ? 'selected' : '' }}>✅ ACC / SETUJUI (Proses)</option>
                            <option value="rejected" {{ $ticket->status == 'rejected' ? 'selected' : '' }}>❌ TOLAK (Reject)</option>
                            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>🎉 SELESAI (Done)</option>
                        </select>
                    </div>

                    <div>
                        <label class="label-text text-red-400">CATATAN / PERINGATAN (Opsional)</label>
                        <textarea name="admin_note" rows="2" class="super-input border-red-500/30 focus:border-red-500 text-red-300 placeholder-red-900/50" placeholder="Contoh: Laporan diterima, segera kerjakan!">{{ $ticket->admin_note }}</textarea>
                    </div>
                </div>
            </div>
            @endif

            @if(!$is_admin && $ticket->admin_note)
            <div class="p-6 bg-red-900/20 border border-red-500/50 rounded-2xl mt-4 flex gap-4 items-start animate-pulse">
                <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <div>
                    <h3 class="text-red-500 font-bold mb-1">PESAN DARI SUPERVISOR:</h3>
                    <p class="text-red-300 font-mono text-sm">"{{ $ticket->admin_note }}"</p>
                </div>
            </div>
            @endif

            <div>
                <label class="label-text text-purple-500">05 // Bukti Visual</label>
                
                @if($is_admin)
                    @if($ticket->image)
                        <div class="p-4 border border-gray-700 rounded-xl bg-black/20 text-center">
                            <img src="{{ asset($ticket->image) }}" class="h-48 mx-auto rounded-lg shadow-lg object-contain">
                            <p class="text-xs text-gray-500 mt-2 font-mono">[MODE ADMIN: Gambar tidak dapat diubah]</p>
                        </div>
                    @else
                        <div class="text-gray-500 text-sm font-mono italic p-4 border border-dashed border-gray-700 rounded-xl text-center">Tidak ada bukti dilampirkan user.</div>
                    @endif
                @else
                    <label class="super-upload w-full h-[150px] flex flex-col items-center justify-center text-center group relative" id="uploadArea">
                        <div id="previewContainer" class="absolute inset-0 w-full h-full bg-cover bg-center bg-no-repeat rounded-[20px]" 
                             style="background-image: url('{{ $ticket->image ? asset($ticket->image) : '' }}'); {{ $ticket->image ? '' : 'display:none;' }}">
                            <div class="absolute inset-0 bg-black/70 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 backdrop-blur-sm">
                                <span class="text-white font-bold text-sm flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    Klik untuk Ganti Gambar
                                </span>
                            </div>
                        </div>
                        <div id="defaultContent" class="{{ $ticket->image ? 'hidden' : 'flex' }} flex-col items-center transition duration-300">
                            <svg class="w-10 h-10 text-gray-500 mb-3 group-hover:text-yellow-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <span class="text-sm text-gray-400 group-hover:text-white font-mono">Upload Bukti Baru</span>
                        </div>
                        <input name="image" type="file" class="hidden" id="fileInput" onchange="previewImage(event)">
                    </label>
                @endif
            </div>

            <div class="pt-10 border-t border-gray-700/50 flex justify-end">
                <button type="submit" class="px-12 py-5 bg-yellow-600 hover:bg-yellow-500 text-black font-black text-xl rounded-[20px] shadow-lg hover:shadow-yellow-500/30 transition transform hover:-translate-y-1 w-full md:w-auto flex items-center justify-center gap-3">
                    @if($is_admin)
                        UPDATE STATUS & ACC 🔨
                    @else
                        SIMPAN PERUBAHAN 💾
                    @endif
                </button>
            </div>

        </form>
    </div>

    <div class="h-20"></div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const uploadArea = document.getElementById('uploadArea');
            const defaultContent = document.getElementById('defaultContent');
            const previewContainer = document.getElementById('previewContainer');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if(defaultContent) defaultContent.classList.add('hidden');
                    if(previewContainer) {
                        previewContainer.style.display = 'block';
                        previewContainer.style.backgroundImage = `url('${e.target.result}')`;
                    }
                    if(uploadArea) uploadArea.classList.add('has-file');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</x-hacker-layout>