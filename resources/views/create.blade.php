<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Ramadhan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-gray-800 font-sans antialiased relative min-h-screen overflow-hidden flex items-center justify-center py-10">
    
    <div class="absolute top-[-10%] left-[-5%] w-96 h-96 bg-emerald-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-40 animate-pulse"></div>
    <div class="absolute bottom-[-10%] right-[-5%] w-96 h-96 bg-teal-300 rounded-full mix-blend-multiply filter blur-[100px] opacity-40 animate-pulse" style="animation-delay: 2s;"></div>

    <div class="container mx-auto px-4 relative z-10 w-full max-w-2xl">
        
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-white p-8 md:p-10 transition-all duration-300 hover:shadow-2xl hover:bg-white/90">
            
            <div class="mb-10 text-center">
                <div class="inline-block p-4 bg-emerald-100 rounded-full mb-4 shadow-inner text-3xl">
                    🍳
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">
                    Tambah Menu Baru
                </h1>
                <p class="text-gray-500 mt-2 font-medium">Rencanakan hidangan lezat untuk keluarga tercinta.</p>
            </div>

            <form action="/tambah" method="POST" class="space-y-6">
                @csrf 

                <div class="group relative">
                    <label class="block text-sm font-bold text-gray-600 mb-2 transition-colors group-focus-within:text-emerald-600">Hari Ke- (1-30)</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-gray-400 transition-colors group-focus-within:text-emerald-500 text-lg">📅</span>
                        <input type="number" name="hari_ke" required min="1" max="30" placeholder="Contoh: 1" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-12 pr-4 py-3 outline-none transition-all duration-300 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 peer">
                    </div>
                </div>

                <div class="group relative">
                    <label class="block text-sm font-bold text-gray-600 mb-2 transition-colors group-focus-within:text-emerald-600">Kategori Waktu</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-gray-400 transition-colors group-focus-within:text-emerald-500 text-lg">🏷️</span>
                        <select name="kategori" required class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-12 pr-4 py-3 outline-none transition-all duration-300 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 appearance-none cursor-pointer">
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="Sahur">Sahur</option>
                            <option value="Berbuka">Berbuka</option>
                            <option value="Takjil">Takjil</option>
                        </select>
                        <span class="absolute right-4 text-gray-400 pointer-events-none">▼</span>
                    </div>
                </div>

                <div class="group relative">
                    <label class="block text-sm font-bold text-gray-600 mb-2 transition-colors group-focus-within:text-emerald-600">Nama Hidangan</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-gray-400 transition-colors group-focus-within:text-emerald-500 text-lg">🍲</span>
                        <input type="text" name="nama_menu" required placeholder="Contoh: Ayam Goreng Mentega" class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-12 pr-4 py-3 outline-none transition-all duration-300 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    </div>
                </div>

                <div class="group relative">
                    <label class="block text-sm font-bold text-gray-600 mb-2 transition-colors group-focus-within:text-emerald-600">Resep / Catatan Tambahan <span class="text-xs text-gray-400 font-normal">(Opsional)</span></label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-gray-400 transition-colors group-focus-within:text-emerald-500 text-lg">📝</span>
                        <textarea name="deskripsi" rows="3" placeholder="Tulis bahan-bahan atau cara masaknya di sini..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-12 pr-4 py-3 outline-none transition-all duration-300 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 resize-none"></textarea>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row gap-4">
                    <a href="/" class="w-full sm:w-1/3 text-center bg-white border-2 border-slate-200 text-slate-600 font-bold py-3.5 rounded-xl hover:bg-slate-50 hover:border-slate-300 hover:text-slate-800 transition-all duration-300 active:scale-95">
                        ← Kembali
                    </a>
                    <button type="submit" class="w-full sm:w-2/3 relative flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 text-white font-bold py-3.5 rounded-xl transition-all duration-300 hover:from-emerald-600 hover:to-teal-600 hover:shadow-lg hover:shadow-emerald-500/30 active:scale-95 group overflow-hidden">
                        <span class="relative z-10">Simpan Menu ke Jadwal</span>
                        <span class="relative z-10 group-hover:translate-x-1 transition-transform">🚀</span>
                        <div class="absolute inset-0 h-full w-full bg-white/20 -translate-x-full group-hover:animate-[shimmer_1.5s_infinite] skew-x-12"></div>
                    </button>
                </div>
            </form>

        </div>
    </div>

</body>
</html>