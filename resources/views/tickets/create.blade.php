<x-hacker-layout>
    
    <style>
        /* 1. INPUT FIELD */
        .super-input {
            width: 100%;
            background-color: #0f172a !important;
            border: 2px solid #334155 !important;
            color: #4ade80 !important;
            padding: 20px 25px !important; 
            border-radius: 20px !important; 
            font-family: 'JetBrains Mono', monospace;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none !important;
            box-shadow: none !important;
        }
        .super-input:focus {
            border-color: #22c55e !important;
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.15) !important;
            transform: scale(1.01);
        }
        .super-input::placeholder { color: #475569; }

        /* 2. SELECT */
        select.super-input { appearance: none; cursor: pointer; }

        /* 3. UPLOAD AREA (Updated) */
        .super-upload {
            background-color: #0f172a;
            border: 2px dashed #334155;
            border-radius: 20px;
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        .super-upload:hover {
            border-color: #22c55e;
            background-color: rgba(34, 197, 94, 0.05);
        }
        .super-upload.has-file {
            border-style: solid;
            border-color: #22c55e;
        }

        .label-text {
            font-size: 0.8rem; font-weight: 800; letter-spacing: 0.1em; color: #64748b;
            margin-bottom: 12px; display: block; margin-left: 10px;
        }
    </style>

    <div class="max-w-5xl mx-auto mb-10 flex items-center justify-between px-4">
        <div>
            <h1 class="text-4xl font-black text-white tracking-tight flex items-center gap-3">
                <span class="w-3 h-8 bg-green-500 rounded-full"></span>
                Input Data Bug
            </h1>
        </div>
        
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white font-mono text-sm border-b border-transparent hover:border-green-500 transition pb-1">
            < Batalkan Operasi
        </a>
    </div>

    <div class="max-w-5xl mx-auto bg-[#1e293b]/50 backdrop-blur-md border border-gray-700 rounded-[30px] shadow-2xl p-8 md:p-14 relative">
        
        <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
            @csrf

            <div>
                <label class="label-text">01 // Judul Isu</label>
                <input type="text" name="title" class="super-input" placeholder="Tulis judul error di sini..." required>
            </div>

            <div>
                <label class="label-text">02 // Detail Kejadian</label>
                <textarea name="description" rows="5" class="super-input" placeholder="Ceritakan kronologi error secara lengkap..." required></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                
                <div class="relative">
                    <label class="label-text">03 // Tingkat Urgensi</label>
                    <select name="priority" class="super-input">
                        <option value="low">🟢 LOW (Santai)</option>
                        <option value="medium" selected>🔵 MEDIUM (Standar)</option>
                        <option value="high">🟠 HIGH (Penting)</option>
                        <option value="critical">🔴 CRITICAL (Darurat)</option>
                    </select>
                    <div class="absolute right-6 top-[55px] pointer-events-none text-green-500">▼</div>
                </div>

                <div>
                    <label class="label-text">04 // Bukti Foto</label>
                    
                    <label class="super-upload w-full h-[120px] flex flex-col items-center justify-center text-center group" id="uploadArea">
                        
                        <div id="defaultContent" class="flex flex-col items-center transition duration-300">
                            <svg class="w-8 h-8 text-gray-500 mb-2 group-hover:text-green-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <span class="text-xs text-gray-400 group-hover:text-white font-mono">Klik Area Ini untuk Upload</span>
                        </div>

                        <div id="previewContainer" class="hidden absolute inset-0 w-full h-full bg-cover bg-center bg-no-repeat rounded-[20px]">
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                <span class="text-white font-bold text-xs">Ganti Gambar</span>
                            </div>
                        </div>

                        <input name="image" type="file" class="hidden" id="fileInput" onchange="previewImage(event)">
                    </label>
                </div>
            </div>

            <div class="pt-10 border-t border-gray-700/50 flex justify-end">
                <button type="submit" class="px-12 py-5 bg-green-600 hover:bg-green-500 text-black font-black text-xl rounded-[20px] shadow-lg hover:shadow-green-500/30 transition transform hover:-translate-y-1 w-full md:w-auto flex items-center justify-center gap-3">
                    KIRIM LAPORAN 🚀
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
                    // Sembunyikan ikon upload default
                    defaultContent.classList.add('hidden');
                    
                    // Tampilkan container preview
                    previewContainer.classList.remove('hidden');
                    
                    // Set background image ke gambar yang dipilih
                    previewContainer.style.backgroundImage = `url('${e.target.result}')`;
                    
                    // Tambahkan border hijau tanda sukses
                    uploadArea.classList.add('has-file');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</x-hacker-layout>