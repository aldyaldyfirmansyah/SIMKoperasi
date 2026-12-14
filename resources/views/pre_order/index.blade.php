@extends(file_exists(resource_path('views/layouts/app.blade.php')) ? 'layouts.app' : 'dashboard')

@section('page_title', 'Pre-Order Bahan Dapur')

@section('content')
<div class="p-6 space-y-6 bg-slate-50 min-h-screen">

    <!-- HEADER & ACTION -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h1 class="text-lg font-bold text-slate-900">Input Pre-Order Bahan Dapur</h1>
            <p class="text-xs text-slate-500">Perencanaan kebutuhan bahan baku harian/mingguan per unit dapur.</p>
        </div>

        <!-- Dropdown Dapur Dinamis & Filter Mingguan -->
        <form method="GET" action="{{ route('pre_order.index') }}" class="flex flex-wrap items-center gap-3">
            <div>
                <select name="dapur_id" onchange="this.form.submit()" class="px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 cursor-pointer">
                    @foreach($dapurs as $dapur)
                        <option value="{{ $dapur->id }}" {{ $selectedDapurId == $dapur->id ? 'selected' : '' }}>
                            Dapur {{ $dapur->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
                <a href="{{ route('pre_order.index', ['dapur_id' => $selectedDapurId, 'week' => $weekOffset - 1]) }}" class="px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-white rounded-lg transition">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <span class="px-3 py-1 text-xs font-extrabold text-blue-600 bg-white rounded-lg shadow-xs">
                    {{ $startOfWeek->format('d M') }} - {{ $endOfWeek->format('d M Y') }}
                </span>
                <a href="{{ route('pre_order.index', ['dapur_id' => $selectedDapurId, 'week' => $weekOffset + 1]) }}" class="px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-white rounded-lg transition">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- GRID 7 HARI -->
    <div class="grid grid-cols-1 md:grid-cols-7 gap-4">
        @foreach($weekDays as $day)
            <div class="bg-white rounded-2xl border {{ $day['is_today'] ? 'border-blue-500 ring-2 ring-blue-100' : 'border-slate-200/80' }} p-4 flex flex-col justify-between">
                <div>
                    <!-- Header Hari -->
                    <div class="text-center border-b border-slate-100 pb-3 mb-3">
                        <span class="block text-[10px] font-extrabold uppercase tracking-wider {{ $day['is_today'] ? 'text-blue-600' : 'text-slate-400' }}">
                            {{ $day['day_name'] }}
                        </span>
                        <span class="text-xs font-black text-slate-800">{{ $day['formatted'] }}</span>
                    </div>

                    <!-- List Bahan -->
                    <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                        @forelse($day['items'] as $item)
                            <div class="p-2.5 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-between text-xs group">
                                <div>
                                    <p class="font-bold text-slate-800">{{ $item->item->name ?? '-' }}</p>
                                    <p class="text-[10px] text-slate-500 font-medium">{{ (float) $item->quantity }} {{ $item->unit }}</p>
                                </div>
                                
                                <!-- Tombol Hapus Bahan -->
                                <form action="{{ route('pre_order.destroy', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            onclick="confirmDeleteBahan(this)" 
                                            class="text-slate-400 hover:text-red-500 p-1 transition cursor-pointer" 
                                            title="Hapus Bahan">
                                        <i class="fas fa-times text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-[11px] text-center text-slate-400 italic py-6">Belum ada bahan</p>
                        @endforelse
                    </div>
                </div>

                <!-- Tombol Tambah Bahan -->
                <button type="button" onclick="openAddModal('{{ $day['date'] }}', '{{ $day['day_name'] }}, {{ $day['formatted'] }}')" class="mt-4 w-full py-2 bg-blue-50 hover:bg-blue-100 text-blue-600 font-bold text-xs rounded-xl transition flex items-center justify-center gap-1.5">
                    <i class="fas fa-plus text-[10px]"></i> Tambah Bahan
                </button>
            </div>
        @endforeach
    </div>
</div>

<!-- MODAL TAMBAH BAHAN -->
<div id="addModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-xl border border-slate-100">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Tambah Bahan Pre-Order</h3>
                <p id="modalDateText" class="text-xs text-blue-600 font-semibold"></p>
            </div>
            <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="preOrderItemForm" action="{{ route('pre_order.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="dapur_id" value="{{ $selectedDapurId }}">
            <input type="hidden" id="modalOrderDate" name="order_date">

            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block font-bold text-slate-700">Pilih Barang</label>
                    <!-- Tombol Tambah Barang Baru -->
                    <button type="button" onclick="openNewItemModal()" class="text-blue-600 font-bold hover:underline flex items-center gap-1">
                        <i class="fas fa-plus-circle"></i> Barang Baru
                    </button>
                </div>
                <select id="select-item-preorder" name="item_id" required class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Barang --</option>
                    @foreach($masterItems as $masterItem)
                        <option value="{{ $masterItem->id }}">{{ $masterItem->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Merek</label>
                <input type="text" name="merek" placeholder="Contoh: Indofood / Sunpride / dll" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jumlah (Qty)</label>
                    <input type="number" step="0.01" name="quantity" required placeholder="Contoh: 100" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Satuan</label>
                    <!-- Dibuat List/Dropdown Satuan -->
                    <select name="unit" required class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-blue-500 cursor-pointer">
                        <option value="">-- Pilih Satuan --</option>
                        <option value="kg">kg (Kilogram)</option>
                        <option value="gram">gram</option>
                        <option value="liter">liter</option>
                        <option value="ml">ml (Milliliter)</option>
                        <option value="pcs">pcs (Pieces)</option>
                        <option value="ikat">ikat</option>
                        <option value="krat">krat</option>
                        <option value="pack">pack</option>
                        <option value="dus">dus / karton</option>
                        <option value="karung">karung</option>
                        <option value="botol">botol</option>
                        <option value="kaleng">kaleng</option>
                        <option value="butir">butir</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-slate-100 font-bold text-slate-600 rounded-xl">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 font-bold text-white rounded-xl hover:bg-blue-700">Simpan Bahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL POPUP TAMBAH MASTER BARANG BARU (AJAX) -->
<div id="newItemModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs hidden items-center justify-center z-[60]">
    <div class="bg-white rounded-2xl p-6 w-full max-w-sm shadow-2xl border border-slate-100">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-slate-900 text-sm">Tambah Master Barang Baru</h3>
            <button type="button" onclick="closeNewItemModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="formCreateMasterItem" onsubmit="submitMasterItem(event)" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-slate-700 mb-1">Nama Barang</label>
                <input type="text" id="new_item_name" name="name" required placeholder="Contoh: Daging Ayam Fillet" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1">Kategori Barang</label>
                <select id="new_item_category_id" name="category_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl font-medium focus:ring-2 focus:ring-blue-500">
                    <option value="">-- Pilih Kategori (Opsional) --</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeNewItemModal()" class="px-4 py-2 bg-slate-100 font-bold text-slate-600 rounded-xl">Batal</button>
                <button type="submit" id="btnSubmitItem" class="px-4 py-2 bg-blue-600 font-bold text-white rounded-xl hover:bg-blue-700">Tambah Barang</button>
            </div>
        </form>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let tomSelectInstance;
    document.addEventListener('DOMContentLoaded', function () {
        tomSelectInstance = new TomSelect('#select-item-preorder', {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "-- Ketik atau Pilih Barang --"
        });

        document.getElementById('preOrderItemForm').addEventListener('submit', submitPreOrderItem);
    });

    function openAddModal(dateStr, formattedText) {
        document.getElementById('modalOrderDate').value = dateStr;
        document.getElementById('modalDateText').innerText = formattedText;
        document.getElementById('addModal').classList.remove('hidden');
        document.getElementById('addModal').classList.add('flex');
    }

    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
        document.getElementById('addModal').classList.remove('flex');
    }

    async function submitPreOrderItem(event) {
        event.preventDefault();

        const form = event.currentTarget;
        const submitButton = form.querySelector('button[type="submit"]');
        const formData = new FormData(form);

        submitButton.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                },
                body: formData,
            });
            const data = await response.json();

            if (!response.ok) {
                const message = data.message || Object.values(data.errors || {}).flat().join('\n') || 'Gagal menyimpan bahan.';
                throw new Error(message);
            }

            form.querySelector('[name="merek"]').value = '';
            form.querySelector('[name="quantity"]').value = '';
            form.querySelector('[name="unit"]').value = '';
            tomSelectInstance.clear();
            form.querySelector('[name="item_id"]').focus();
        } catch (error) {
            Swal.fire({ icon: 'error', title: 'Gagal menyimpan', text: error.message });
        } finally {
            submitButton.disabled = false;
        }
    }

    // Modal Tambah Barang Baru
    function openNewItemModal() {
        document.getElementById('new_item_name').value = '';
        document.getElementById('newItemModal').classList.remove('hidden');
        document.getElementById('newItemModal').classList.add('flex');
    }

    function closeNewItemModal() {
        document.getElementById('newItemModal').classList.add('hidden');
        document.getElementById('newItemModal').classList.remove('flex');
    }

    // Submit Barang Baru via AJAX
    function submitMasterItem(e) {
    e.preventDefault();
    
    const itemNameInput = document.getElementById('new_item_name');
    const itemCategoryInput = document.getElementById('new_item_category_id');

    const itemName = itemNameInput ? itemNameInput.value.trim() : '';
    // Pastikan jika value kosong, dikirim sebagai null
    const categoryId = (itemCategoryInput && itemCategoryInput.value !== '') ? itemCategoryInput.value : null;

    if (!itemName) {
        Swal.fire('Peringatan', 'Nama barang wajib diisi!', 'warning');
        return;
    }

    const btn = document.getElementById('btnSubmitItem');
    if (btn) {
        btn.disabled = true;
        btn.innerText = 'Menyimpan...';
    }

    fetch("{{ route('items.store_ajax') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ 
            name: itemName, 
            category_id: categoryId 
        })
    })
    .then(res => res.json())
    .then(data => {
        if (btn) {
            btn.disabled = false;
            btn.innerText = 'Tambah Barang';
        }

        if (data && data.success) {
            const newItemId = String(data.item.id);
            const newItemName = data.item.name;

            // -------------------------------------------------------------
            // LANGKAH A: Update Elemen Native <select> Terlebih Dahulu
            // -------------------------------------------------------------
            const selectEl = document.getElementById('select-item-preorder');
            if (selectEl) {
                // Buat option HTML baru
                const option = new Option(newItemName, newItemId, true, true);
                selectEl.add(option);
            }

            // -------------------------------------------------------------
            // LANGKAH B: Paksa Update UI TomSelect (Ambil Langsung dari Elemen)
            // -------------------------------------------------------------
            // Mengambil instance TomSelect yang terikat langsung pada element DOM
            const tomInstance = selectEl ? selectEl.tomselect : (window.tomSelectInstance || null);

            if (tomInstance) {
                // 1. Tambah option baru ke instance TomSelect
                tomInstance.addOption({
                    value: newItemId,
                    text: newItemName
                });
                // 2. Paksa sinkronisasi UI
                tomInstance.sync();
                tomInstance.refreshOptions(false);
                // 3. Pilih item baru secara otomatis
                tomInstance.setValue(newItemId);
            }

            // Clear input modal
            if (itemNameInput) itemNameInput.value = '';
            if (itemCategoryInput) itemCategoryInput.value = '';

            // Tutup Modal Tambah Barang
            if (typeof closeNewItemModal === 'function') {
                closeNewItemModal();
            }

            // Tampilkan Alert Sukses
            Swal.fire({
                icon: 'info',
                title: 'Barang Berhasil Disimpan!',
                html: `<p class="text-xs text-slate-600 mt-2">${data.disclaimer}</p>`,
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#2563eb'
            });

        } else {
            Swal.fire('Gagal', (data && data.message) || 'Gagal menambahkan barang', 'error');
        }
    })
    .catch(err => {
        if (btn) {
            btn.disabled = false;
            btn.innerText = 'Tambah Barang';
        }
        console.error('AJAX Error:', err);
        Swal.fire('Error', 'Terjadi kesalahan sistem saat menyimpan barang', 'error');
    });
}

    function confirmDeleteBahan(button) {
        const form = button.closest('form');

        Swal.fire({
            title: 'Hapus Bahan Ini?',
            text: "Bahan yang dihapus akan hilang dari daftar pre-order!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Merah
            cancelButtonColor: '#64748b',  // Slate
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl shadow-xl',
                confirmButton: 'px-4 py-2 text-sm font-semibold rounded-lg',
                cancelButton: 'px-4 py-2 text-sm font-semibold rounded-lg'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endsection