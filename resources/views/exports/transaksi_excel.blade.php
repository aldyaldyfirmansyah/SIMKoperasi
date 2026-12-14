<table>
    <thead>
        <tr>
            <th colspan="5" style="font-size: 14px; font-weight: bold; text-align: left;">REKAP HARGA TRANSAKSI BELANJA</th>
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
            <th>NAMA BARANG</th>
            <th>JUMLAH</th>
            <th>HARGA SATUAN (RP)</th>
            <th>TOTAL HARGA</th>
        </tr>
    </thead>
    <tbody>
        @php $grandTotal = 0; @endphp
        @forelse($preOrders as $po)
            @php
                $qty = (float)($po->quantity ?? 0);
                $price = (float)($po->price ?? 0);
                $total = $qty * $price;
                $grandTotal += $total;
            @endphp
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>
                    {{ optional($po->item)->name ?? 'Barang Tidak Ditemukan' }}
                </td>
                <td style="text-align: center;">
                    {{ $qty }} {{ $po->unit ?? optional($po->item)->unit ?? 'pcs' }}
                </td>
                <td style="text-align: center;">
                    {{ $price }}
                </td>
                <td style="text-align: center;">
                    {{ $total }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align: center;">Belum Ada Item Pre-Order</td>
            </tr>
        @endforelse
    </tbody>
    @if($preOrders->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="4" style="text-align: center; font-weight: bold;">TOTAL KESELURUHAN (GRAND TOTAL):</td>
                <td style="text-align: center; font-weight: bold;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    @endif
</table>