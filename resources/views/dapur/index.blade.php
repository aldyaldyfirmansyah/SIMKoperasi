@extends('layouts.app')

@section('content')
<div class="p-6 bg-slate-50 min-h-screen text-slate-800">
    
    <!-- HEADER HALAMAN -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-wide flex items-center gap-2">
                <i class="fas fa-utensils text-blue-600"></i> Manajemen Dapur
            </h1>
            <p class="text-xs text-slate-500 mt-1">Pengelolaan unit dapur.</p>
        </div>

        <!-- Tombol Tambah Dapur -->
        <button onclick="toggleModal('modalTambah')" class="flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-blue-500/20 cursor-pointer">
            <i class="fas fa-plus"></i> Tambah Unit Dapur
        </button>
    </div>

    <!-- ALERT NOTIFIKASI BERHASIL -->
    @if(session('success'))
        <div id="toast-success" class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs font-semibold flex items-center justify-between shadow-sm transition-all duration-500 opacity-100">
            <span><i class="fas fa-circle-check mr-2 text-emerald-500"></i>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 font-bold">&times;</button>
        </div>
    @endif

    <!-- ALERT ERROR VALIDASI -->
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-xs font-semibold shadow-sm">
            <div class="flex items-center gap-2 mb-1 font-bold">
                <i class="fas fa-triangle-exclamation text-red-500"></i> Terjadi Kesalahan Input:
            </div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- TABEL DATA DAPUR -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-100 text-slate-700 uppercase font-extrabold border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">#</th>
                        <th class="py-3.5 px-4">Kode Dapur</th>
                        <th class="py-3.5 px-4">ID-SPPG</th>
                        <th class="py-3.5 px-4">Nama Dapur</th>
                        <th class="py-3.5 px-4">Lokasi</th>
                        <th class="py-3.5 px-4 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($dapurs as $index => $dapur)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3.5 px-4 text-center font-bold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded bg-slate-100 font-mono text-slate-700 font-bold border border-slate-200">
                                    {{ $dapur->code ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-mono font-bold border border-blue-100">
                                    {{ $dapur->sppg_id ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-900 font-bold">
                                {{ $dapur->name ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                            @if($dapur->location && $dapur->location != '-')
                                <!-- LINK KE GOOGLE MAPS -->
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($dapur->location) }}" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                title="Buka lokasi di Google Maps"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 hover:bg-red-50 text-slate-700 hover:text-red-600 border border-slate-200 hover:border-red-200 transition-all font-medium group cursor-pointer">
                                    <i class="fas fa-location-dot text-[10px] text-red-500 group-hover:scale-125 transition-transform"></i>
                                    <span>{{ $dapur->location }}</span>
                                    <i class="fas fa-arrow-up-right-from-square text-[9px] text-slate-400 group-hover:text-red-500 ml-0.5"></i>
                                </a>
                            @else
                                <!-- TAMPILAN JIKA LOKASI KOSONG / '-' -->
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-slate-100 text-slate-400 border border-slate-200">
                                    <i class="fas fa-location-dot text-[10px] text-slate-300"></i>
                                    -
                                </span>
                            @endif
                        </td>
                            <td class="py-3.5 px-4 text-center space-x-1">
                                <!-- Tombol Edit -->
                                <button type="button" 
                                    data-id="{{ $dapur->id }}"
                                    data-code="{{ $dapur->code }}"
                                    data-sppg="{{ $dapur->sppg_id ?? '' }}"
                                    data-name="{{ $dapur->name }}"
                                    data-location="{{ $dapur->location ?? '' }}"
                                    onclick="openEditModalFromButton(this)"
                                    class="p-2 bg-amber-50 hover:bg-amber-100 text-amber-600 rounded-lg transition-colors border border-amber-200 cursor-pointer" title="Edit">
                                    <i class="fas fa-pen-to-square"></i>
                                </button>
                                
                                <!-- Tombol Hapus -->
                                <form action="{{ route('dapur.index') }}/{{ $dapur->id }}" method="POST" class="inline-block form-delete-dapur">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            onclick="confirmDelete(this)"
                                            class="p-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg transition-colors cursor-pointer border border-red-200" 
                                            title="Hapus">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                <i class="fas fa-utensils text-3xl mb-2 block text-slate-300"></i>
                                Belum ada data dapur. Klik tombol "Tambah Unit Dapur" untuk membuat data baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH DAPUR -->
<div id="modalTambah" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs hidden">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-md p-6 shadow-2xl relative">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fas fa-plus text-blue-600"></i> Tambah Unit Dapur
            </h3>
            <button onclick="toggleModal('modalTambah')" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
        </div>

        <form action="{{ route('dapur.store') }}" method="POST" class="space-y-4">
            @csrf
            <!-- Field Kode Dapur (Otomatis) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Dapur</label>
                <input type="text" value="(Otomatis Dibuat Oleh Sistem)" disabled 
                    class="w-full px-3.5 py-2 bg-slate-100 border border-slate-200 rounded-xl text-xs text-slate-400 cursor-not-allowed select-none font-medium">
            </div>

            <!-- Field ID SPPG -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ID SPPG <span class="text-slate-400 font-normal">(Opsional)</span></label>
                <input type="text" name="sppg_id" placeholder="Contoh: SPPG-001" 
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white transition-colors">
            </div>

            <!-- Field Nama Dapur -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Dapur <span class="text-red-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Kitchen Patrang / Dapur Utama" 
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-blue-500 focus:bg-white transition-colors">
            </div>

            <!-- INPUT LOKASI & PETA -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Lokasi di Peta / Ketik Alamat <span class="text-red-500">*</span></label>
                <input type="text" id="input_location_tambah" name="location" required placeholder="Klik titik di peta atau ketik alamat..." 
                    class="w-full px-3.5 py-2 mb-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-blue-500">
                
                <!-- CONTAINER PETA INTERAKTIF -->
                <div id="mapTambah" class="w-full h-48 rounded-xl border border-slate-300 z-10"></div>
                <p class="text-[10px] text-slate-400 mt-1">*Klik pada peta untuk menentukan lokasi secara presisi.</p>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="toggleModal('modalTambah')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-colors shadow-md shadow-blue-500/20">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT DAPUR -->
<div id="modalEdit" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs hidden">
    <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-md p-6 shadow-2xl relative">
        <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fas fa-pen-to-square text-amber-500"></i> Edit Unit Dapur
            </h3>
            <button onclick="toggleModal('modalEdit')" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
        </div>

        <form id="formEditDapur" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Dapur <span class="text-red-500">*</span></label>
                <input type="text" id="edit_code" name="code" required 
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white transition-colors">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">ID SPPG</label>
                <input type="text" id="edit_sppg_id" name="sppg_id" placeholder="Contoh: SPPG-001" 
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white transition-colors">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Dapur <span class="text-red-500">*</span></label>
                <input type="text" id="edit_name" name="name" required 
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-amber-500 focus:bg-white transition-colors">
            </div>
            <!-- INPUT LOKASI & PETA EDIT -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi / Pilih di Peta <span class="text-red-500">*</span></label>
                <input type="text" id="edit_location" name="location" required 
                    placeholder="Klik titik di peta atau ketik alamat..." 
                    class="w-full px-3.5 py-2 mb-2 bg-slate-50 border border-slate-300 rounded-xl text-xs text-slate-900 focus:outline-none focus:border-amber-500">
                
                <!-- CONTAINER PETA INTERAKTIF EDIT -->
                <div id="mapEdit" class="w-full h-44 rounded-xl border border-slate-300 z-10"></div>
                <p class="text-[10px] text-slate-400 mt-1">*Klik pada peta untuk mengubah atau memperbarui posisi lokasi.</p>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="toggleModal('modalEdit')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">Batal</button>
                <button type="submit" class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold transition-colors shadow-md shadow-amber-500/20">Update Data</button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT MODAL -->
 <!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.toggle('hidden');
    }

    function openEditModal(id, code, name, lokasi) {
        document.getElementById('formEditDapur').action = `/dapur/${id}`;
        document.getElementById('edit_code').value = (code && code !== 'null') ? code : '';
        document.getElementById('edit_name').value = (name && name !== 'null') ? name : '';
        document.getElementById('edit_location').value = (location && location !== 'null') ? location : '';
        toggleModal('modalEdit');
    }

    document.addEventListener("DOMContentLoaded", function () {
        const toast = document.getElementById('toast-success');
        if (toast) {
            setTimeout(() => {
                toast.classList.add('opacity-0', '-translate-y-2');
                setTimeout(() => toast.remove(), 500); // Hapus elemen dari DOM setelah animasi fade-out
            }, 3000); // Delay 3000ms = 3 detik
        }
    });

    let mapTambah, markerTambah, mapEdit, markerEdit;

    function initMapTambah() {
        if (mapTambah) return; // Mencegah inisialisasi ulang

        // Posisi Awal Peta (Default: Jember / Sesuaikan koordinat daerahmu)
        const defaultLat = -8.172115;
        const defaultLng = 113.700710;

        mapTambah = L.map('mapTambah').setView([defaultLat, defaultLng], 13);

        // Load Tile dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(mapTambah);

        // Tambahkan Marker dasar
        markerTambah = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(mapTambah);

        // Event Klik pada Peta
        mapTambah.on('click', function(e) {
            const { lat, lng } = e.latlng;
            updateMarkerAndLocation(lat, lng);
        });

        // Event Drag Marker
        markerTambah.on('dragend', function(e) {
            const { lat, lng } = e.target.getLatLng();
            updateMarkerAndLocation(lat, lng);
        });
    }

    // Fungsi Ambil Alamat dari Koordinat (Reverse Geocoding)
    function updateMarkerAndLocation(lat, lng) {
        markerTambah.setLatLng([lat, lng]);
        
        // Mengambil nama lokasi dari koordinat
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.display_name) {
                    document.getElementById('input_location_tambah').value = data.display_name;
                } else {
                    document.getElementById('input_location_tambah').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                }
            })
            .catch(() => {
                document.getElementById('input_location_tambah').value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            });
    }

    function initMapEdit() {
        if (mapEdit) return;

        const defaultLat = -8.172115;
        const defaultLng = 113.700710;

        mapEdit = L.map('mapEdit').setView([defaultLat, defaultLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(mapEdit);

        markerEdit = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(mapEdit);

        mapEdit.on('click', function(e) {
            updateMarkerEdit(e.latlng.lat, e.latlng.lng);
        });

        markerEdit.on('dragend', function(e) {
            const { lat, lng } = e.target.getLatLng();
            updateMarkerEdit(lat, lng);
        });
    }

    function updateMarkerEdit(lat, lng) {
        if (markerEdit) markerEdit.setLatLng([lat, lng]);
        const inputLokasi = document.getElementById('edit_location');

        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.display_name) {
                    inputLokasi.value = data.display_name;
                } else {
                    inputLokasi.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                }
            })
            .catch(() => {
                inputLokasi.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            });
    }

    // FUNGSI MEMBUKA MODAL EDIT & MENGISI DATA
    function openEditModalFromButton(button) {
        // 1. Ambil data dari atribut tombol
        const id = button.getAttribute('data-id');
        const code = button.getAttribute('data-code');
        const sppg = button.getAttribute('data-sppg');
        const name = button.getAttribute('data-name');
        const location = button.getAttribute('data-location');

        // 2. Set action URL untuk Form Update
        document.getElementById('formEditDapur').action = `/dapur/${id}`;

        // 3. Isikan nilai ke masing-masing input form
        document.getElementById('edit_code').value = code || '';
        document.getElementById('edit_sppg_id').value = (sppg && sppg !== 'null') ? sppg : '';
        document.getElementById('edit_name').value = name || '';
        
        // Pastikan jika lokasi '-'/kosong, input jadi string kosong
        const lokasiClean = (location && location !== '-') ? location : '';
        document.getElementById('edit_location').value = lokasiClean;

        // 4. Buka Modal
        toggleModal('modalEdit');

        // 5. Render Ulang Peta agar Pas dengan Ukuran Modal
        setTimeout(() => {
            initMapEdit();
            if (mapEdit) {
                mapEdit.invalidateSize();
            }
        }, 200);
    }

    // Perbarui fungsi toggleModal agar peta dirender dengan baik saat modal dibuka
    function toggleModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.toggle('hidden');

        if (modalId === 'modalTambah' && !modal.classList.contains('hidden')) {
            setTimeout(() => {
                initMapTambah();
                mapTambah.invalidateSize(); // Memastikan ukuran peta menyesuaikan modal
            }, 200);
        }
    }

    // FUNGSI KONFIRMASI HAPUS DENGAN SWEETALERT2
    function confirmDelete(button) {
        const form = button.closest('form');

        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data dapur yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', // Warna Merah (Tailwind red-500)
            cancelButtonColor: '#64748b',  // Warna Slate (Tailwind slate-500)
            confirmButtonText: 'Ya, Hapus!',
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