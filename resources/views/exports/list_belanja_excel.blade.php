<table>
    <thead>
        <tr>
            <th colspan="5" style="font-size: 14px; font-weight: bold; text-align: left;">REKAP LIST BELANJA</th>
        </tr>
        <tr>
            <th colspan="5" style="font-weight: bold; text-align: left;">Nama Dapur: {{ optional($dapur)->name ?? 'Semua Dapur' }}</th>
        </tr>
        <tr>
            <th colspan="5" style="font-weight: bold; text-align: left;">Tanggal: {{ date('d-m-Y', strtotime($date)) }}</th>
        </tr>
        <tr><th colspan="5"></th></tr>
        <tr style="background-color: #f1f5f9;">
            <th>NO</th>
            <th>NAMA BAHAN</th>
            <th>MEREK</th>
            <th>TOTAL</th>
            <th>STATUS TRACKING</th>
            <th>USER / ROLE</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rekapBelanja as $po)
            
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>
                    <b>{{ $po['item_name'] ?? 'Barang Tidak Ditemukan' }}</b>
                </td>
                <td style="text-align: center;">
                    {{ $po['merek'] ?? '-' }}
                </td>
                <td style="text-align: center;">
                    {{ (float)($po['total_qty'] ?? 0) }} {{ $po['unit'] ?? 'pcs' }}
                </td>
                <td style="text-align: center;">
                    {{ $po['status'] ?? 'Belum Di-order' }}
                </td>
                <td style="text-align: center;">
                    {{ $po['user'] ?? 'Sistem' }} ({{ ucfirst($po['role'] ?? 'Dapur') }})
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data belanja</td>
            </tr>
        @endforelse
    </tbody>
</table>