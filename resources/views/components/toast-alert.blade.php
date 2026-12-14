{{-- Component: Toast Notification (Ukuran Presisi Sesuai Toast Putih) --}}
<div x-data="{ 
        showSuccess: {{ session('success') ? 'true' : 'false' }},
        showDeleted: {{ session('deleted_item') ? 'true' : 'false' }}
     }" 
     class="fixed top-6 right-6 z-[9999] flex flex-col space-y-3 max-w-sm w-full pointer-events-none">

    {{-- 1. Pop-up Sukses Input / Edit / Restore (Warna Putih) --}}
    @if(session('success'))
        <div x-show="showSuccess" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-x-20 scale-90"
             x-transition:enter-end="opacity-100 translate-x-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-x-0 scale-100"
             x-transition:leave-end="opacity-0 translate-x-20 scale-90"
             x-init="setTimeout(() => showSuccess = false, 4000)"
             class="pointer-events-auto bg-white/95 backdrop-blur-md border border-slate-200/80 p-4 rounded-2xl shadow-xl flex items-center justify-between gap-3">
            
            <div class="flex items-center gap-3">
                {{-- Icon Box Emerald --}}
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-500 flex items-center justify-center shrink-0">
                    <i class="fas fa-check-circle text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-900 leading-none mb-1">Berhasil!</h4>
                    <p class="text-[11px] text-slate-500 leading-snug">{{ session('success') }}</p>
                </div>
            </div>

            <button @click="showSuccess = false" class="text-slate-400 hover:text-slate-600 transition p-1 rounded-lg hover:bg-slate-100 shrink-0" title="Tutup">
                <i class="fas fa-xmark text-xs"></i>
            </button>
        </div>
    @endif

    {{-- 2. Pop-up Hapus Barang + Urungkan (Warna Hitam - Ukuran Dikecilkan Samakan Dengan Putih) --}}
    @if(session('deleted_item'))
        <div x-show="showDeleted" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-x-20 scale-90"
             x-transition:enter-end="opacity-100 translate-x-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-x-0 scale-100"
             x-transition:leave-end="opacity-0 translate-x-20 scale-90"
             x-init="setTimeout(() => showDeleted = false, 8000)"
             class="pointer-events-auto bg-slate-950/95 backdrop-blur-md border border-slate-800 p-4 rounded-2xl shadow-xl flex items-center justify-between gap-3">
            
            <div class="flex items-center gap-3 overflow-hidden">
                {{-- Icon Box Rose (Ukuran disamakan 10x10) --}}
                <div class="w-10 h-10 rounded-xl bg-rose-950/80 border border-rose-800/80 text-rose-400 flex items-center justify-center shrink-0">
                    <i class="fas fa-trash-can text-sm"></i>
                </div>
                <div class="overflow-hidden">
                    <h4 class="text-xs font-bold text-white leading-none mb-1">Barang Dihapus</h4>
                    <p class="text-[11px] text-slate-400 leading-snug truncate">
                        <span class="font-semibold text-slate-200">{{ session('deleted_item')['name'] }}</span> telah dihapus.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                {{-- Tombol Urungkan Sejajar Menyamping (In-line Button) --}}
                @if(Route::has('barang.restore'))
                    <form action="{{ route('barang.restore', session('deleted_item')['id']) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-500 text-white text-[10px] font-bold rounded-lg transition flex items-center gap-1 active:scale-95 cursor-pointer whitespace-nowrap shadow-md shadow-indigo-600/20">
                            <i class="fas fa-rotate-left text-[9px]"></i> Urungkan
                        </button>
                    </form>
                @endif

                <button @click="showDeleted = false" class="text-slate-500 hover:text-white transition p-1 rounded-lg hover:bg-slate-800" title="Tutup">
                    <i class="fas fa-xmark text-xs"></i>
                </button>
            </div>
        </div>
    @endif

</div>