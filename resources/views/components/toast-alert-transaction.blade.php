{{-- Alert Berhasil / Sukses Umum --}}
@if (session('success'))
    <div x-data="{ show: true }" 
         x-init="setTimeout(() => show = false, 4000)"
         x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-5 right-5 z-[9999] max-w-sm w-full bg-white border border-emerald-200/80 p-4 rounded-2xl shadow-xl flex items-center gap-3">
        
        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
            <i class="fas fa-check text-xs"></i>
        </div>
        
        <div class="flex-1 min-w-0">
            <h5 class="text-xs font-bold text-slate-800">Berhasil!</h5>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ session('success') }}</p>
        </div>

        <button @click="show = false" type="button" class="text-slate-400 hover:text-slate-600 transition shrink-0 cursor-pointer">
            <i class="fas fa-xmark text-xs"></i>
        </button>
    </div>
@endif

{{-- Toast Alert Transaksi Dihapus --}}
@if (session('deleted_transaction'))
    <div x-data="{ show: true }" 
         x-init="setTimeout(() => show = false, 5000)" 
         x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-5 right-5 z-[9999] max-w-sm w-full bg-slate-900 text-white p-4 rounded-2xl shadow-xl flex items-center gap-3 border border-slate-800">
        
        {{-- Ikon Tempat Sampah (Ukuran Persis W-8 H-8) --}}
        <div class="w-8 h-8 rounded-xl bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0 border border-rose-500/30">
            <i class="fas fa-trash-can text-xs"></i>
        </div>
        
        {{-- Teks Notifikasi --}}
        <div class="flex-1 min-w-0">
            <h5 class="text-xs font-bold text-white tracking-tight leading-tight">Transaksi Dihapus</h5>
            <p class="text-[11px] text-slate-300 mt-0.5 truncate">
                <span class="font-semibold text-slate-100">{{ session('deleted_transaction')['label'] ?? 'Transaksi' }}</span> telah dihapus.
            </p>
        </div>

        {{-- Tombol Urungkan & Silang --}}
        <div class="flex items-center gap-2 shrink-0">
            <form action="{{ route('transaksi.restore', session('deleted_transaction')['id']) }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-500 text-white text-[10px] font-semibold rounded-lg transition inline-flex items-center gap-1 shadow-xs cursor-pointer">
                    <i class="fas fa-rotate-left text-[9px]"></i> Urungkan
                </button>
            </form>

            <button @click="show = false" type="button" class="text-slate-400 hover:text-slate-200 transition shrink-0 cursor-pointer">
                <i class="fas fa-xmark text-xs"></i>
            </button>
        </div>
    </div>
@endif
