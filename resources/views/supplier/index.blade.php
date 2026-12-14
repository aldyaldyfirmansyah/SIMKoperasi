@extends(file_exists(resource_path('views/layouts/app.blade.php')) ? 'layouts.app' : 'dashboard')

@section('page_title', 'Master Supplier')

@section('content')
<div class="p-4 sm:p-6 space-y-6 bg-slate-50 min-h-screen">
    <!-- Header Page -->
    <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Manajemen Supplier</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola data mitra dan supplier bahan baku dapur.</p>
        </div>
        <button onclick="openModal('addSupplierModal')" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-md shadow-blue-600/20">
            <i class="fas fa-plus text-xs"></i>
            <span>Tambah Supplier</span>
        </button>
    </div>

    <!-- Tabel Data Supplier -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <form method="GET" action="{{ route('supplier.index') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari supplier..." class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 outline-none focus:border-blue-500">
                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded-xl text-xs font-bold hover:bg-slate-900">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase font-extrabold text-[10px] border-b border-slate-100">
                    <tr>
                        <th class="py-4 px-4 text-center w-12">No</th>
                        <th class="py-4 px-6">Nama Supplier</th>
                        <th class="py-4 px-6">Kontak (Telp/WA)</th>
                        <th class="py-4 px-6">Alamat</th>
                        <th class="py-4 px-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($suppliers as $supplier)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-4 px-4 text-center font-bold text-slate-400">{{ $suppliers->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-6 font-bold text-slate-900">{{ $supplier->name }}</td>
                        <td class="py-4 px-6">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $supplier->phone) }}" target="_blank" class="inline-flex items-center gap-1.5 text-emerald-600 font-bold hover:underline">
                                <i class="fab fa-whatsapp"></i> {{ $supplier->phone }}
                            </a>
                        </td>
                        <td class="py-4 px-6 text-slate-600">{{ $supplier->address }}</td>
                        <td class="py-4 px-4 text-center space-x-1">
                            <button onclick="editSupplier({{ json_encode($supplier) }})" class="p-1.5 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition" title="Edit">
                                <i class="fas fa-pen text-xs"></i>
                            </button>
                            <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDelete({{ $supplier->id }}, '{{ addslashes($supplier->name) }}')" class="p-1.5 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            <p class="text-xs font-bold text-slate-700">Belum Ada Data Supplier</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Silakan tambahkan data supplier baru.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Supplier -->
<div id="addSupplierModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 space-y-4 shadow-xl">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-sm">Tambah Supplier Baru</h3>
            <button onclick="closeModal('addSupplierModal')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
        </div>
        <form action="{{ route('supplier.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Supplier</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-blue-500">
                @error('name') <span class="text-[10px] text-rose-500 font-bold mt-0.5 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kontak (Telp / WA)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890" 
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-blue-500">
                @error('phone') <span class="text-[10px] text-rose-500 font-bold mt-0.5 block">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat</label>
                <textarea name="address" rows="3" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-blue-500">{{ old('address') }}</textarea>
                @error('address') <span class="text-[10px] text-rose-500 font-bold mt-0.5 block">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('addSupplierModal')" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Supplier -->
<div id="editSupplierModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-md p-6 space-y-4 shadow-xl">
        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-800 text-sm">Edit Data Supplier</h3>
            <button onclick="closeModal('editSupplierModal')" class="text-slate-400 hover:text-slate-600"><i class="fas fa-xmark"></i></button>
        </div>
        <form id="editForm" method="POST" class="space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Supplier</label>
                <input type="text" id="edit_name" name="name" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kontak (Telp / WA)</label>
                <input type="text" id="edit_phone" name="phone" required 
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Alamat</label>
                <textarea id="edit_address" name="address" rows="3" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-blue-500"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal('editSupplierModal')" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl text-xs font-bold hover:bg-blue-700">Perbarui</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Pop-up Konfirmasi Hapus -->
<div id="deleteSupplierModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-sm p-6 space-y-4 shadow-xl text-center">
        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center mx-auto text-lg">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-sm">Hapus Supplier</h3>
            <p class="text-xs text-slate-500 mt-1">Apakah Anda yakin ingin menghapus supplier <span id="deleteSupplierName" class="font-bold text-slate-700"></span>?</p>
        </div>
        <form id="deleteForm" method="POST" class="flex justify-center gap-2 pt-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteSupplierModal')" class="flex-1 px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Batal</button>
            <button type="submit" class="flex-1 px-4 py-2 bg-rose-600 text-white rounded-xl text-xs font-bold hover:bg-rose-700">Ya, Hapus</button>
        </form>
    </div>
</div>

<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }
    function editSupplier(supplier) {
        document.getElementById('edit_name').value = supplier.name;
        document.getElementById('edit_phone').value = supplier.phone;
        document.getElementById('edit_address').value = supplier.address;
        document.getElementById('editForm').action = "/supplier/" + supplier.id;
        openModal('editSupplierModal');
    }
    function confirmDelete(id, name) {
        document.getElementById('deleteSupplierName').innerText = '"' + name + '"';
        document.getElementById('deleteForm').action = "/supplier/" + id;
        openModal('deleteSupplierModal');
    }
</script>
@endsection