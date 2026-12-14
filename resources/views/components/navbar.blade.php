<header class="h-16 bg-white/80 backdrop-blur-md border-b border-gray-100 px-6 sm:px-8 flex justify-between items-center shrink-0 shadow-sm sticky top-0 z-10 transition-all">
    <!-- 1. JUDUL HALAMAN DINAMIS + AKSEN BRANDING -->
    <div class="flex items-center gap-3">
        <!-- Aksen Arah/Titik Gradien Tema Kreatindo -->
        <div class="w-2.5 h-6 bg-gradient-to-b from-blue-600 via-indigo-600 to-purple-600 rounded-full shadow-sm shadow-blue-500/30"></div>
        
        <!-- Judul Halaman Dinamis -->
        <h1 class="text-gray-800 font-extrabold text-base sm:text-lg tracking-tight flex items-center gap-2">
            @yield('page_title', 'Manajemen Koperasi')
        </h1>
    </div>
    
    <!-- 2. STATUS SISTEM & INDIKATOR AKTIF -->
    <div class="flex items-center gap-3 sm:gap-6">
        <!-- Tanggal / Jam Realtime (Opsional Visual) -->
        <div class="hidden md:flex items-center gap-2 text-xs text-gray-500 bg-gray-50/80 px-3 py-1.5 rounded-xl border border-gray-100 font-medium">
            <i class="fas fa-calendar-day text-blue-600"></i>
            <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
        </div>

        <!-- Status Terproteksi dengan Pulsing Online Badge -->
        <div class="flex items-center gap-2.5 text-xs text-gray-600 font-semibold bg-gradient-to-r from-blue-50 to-indigo-50 px-3.5 py-1.5 rounded-xl border border-blue-100 shadow-xs">
            <!-- Green Pulsing Dot -->
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>

            <div class="flex items-center gap-1.5 text-gray-700">
                <i class="fas fa-shield-halved text-blue-600 text-xs"></i>
                <span class="hidden sm:inline">Sistem Terproteksi</span>
            </div>
        </div>
    </div>
</header>