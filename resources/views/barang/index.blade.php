@extends('layouts.app')

@section('page_title', $activeCategory ? 'Kategori: ' . $activeCategory->name : 'Semua Barang - KREATINDO')

@section('content')

{{-- PANGGIL KOMPONEN TOAST DI SINI --}}
<x-toast-alert />

<div x-data="{ openModal: false, openDeleteModal: false, deleteUrl: '', deleteItemName: '' }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    {{-- 1. Banner Header Kategori --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center p-2 border border-slate-200 shrink-0">
                <img src="/images/logo.png" alt="KREATINDO" class="w-full h-full object-contain rounded-lg">
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">PT. PUSAT KREATIF INDONESIA</p>
                <h2 class="text-xl font-bold text-slate-900 mt-0.5 flex items-center gap-2">
                    Kategori: 
                    <span class="text-indigo-600 capitalize">
                        {{ $activeCategory ? $activeCategory->name : 'Semua Barang' }}
                    </span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan performa dan kelola ketersediaan stok barang harian.</p>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @if(Route::has('categories.export'))
                <a href="{{ route('categories.export') }}" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl border border-slate-200 transition flex items-center gap-2 shadow-2xs">
                    <i class="fas fa-file-excel text-emerald-600 text-sm"></i> Ekspor Excel
                </a>
            @else
                <button type="button" onclick="alert('Fitur Ekspor Excel belum terhubung ke Controller.')" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl border border-slate-200 transition flex items-center gap-2 shadow-2xs">
                    <i class="fas fa-file-excel text-emerald-600 text-sm"></i> Ekspor Excel
                </button>
            @endif

            <button @click="openModal = true" type="button" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-xs transition flex items-center gap-2 cursor-pointer">
                <i class="fas fa-plus text-slate-300 text-xs"></i> Tambah Barang
            </button>
        </div>
    </div>

    {{-- 2. Form Filter & Pencarian --}}
<div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
    <form action="{{ route('barang.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        
        <!-- Input Search -->
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}" 
                   placeholder="Cari nama atau deskripsi barang..." 
                   class="w-full pl-9 pr-4 py-2 bg-slate-50/50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
        </div>

        <div class="flex items-center gap-2">
            <!-- Dropdown Filter Kategori (Langsung submit saat diubah) -->
            <select name="category" onchange="this.form.submit()" class="bg-slate-50/50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (request('category') == $cat->id || ($activeCategory && $activeCategory->id == $cat->id)) ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>

            <!-- Tombol Cari -->
            <button type="submit" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-medium rounded-xl transition cursor-pointer">
                Cari
            </button>

            <!-- Tombol Reset -->
            @if(request('search') || request('category') || $categorySlug)
                <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-medium rounded-xl transition flex items-center gap-1.5 shrink-0" title="Reset Filter">
                    <i class="fas fa-rotate-left text-xs"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

    {{-- 3. Tabel Data Barang --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3.5 px-4 text-center w-12">#</th>
                        <th class="py-3.5 px-4">Nama Barang</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-4">Harga Satuan</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                    @forelse($barangs as $index => $item)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-medium">{{ $barangs->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-slate-900">{{ $item->name }}</div>
                                @if($item->notes)
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ Str::limit($item->notes, 35) }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[11px] font-medium border border-slate-200">
                                    {{ ucfirst($item->category->name ?? 'Uncategorized') }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center font-bold {{ $item->stock <= 5 ? 'text-rose-600' : 'text-slate-800' }}">
                                {{ $item->stock }} <span class="text-[10px] font-normal text-slate-400 uppercase">{{ $item->unit }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-medium">Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button type="button" 
                                            @click="openDeleteModal = true; deleteUrl = '{{ route('barang.destroy', $item->id) }}'; deleteItemName = '{{ addslashes($item->name) }}'" 
                                            class="p-1.5 hover:bg-rose-50 text-rose-600 rounded-lg transition cursor-pointer" 
                                            title="Hapus Barang">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400 mb-3">
                                        <i class="fas fa-box-open text-xl"></i>
                                    </div>
                                    <h4 class="text-xs font-bold text-slate-800">Belum Ada Data Barang</h4>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Tidak ada barang yang terdaftar pada kategori ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($barangs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $barangs->links() }}
            </div>
        @endif
    </div>

    {{-- 4. Modal Tambah Barang --}}
    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="openModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="openModal = false" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity"></div>

        <div class="min-h-full flex items-center justify-center p-4">
            <div x-show="openModal" x-transition:enter="transition ease-out duration-200 transform" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150 transform" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative bg-white rounded-2xl shadow-xl w-full max-w-lg border border-slate-200 overflow-hidden">
                
                <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-7 h-7 bg-white/10 rounded-lg flex items-center justify-center p-1">
                            <img src="/images/logo.png" alt="KREATINDO" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h3 class="text-xs font-bold">Form Tambah Barang</h3>
                            <p class="text-[10px] text-slate-300">PT. Pusat Kreatif Indonesia</p>
                        </div>
                    </div>
                    <button @click="openModal = false" type="button" class="text-slate-400 hover:text-white transition">
                        <i class="fas fa-xmark text-sm"></i>
                    </button>
                </div>

                <form action="{{ route('barang.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                        <input type="text" name="name" required placeholder="Masukkan nama barang..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                            <select name="category_id" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                                <option value="">-- Pilih --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $activeCategory && $activeCategory->id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                            <input type="text" name="unit" placeholder="Pcs / Kg / Botol" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Awal</label>
                            <input type="number" min="0" name="stock" required placeholder="0" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                            <input type="number" min="0" name="price" required placeholder="15000" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        </div>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100 mt-4">
                        <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl shadow-xs transition cursor-pointer flex items-center gap-1.5">
                            <i class="fas fa-save text-xs"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- 5. Modal Konfirmasi Hapus --}}
    <div x-show="openDeleteModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div x-show="openDeleteModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="openDeleteModal = false" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs"></div>

        <div class="min-h-full flex items-center justify-center p-4 text-center">
            <div x-show="openDeleteModal" x-transition:enter="transition ease-out duration-200 transform" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150 transform" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="relative rounded-2xl bg-white text-center p-6 shadow-xl w-full max-w-sm border border-slate-200">
                <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center mx-auto mb-3 border border-rose-100">
                    <i class="fas fa-trash-can text-lg"></i>
                </div>
                
                <h3 class="text-sm font-bold text-slate-800">Hapus Barang?</h3>
                <p class="text-xs text-slate-500 mt-1 mb-5">
                    Apakah Anda yakin ingin menghapus <span class="font-semibold text-slate-800" x-text="deleteItemName"></span>? Tindakan ini tidak dapat dibatalkan.
                </p>

                <form :action="deleteUrl" method="POST" class="flex items-center justify-center gap-2">
                    @csrf
                    @method('DELETE')
                    <button @click="openDeleteModal = false" type="button" class="w-full py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="w-full py-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs rounded-xl shadow-xs transition cursor-pointer">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection