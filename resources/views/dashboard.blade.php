@extends('layouts.app')

@section('page_title', 'Dashboard Utama')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

    <!-- 1. HERO BRANDING DASHBOARD -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center p-2 border border-slate-200 shrink-0">
                <img src="/images/logo.png" alt="KREATINDO" class="w-full h-full object-contain rounded-lg">
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">PT. PUSAT KREATIF INDONESIA</p>
                <h2 class="text-xl font-bold text-slate-900 mt-0.5 flex items-center gap-2">
                    Selamat Datang Kembali, {{ auth()->user()->name ?? 'Pengguna' }} 👋
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan aktivitas dan arus stok barang inventaris hari ini.</p>
            </div>
        </div>
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                <i class="fas fa-shield-halved"></i> Role: {{ strtoupper(auth()->user()->role ?? 'USER') }}
            </span>
        </div>
    </div>

    <!-- 2. CARD RINGKASAN STATISTIK -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Barang -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-boxes-stacked"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wider">TOTAL JENIS BARANG</p>
                <h3 class="text-2xl font-bold text-slate-950 mt-0.5">{{ number_format($totalBarang ?? 0) }}</h3>
            </div>
        </div>

        <!-- Card 2: Total Supplier -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-truck"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wider">TOTAL SUPPLIER</p>
                <h3 class="text-2xl font-bold text-slate-950 mt-0.5">{{ number_format($totalSupplier ?? 0) }}</h3>
            </div>
        </div>

        <!-- Card 3: Total Transaksi Periode -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-receipt"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wider">TOTAL TRANSAKSI</p>
                <h3 class="text-2xl font-bold text-slate-950 mt-0.5">{{ number_format($totalTransaksiPeriode ?? 0) }}</h3>
            </div>
        </div>

        <!-- Card 4: Total List Belanja -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-list-check"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wider">TOTAL LIST BELANJA</p>
                <h3 class="text-2xl font-bold text-slate-950 mt-0.5">{{ number_format($totalListBelanja ?? 0) }}</h3>
            </div>
        </div>
    </div>

    <!-- 3. GRAFIK TRANSAKSI UTAMA & FILTER -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-chart-bar text-indigo-500"></i>
                    {{ ($bulan ?? 'all') === 'all' ? 'Grafik Jumlah Transaksi per Bulan' : 'Grafik Jumlah Transaksi per Hari' }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Total frekuensi transaksi yang terjadi pada periode yang dipilih</p>
            </div>

            <!-- Form Filter Periodik Dinamis -->
            <form id="filterForm" method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2 text-xs">
                <select id="filterBulan" name="bulan" onchange="document.getElementById('filterForm').submit();" class="bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 text-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="all" {{ ($bulan ?? 'all') === 'all' ? 'selected' : '' }}>Semua Bulan (Tahunan)</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ (string) ($bulan ?? '') === (string) $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->locale('id')->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>

                <select id="filterTahun" name="tahun" onchange="document.getElementById('filterForm').submit();" class="bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 text-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @for($y = date('Y'); $y >= date('Y') - 3; $y--)
                        <option value="{{ $y }}" {{ (int) ($tahun ?? date('Y')) === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>

                <div class="hidden sm:flex items-center gap-3 ml-2 border-l border-slate-200 pl-3">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>Jumlah Transaksi</span>
                </div>
            </form>
        </div>
        <div class="relative w-full h-80">
            <canvas id="barChartUtama"></canvas>
        </div>
    </div>

    <!-- 4. MINI CHARTS / RINGKASAN TAMBAHAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <h3 class="text-xs font-semibold text-slate-900 mb-0.5">Barang Keluar Terbanyak</h3>
            <p class="text-[11px] text-slate-500 mb-3">Top 5 barang yang paling sering dikeluarkan</p>
            <div class="relative w-full h-52">
                <canvas id="barChartBarangKeluar"></canvas>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <h3 class="text-xs font-semibold text-slate-900 mb-0.5">Aktivitas Input Admin</h3>
            <p class="text-[11px] text-slate-500 mb-3">Total transaksi yang diinput per pengguna</p>
            <div class="relative w-full h-52">
                <canvas id="barChartAdmin"></canvas>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col items-center justify-center">
            <div class="text-center">
                <i class="fas fa-chart-line text-slate-300 text-4xl mb-3"></i>
                <h3 class="text-xs font-semibold text-slate-900">Grafik Dinonaktifkan</h3>
                <p class="text-[11px] text-slate-500 mt-1">Data grafik sedang tidak tersedia</p>
            </div>
        </div>
    </div>

    <!-- 5. TABEL AKTIVITAS LIST BELANJA TERBARU -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <i class="fas fa-clipboard-list text-indigo-600 text-sm"></i>
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Aktivitas Update List Belanja & Dapur Terbaru</h3>
            </div>
            <a href="{{ route('list_belanja.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 transition flex items-center gap-1">
                Buka List Belanja <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-semibold border-b border-slate-100">
                    <tr>
                        <th class="p-4 w-12 text-center">#</th>
                        <th class="p-4"><i class="fas fa-box text-indigo-500 mr-1.5"></i>Barang</th>
                        <th class="p-4"><i class="fas fa-kitchen-set text-blue-500 mr-1.5"></i>Dapur</th>
                        <th class="p-4 text-center"><i class="fas fa-tasks text-purple-500 mr-1.5"></i>Status Tracking</th>
                        <th class="p-4 text-right pr-6"><i class="fas fa-rupiah-sign text-emerald-500 mr-1.5"></i>Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentListBelanja ?? [] as $lb)
                        @php
                            $status = $lb->status ?? 'Belum Di-order';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="p-4 text-center font-semibold text-slate-400">{{ $loop->iteration }}</td>
                            <td class="p-4 font-bold text-slate-800 text-sm">
                                {{
                                    $lb->item->name ??
                                    optional($lb->preOrderItem)->item->name ??
                                    optional(optional($lb->preOrder)->item)->name ??
                                    'Nama Barang Tidak Ditemukan'
                                }}
                                <span class="block text-[10px] text-slate-400 font-normal">
                                    Satuan: {{
                                        $lb->item->unit ??
                                        optional($lb->preOrderItem)->item->unit ??
                                        '-'
                                    }}
                                </span>
                            </td>
                            <td class="p-4 font-medium text-slate-700 capitalize">
                                {{ optional(optional($lb->preOrder)->dapur)->name ?? '-' }}
                                <span class="block text-[10px] text-slate-400">Oleh: {{ optional($lb->orderedBy)->name ?? 'Sistem' }}</span>
                            </td>
                            <td class="p-4 text-center">
                                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold inline-block
                                    {{ $status === 'Sudah Di-order' ? 'bg-blue-100 text-blue-700 border border-blue-200' : '' }}
                                    {{ $status === 'Barang Sampai' ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : '' }}
                                    {{ $status === 'Barang Reject' ? 'bg-rose-100 text-rose-700 border border-rose-200' : '' }}
                                    {{ $status === 'Belum Di-order' ? 'bg-amber-100 text-amber-700 border border-amber-200' : '' }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="p-4 text-right pr-6 font-bold text-slate-800">
                                {{ $lb->price ? 'Rp ' . number_format($lb->price, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-slate-400">
                                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-2 border border-slate-100">
                                    <i class="fas fa-clipboard text-lg"></i>
                                </div>
                                <p class="text-xs font-semibold text-slate-600">Belum Ada Aktivitas List Belanja Terbaru</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 6. AKSES CEPAT MENU UTAMA -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <h3 class="text-xs font-semibold text-slate-700 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fas fa-bolt text-amber-500"></i> AKSES CEPAT MENU UTAMA
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- List Belanja -->
            <a href="{{ route('list_belanja.index') }}" class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-100/80 transition flex items-center gap-3.5 group">
                <div class="w-10 h-10 rounded-lg bg-white shadow-xs border border-slate-200/60 flex items-center justify-center text-slate-700 group-hover:text-indigo-600 transition-colors">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-slate-800 group-hover:text-indigo-600 transition-colors">List Belanja</h4>
                    <p class="text-[11px] text-slate-500">Status tracking dapur</p>
                </div>
            </a>

            <!-- Catat Transaksi -->
            <a href="{{ route('transaksi.index') }}" class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-100/80 transition flex items-center gap-3.5 group">
                <div class="w-10 h-10 rounded-lg bg-white shadow-xs border border-slate-200/60 flex items-center justify-center text-slate-700 group-hover:text-indigo-600 transition-colors">
                    <i class="fas fa-arrow-right-arrow-left"></i>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-slate-800 group-hover:text-indigo-600 transition-colors">Transaksi</h4>
                    <p class="text-[11px] text-slate-500">Catatan Satuan dan Total Semua Barang</p>
                </div>
            </a>

            <!-- Lihat Barang -->
            <a href="{{ route('barang.index') }}" class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-100/80 transition flex items-center gap-3.5 group">
                <div class="w-10 h-10 rounded-lg bg-white shadow-xs border border-slate-200/60 flex items-center justify-center text-slate-700 group-hover:text-indigo-600 transition-colors">
                    <i class="fas fa-box-archive"></i>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-slate-800 group-hover:text-indigo-600 transition-colors">Stok Barang</h4>
                    <p class="text-[11px] text-slate-500">Kelola data stok barang</p>
                </div>
            </a>

            <!-- Kelola Akun (Khusus Superadmin) -->
            @if(strtolower(auth()->user()->role ?? '') === 'superadmin')
            <a href="{{ route('users.index') }}" class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 hover:bg-slate-100/80 transition flex items-center gap-3.5 group">
                <div class="w-10 h-10 rounded-lg bg-white shadow-xs border border-slate-200/60 flex items-center justify-center text-slate-700 group-hover:text-indigo-600 transition-colors">
                    <i class="fas fa-user-gear"></i>
                </div>
                <div>
                    <h4 class="text-xs font-semibold text-slate-800 group-hover:text-indigo-600 transition-colors">Manajemen Akun</h4>
                    <p class="text-[11px] text-slate-500">Atur hak akses admin</p>
                </div>
            </a>
            @endif

        </div>
    </div>

</div>

@php
    $chartBarangKeluarLabels = $barangKeluarLabels ?? [];
    $chartBarangKeluarData = $barangKeluarData ?? [];

    $chartAdminLabels = $adminLabels ?? [];
    $chartAdminData = $adminData ?? [];
@endphp

<!-- CDN Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Chart Utama (Line Chart Jumlah Transaksi per Bulan atau Per Hari)
        const ctxUtama = document.getElementById('barChartUtama');
        if (ctxUtama) {
            new Chart(ctxUtama.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($transactionLabels ?? []),
                    datasets: [
                        {
                            label: 'Jumlah Transaksi',
                            data: @json($monthlyTransactions ?? array_fill(0, 12, 0)),
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#4f46e5',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: '#f1f5f9' }, beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        }

        // 2. Bar Chart (Barang Keluar Terbanyak)
        const ctxBarangKeluar = document.getElementById('barChartBarangKeluar');
        if (ctxBarangKeluar) {
            new Chart(ctxBarangKeluar.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($chartBarangKeluarLabels),
                    datasets: [{
                        label: 'Jumlah Keluar',
                        data: @json($chartBarangKeluarData),
                        backgroundColor: '#f59e0b',
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: '#f1f5f9' }, beginAtZero: true, ticks: { precision: 0 } },
                        y: { grid: { display: false } }
                    }
                }
            });
        }

        // 3. Bar Chart (Aktivitas Admin)
        const ctxAdmin = document.getElementById('barChartAdmin');
        if (ctxAdmin) {
            new Chart(ctxAdmin.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($chartAdminLabels),
                    datasets: [{
                        label: 'Input Transaksi',
                        data: @json($chartAdminData),
                        backgroundColor: '#6366f1',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false } },
                        y: { grid: { color: '#f1f5f9' }, beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        }
    });
</script>
@endsection