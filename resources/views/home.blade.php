<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Ramadhan 2026</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-gray-800 font-sans antialiased selection:bg-emerald-200 selection:text-emerald-900">
    
    <div class="container mx-auto px-4 py-12 max-w-6xl">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6 bg-white p-8 rounded-3xl shadow-sm border border-emerald-50 transition-all hover:shadow-md">
            <div class="text-center md:text-left">
                <h1 class="text-4xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500 mb-2">
                    🌙 Jadwal Menu Ramadhan
                </h1>
                <p class="text-lg text-gray-500">Inspirasi hidangan sahur dan berbuka sebulan penuh!</p>
            </div>
            
            <a href="/tambah" class="group relative inline-flex items-center justify-center px-6 py-3 text-base font-bold text-white transition-all duration-300 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-full hover:shadow-lg hover:shadow-emerald-300/50 hover:-translate-y-1">
                <span class="mr-2 text-xl group-hover:rotate-180 transition-transform duration-500">➕</span>
                Tambah Menu
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @forelse ($daftar_menu as $menu)
                <div class="relative group bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 overflow-hidden cursor-pointer">
                    
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-emerald-400 to-teal-500 transform origin-left scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
                    
                    <div class="p-6 relative z-10">
                        <div class="flex justify-between items-center mb-4">
                            <span class="bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1.5 rounded-full border border-emerald-200 group-hover:bg-emerald-100 transition-colors duration-300">
                                Hari ke-{{ $menu->hari_ke }}
                            </span>
                            
                            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full">
                                {{ $menu->kategori }}
                            </span>
                        </div>
                        
                        <h2 class="text-2xl font-bold mb-3 text-gray-800 group-hover:text-emerald-600 transition-colors duration-300">
                            {{ $menu->nama_menu }}
                        </h2>
                        
                        <p class="text-gray-500 text-sm leading-relaxed line-clamp-3">
                            {{ $menu->deskripsi ?? 'Belum ada catatan resep untuk menu ini. Biarkan kreativitas Anda mengalir!' }}
                        </p>
                    </div>
                    
                    <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-emerald-50 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-700 z-0 pointer-events-none"></div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl shadow-sm p-16 text-center border border-dashed border-emerald-200 flex flex-col items-center justify-center">
                    <div class="text-7xl mb-6 animate-bounce">🍽️</div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">Piring Masih Kosong!</h3>
                    <p class="text-gray-500 mb-6 max-w-md">Belum ada menu yang didaftarkan. Yuk, mulai rencanakan menu lezat untuk keluarga Anda di bulan suci ini.</p>
                    <a href="/tambah" class="text-emerald-600 font-semibold hover:text-emerald-700 underline underline-offset-4 transition-colors">
                        Buat menu pertama Anda sekarang &rarr;
                    </a>
                </div>
            @endforelse

        </div>
    </div>

</body>
</html>