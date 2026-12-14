@extends(file_exists(resource_path('views/layouts/app.blade.php')) ? 'layouts.app' : 'dashboard')

@section('page_title', 'List Belanja')

@section('content')
<div class="p-6 space-y-6 bg-slate-50 min-h-screen">

    <!-- HEADER & FILTER TANGGAL -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h1 class="text-lg font-bold text-slate-900">List Belanja Bahan Dapur</h1>
            <p class="text-xs text-slate-500">Rekapitulasi total pesanan bahan baku dari seluruh unit dapur.</p>
        </div>

        <form method="GET" action="{{ route('list_belanja.index') }}" class="flex items-center gap-3">
            <div>    
                <label for="date" class="text-xs font-bold text-slate-600">Pilih Tanggal:</label>
                <input type="date" id="date" name="date" value="{{ $date }}" onchange="this.form.submit()" 
                    class="px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500">

            </div>
            <div>
                <select name="dapur_id" onchange="this.form.submit()" 
                    class="px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 cursor-pointer outline-none">
                @foreach($dapurs as $dapur)
                    <option value="{{ $dapur->id }}" {{ $selectedDapurId == $dapur->id ? 'selected' : '' }}>
                        Dapur {{ $dapur->name }}
                    </option>
                @endforeach
            </select>
            </div>
        </form>

        <!-- Tombol Export Excel -->
        <a href="{{ route('list_belanja.export', ['date' => $date, 'dapur_id' => $selectedDapurId]) }}" 
           class="flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-600/20">
            <i class="fas fa-file-excel text-sm"></i>
            <span>Ekspor Excel</span>
        </a>
    </div>

<!-- TABEL REKAP BELANJA -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs table-fixed">
            <thead>
                <tr class="bg-slate-100 text-slate-700 font-extrabold uppercase border-b border-slate-200 text-[10px] tracking-wider">
                    <th class="p-3.5 text-center w-12 border-r border-slate-200">NO</th>
                    <th class="p-3.5 border-r border-slate-200 w-50">NAMA BAHAN</th>
                    <th class="p-3.5 text-center border-r border-slate-200 w-28">MEREK</th>
                    <th class="p-3.5 text-center border-r border-slate-200 w-52">SUPPLIER</th>
                    <th class="p-3.5 text-center border-r border-slate-200 w-28">TOTAL</th>
                    <th class="p-3.5 text-center border-r border-slate-200 w-36">STATUS TRACKING</th>
                    <th class="p-3.5 text-center border-r border-slate-200 w-32">USER / ROLE</th>
                    <th class="p-3.5 text-center border-r border-slate-200 w-44">PENERIMA</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-800 font-medium">
                @forelse($preOrders as $po)
                    <tr class="hover:bg-slate-50 transition">
                        <!-- NO -->
                        <td class="p-3.5 text-center font-bold text-slate-400 text-[11px] border-r border-slate-200">
                            {{ $loop->iteration }}
                        </td>

                        <!-- NAMA BAHAN -->
                        <td class="p-3.5 border-r border-slate-200">
                            <div class="font-bold text-slate-900">
                                {{ optional($po->item)->name ?? 'Barang Tidak Ditemukan' }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-normal">
                                {{ optional(optional($po->item)->category)->name ?? 'Tanpa Kategori' }}
                            </div>
                        </td>

                        <!-- MEREK (TAMBAHAN) -->
                        <td class="p-3.5 border-r border-slate-200">
                            <span class="text-slate-700 font-semibold">
                                {{ $po->merek ?? '-' }}
                            </span>
                        </td>

                        <!-- SUPPLIER (Dropdown Search / Pilih Supplier) -->
                        <td class="p-3.5 border-r border-slate-200"> 
                            <form action="{{ route('pre_order.update_supplier', $po->id) }}" method="POST" id="supplier-form-{{ $po->id }}">
                                @csrf
                                <select id="supplier-select-{{ $po->id }}" name="supplier_id" 
                                        class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl font-medium text-xs">
                                    <option value="">-- Ketik atau Pilih Supplier --</option>
                                    @foreach(\App\Models\Supplier::orderBy('name', 'asc')->get() as $supplier)
                                        <option value="{{ $supplier->id }}" {{ ($po->supplier_id ?? optional($po->item)->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>

                        <!-- TOTAL -->
                        <td class="p-3.5 text-center border-r border-slate-200 whitespace-nowrap bg-blue-50/30">
                            <span class="px-3 py-1 rounded-xl text-[11px] font-bold">
                                {{ (float)($po->quantity ?? 0) }} {{ $po->unit ?? optional($po->item)->unit ?? 'pcs' }}
                            </span>
                        </td>

                        <!-- STATUS TRACKING -->
                        <td class="p-3.5 border-r border-slate-200 text-center">
                            @php
                                // Ambil relasi listBelanja
                                $listBelanjaData = $po->listBelanja;

                                // Cek apakah relasi berupa Collection (hasMany) atau Single Model (hasOne)
                                if ($listBelanjaData instanceof \Illuminate\Support\Collection) {
                                    $trackingRecord = $listBelanjaData->firstWhere('item_id', $po->item_id);
                                    $currentStatus  = optional($trackingRecord)->status;
                                } else {
                                    $currentStatus  = optional($listBelanjaData)->status;
                                }

                                // Fallback jika status masih null/kosong
                                $currentStatus = $currentStatus ?? $po->status ?? 'Belum Di-order';
                            @endphp
                            <div class="relative inline-block w-full">
                                <select onchange="updateStatusBelanja(this, '{{ $po->id }}')" 
                                        class="px-2.5 py-1 rounded-full text-[10px] font-extrabold outline-none border cursor-pointer transition-all appearance-none pr-6 w-full text-center
                                        {{ $currentStatus == 'Sudah Di-order' ? 'bg-blue-100 text-blue-700 border-blue-200' : '' }}
                                        {{ $currentStatus == 'Barang Sampai' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : '' }}
                                        {{ $currentStatus == 'Barang Reject' ? 'bg-rose-100 text-rose-700 border-rose-200' : '' }}
                                        {{ $currentStatus == 'Belum Di-order' ? 'bg-amber-100 text-amber-700 border-amber-200' : '' }}">
                                    <option value="Belum Di-order" {{ $currentStatus == 'Belum Di-order' ? 'selected' : '' }}>Belum Di-order</option>
                                    <option value="Sudah Di-order" {{ $currentStatus == 'Sudah Di-order' ? 'selected' : '' }}>Sudah Di-order</option>
                                    <option value="Barang Sampai" {{ $currentStatus == 'Barang Sampai' ? 'selected' : '' }}>Barang Sampai</option>
                                    <option value="Barang Reject" {{ $currentStatus == 'Barang Reject' ? 'selected' : '' }}>Barang Reject</option>
                                </select>
                                <i class="fas fa-chevron-down absolute right-2 top-1/2 -translate-y-1/2 text-[8px] pointer-events-none opacity-60"></i>
                            </div>
                        </td>

                        <!-- USER / ROLE -->
                        <td class="p-3.5 text-center border-r border-slate-200">
                            @php
                                // Ambil data tracking dari listBelanja
                                $listBelanjaData = $po->listBelanja;
                                
                                if ($listBelanjaData instanceof \Illuminate\Support\Collection) {
                                    $trackingRecord = $listBelanjaData->firstWhere('item_id', $po->item_id);
                                } else {
                                    $trackingRecord = $listBelanjaData;
                                }

                                // Cek apakah sudah ada user yang mengubah status di list_belanja
                                if ($trackingRecord && $trackingRecord->orderedBy) {
                                    $userName = $trackingRecord->orderedBy->name;
                                    $userRole = $trackingRecord->orderedBy->role ?? 'User';
                                } else {
                                    // Jika belum di-update, tampilkan pembuat PreOrder bawaan
                                    $userName = optional(optional($po->preOrder)->user)->name ?? 'Sistem';
                                    $userRole = optional(optional($po->preOrder)->dapur)->name ?? 'Dapur';
                                }
                            @endphp

                            <p class="font-bold text-slate-800">{{ $userName }}</p>
                            <p class="text-[10px] text-slate-400 capitalize">{{ $userRole }}</p>
                        </td>

                        <!-- PENERIMA -->
                        <td class="p-3.5 border-r border-slate-200">
                            <input type="text"
                                   value="{{ $po->penerima }}"
                                   data-penerima-id="{{ $po->id }}"
                                   placeholder="Ketik nama penerima..."
                                   class="penerima-input w-full px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl font-medium text-xs text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition outline-none">
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-slate-400">
                            <p class="text-xs font-bold text-slate-700">Tidak ada data belanja</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .ts-wrapper {
        width: 100% !important;
        padding: 0 !important;
    }
    .ts-control {
        background-color: #f8fafc !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.75rem !important;
        padding: 0.5rem 0.75rem !important;
        font-size: 0.75rem !important;
        box-shadow: none !important;
        min-height: 38px !important;
    }
    /* Mengunci kotak dropdown agar lebarnya paten dan tidak meluber ke samping */
    .ts-dropdown {
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
        border: 1px solid #cbd5e1 !important;
        margin-top: 4px !important;
        z-index: 99999 !important;
        position: absolute !important;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[id^="supplier-select-"]').forEach(function(element) {
            const formId = element.id.replace('supplier-select-', 'supplier-form-');

            new TomSelect(element, {
                create: false,
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                placeholder: "-- Ketik atau Pilih Supplier --",
                dropdownParent: 'body',
                onInitialize: function() {
                    // Simpan elemen wrapper asli
                    this.wrapper_ed = this.wrapper;
                },
                onDropdownOpen: function(dropdown) {
                    // KUNCI LEBAR DROPDOWN: Paksa lebarnya agar sama persis dengan kotak input di atasnya
                    const rect = this.control.getBoundingClientRect();
                    dropdown.style.width = rect.width + 'px';
                },
                onChange: function(value) {
                    document.getElementById(formId).submit();
                }
            });
        });
    });

    const penerimaSaveTimers = new Map();

    document.querySelectorAll('.penerima-input').forEach((input) => {
        input.addEventListener('input', () => {
            const id = input.dataset.penerimaId;
            clearTimeout(penerimaSaveTimers.get(id));
            penerimaSaveTimers.set(id, setTimeout(() => savePenerima(input), 600));
        });
    });

    function savePenerima(input) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        if (!csrfToken) {
            console.error('CSRF token tidak ditemukan.');
            return;
        }

        input.disabled = true;

        fetch("{{ url('/pre-order-item') }}/" + input.dataset.penerimaId + "/update-penerima", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ penerima: input.value })
        })
        .then(async response => {
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal memperbarui penerima');
            }
        })
        .catch(error => {
            console.error('Gagal menyimpan penerima:', error);
            alert(error.message);
        })
        .finally(() => {
            input.disabled = false;
        });
    }

    function updateStatusBelanja(selectElement, poItemId) {
        const newStatus = selectElement.value;
        const dateInput = document.getElementById('date');
        const selectedDate = dateInput ? dateInput.value : '{{ $date }}';

        if (!poItemId) {
            alert('Gagal: ID item tidak ditemukan.');
            return;
        }

        selectElement.disabled = true;
        selectElement.classList.add('opacity-50');

        fetch("{{ route('rekap.update-status') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                item_id: poItemId,
                date: selectedDate, // <-- Mengirimkan tanggal yang sedang aktif
                status: newStatus
            })
        })
        .then(async response => {
            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const text = await response.text();
                console.error("Server HTML Response:", text);
                throw new Error(`Server mengembalikan respon non-JSON (Status ${response.status})`);
            }

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || `Error ${response.status}: Terjadi kesalahan pada server.`);
            }
            return data;
        })
        .then(data => {
        if (data.success) {
            // Update warna badge select
            selectElement.className = `px-2.5 py-1 rounded-full text-[10px] font-extrabold outline-none border cursor-pointer transition-all appearance-none pr-6 w-full text-center ${
                newStatus === 'Sudah Di-order' ? 'bg-blue-100 text-blue-700 border-blue-200' :
                newStatus === 'Barang Sampai' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' :
                newStatus === 'Barang Reject' ? 'bg-rose-100 text-rose-700 border-rose-200' :
                'bg-amber-100 text-amber-700 border-amber-200'
            }`;

            // Perbarui teks User & Role di kolom sebelah kanan secara real-time
            const rowElement = selectElement.closest('tr');
            const userRoleCell = rowElement.querySelector('td:nth-child(7)');
            if (userRoleCell) {
                userRoleCell.innerHTML = `
                    <p class="font-bold text-slate-800">${data.updated_by_user}</p>
                    <p class="text-[10px] text-slate-400 capitalize">${data.updated_by_role}</p>
                `;
            }
        }
    })
        .catch(error => {
            console.error('AJAX Error Detail:', error);
            alert(`Detail Error: ${error.message}`);
        })
        .finally(() => {
            selectElement.disabled = false;
            selectElement.classList.remove('opacity-50');
        });
}
</script>
@endsection