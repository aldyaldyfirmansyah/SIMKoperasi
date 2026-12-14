@extends(file_exists(resource_path('views/layouts/app.blade.php')) ? 'layouts.app' : 'dashboard')

@section('page_title', 'Harga Transaksi Belanja')

@section('content')
<x-toast-alert-transaction />

<style>
    [x-cloak] { display: none !important; }
</style>

<!-- Main Container dengan State AlpineJS -->
<div x-data="{ 
    prices: {
        @foreach($preOrders as $po)
            {{ $po->id }}: {{ (float)($po->price ?? 0) }},
        @endforeach
    },
    quantities: {
        @foreach($preOrders as $po)
            {{ $po->id }}: {{ (float)($po->quantity ?? 0) }},
        @endforeach
    },
    formatRupiah(val) {
        return new Intl.NumberFormat('id-ID').format(val || 0);
    },
    calculateGrandTotal() {
        return Object.keys(this.prices).reduce((total, id) => {
            return total + ((this.prices[id] || 0) * (this.quantities[id] || 0));
        }, 0);
    },
    savePrice(itemId, price) {
    fetch('{{ route('transaksi.updateSinglePrice') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            id: itemId,
            price: price
        })
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.message || 'Terjadi kesalahan pada server');
        }
        return data;
    })
    .then(data => {
        if (data.success) {
            console.log('Harga berhasil tersimpan ke DB:', data);
        }
    })
    .catch(error => {
        console.error('Gagal menyimpan harga:', error.message);
    });
}
}">

    <div class="space-y-6">
        <!-- 1. HERO BRANDING CARD -->
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                
                <div>
                    
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight mt-0.5">
                        Riwayat Transaksi
                    </h2>
                    <p class="text-xs text-slate-400 mt-0.5">Pencatatan harga transaksi setiap barang dan akumulasi total.</p>
                </div>
            </div>

            <!-- Filter Tanggal & Dapur -->
            <form method="GET" action="{{ route('transaksi.index') }}" class="flex flex-wrap items-center gap-3 border-t lg:border-t-0 pt-4 lg:pt-0 border-slate-100">
                <div class="flex items-center gap-2">
                    <label for="date" class="text-xs font-bold text-slate-600 whitespace-nowrap">Pilih Tanggal:</label>
                    <input type="date" id="date" name="date" value="{{ request('date', $date ?? date('Y-m-d')) }}" onchange="this.form.submit()" 
                           class="px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <select name="dapur_id" 
                            onchange="this.form.submit()" 
                            class="px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 cursor-pointer outline-none">
                        
                        @foreach($dapurs as $dapur)
                            <option value="{{ $dapur->id }}" {{ $selectedDapurId == $dapur->id ? 'selected' : '' }}>
                                Dapur {{ $dapur->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            <a href="{{ route('transaksi.export-price', ['date' => $date, 'dapur_id' => $selectedDapurId]) }}" 
           class="flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-600/20">
            <i class="fas fa-file-excel text-sm"></i>
            <span>Ekspor Excel</span>
        </a>
        </div>
        
        <!-- TABEL UTAMA UPDATE HARGA -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/50 text-slate-400 uppercase tracking-wider font-extrabold text-[10px] border-b border-slate-100">
                        <tr>
                            <th class="py-4 px-4 text-center w-12 border-r border-slate-200">No</th>
                            <th class="py-4 px-6 w-1/5 border-r border-slate-200">Nama Barang</th>
                            <th class="py-4 px-4 text-center w-48 border-r border-slate-200">Qty (Jumlah)</th>
                            <th class="py-4 px-4 text-center w-28 border-r border-slate-200">Satuan</th>
                            <th class="py-4 px-6 text-center w-48 border-r border-slate-200">Harga Satuan (Rp)</th>
                            <th class="py-4 px-6 text-right w-48">Total Harga</th>
                            <th class="py-4 px-6 w-56">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($preOrders as $index => $po)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        
                        <!-- Nomor -->
                        <td class="py-4 px-4 text-center font-bold text-slate-400 text-[11px] whitespace-nowrap border-r border-slate-200">
                            {{ $loop->iteration }}
                        </td>

                        <!-- Nama & Kategori -->
                        <td class="py-4 px-6 whitespace-nowrap border-r border-slate-200">
                            <div class="font-bold text-slate-900">
                                {{ optional($po->item)->name ?? 'Barang Tidak Ditemukan' }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-normal">
                                {{ optional(optional($po->item)->category)->name ?? 'Tanpa Kategori' }}
                            </div>
                        </td>

                        <!-- Jumlah (Terpisah) -->
                        <td class="py-4 px-4 text-center whitespace-nowrap border-r border-slate-200">
                            <span class="px-3 py-1 rounded-xl bg-slate-100/70 text-slate-800 text-[11px] font-bold">
                                {{ (float)($po->quantity ?? 0) }}
                            </span>
                        </td>

                        <!-- Satuan (Terpisah) -->
                        <td class="py-4 px-4 text-center whitespace-nowrap border-r border-slate-200">
                            <span class="text-slate-700 font-bold text-[11px]">
                                {{ $po->unit ?? optional($po->item)->unit ?? 'pcs' }}
                            </span>
                        </td>

                        <!-- Input Harga Satuan Manual -->
                        <td class="py-4 px-6 text-right whitespace-nowrap border-r border-slate-200">
                            <div class="relative flex items-center justify-end">
                                <span class="absolute left-3 text-slate-400 font-semibold text-xs">Rp</span>
                                <input type="number" 
                                    x-model.number="prices[{{ $po->id }}]"
                                    @change="savePrice({{ $po->id }}, prices[{{ $po->id }}])"
                                    min="0"
                                    step="100"
                                    class="w-36 pl-9 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-right font-bold text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-xs outline-none"
                                    placeholder="0">
                            </div>
                        </td>

                        <!-- Total Harga Per Barang -->
                        <td class="py-4 px-6 text-right font-extrabold text-slate-900 whitespace-nowrap">
                            Rp <span x-text="formatRupiah((prices[{{ $po->id }}] || 0) * (quantities[{{ $po->id }}] || 0))"></span>
                        </td>

                        <!-- Keterangan -->
                        <td class="py-4 px-6">
                            <input type="text" 
                                value="{{ $po->keterangan ?? '' }}"
                                placeholder="Tambahkan keterangan..."
                                class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition outline-none"
                                disabled>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <p class="text-xs font-bold text-slate-700">Belum Ada Item Pre-Order</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Daftar kebutuhan barang akan tampil di sini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>

                    @if($preOrders->isNotEmpty())
                        <tfoot class="bg-slate-50 border-t-2 border-slate-200 text-slate-800 font-extrabold text-xs">
                            <tr>
                                <td colspan="5" class="py-4 px-6 text-right uppercase tracking-wider">
                                    Total Keseluruhan (Grand Total):
                                </td>
                                <td class="py-4 px-6 text-right text-sm text-blue-600 font-black whitespace-nowrap">
                                    Rp <span x-text="formatRupiah(calculateGrandTotal())"></span>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>


@endsection