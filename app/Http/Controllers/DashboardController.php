<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ListBelanja;
use App\Models\PreOrderItem;
use App\Models\Supplier;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $tahun = (int) $request->get('tahun', now()->year);
        $bulanInput = $request->get('bulan', 'all');
        $bulan = $bulanInput === 'all' ? 'all' : max(1, min(12, (int) $bulanInput));

        $transaksiPeriode = Transaction::query()->whereYear('transaction_date', $tahun);

        if ($bulan !== 'all') {
            $transaksiPeriode->whereMonth('transaction_date', $bulan);
        }

        $barangMasukCount = (clone $transaksiPeriode)->where('type', 'in')->sum('quantity');
        $barangKeluarCount = (clone $transaksiPeriode)->where('type', 'out')->sum('quantity');
        $totalBarang = Item::count();
        $totalSupplier = Supplier::count();
        $totalTransaksiPeriode = (clone $transaksiPeriode)->count();
        $totalListBelanja = ListBelanja::count();
        $stokHabis = Item::where('stock', '<=', 0)->count();
        $stokMenipis = Item::whereBetween('stock', [1, 5])->count();
        $stokAman = Item::where('stock', '>', 5)->count();

        $monthlyTransactions = [];
        $transactionLabels = [];

        if ($bulan === 'all') {
            $countsByMonth = Transaction::query()
                ->selectRaw('MONTH(transaction_date) as periode, COUNT(*) as total')
                ->whereYear('transaction_date', $tahun)
                ->groupBy('periode')
                ->pluck('total', 'periode');

            $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            for ($m = 1; $m <= 12; $m++) {
                $monthlyTransactions[] = (int) ($countsByMonth[$m] ?? 0);
                $transactionLabels[] = $namaBulan[$m - 1];
            }
        } else {
            $countsByDay = Transaction::query()
                ->selectRaw('DAY(transaction_date) as periode, COUNT(*) as total')
                ->whereYear('transaction_date', $tahun)
                ->whereMonth('transaction_date', $bulan)
                ->groupBy('periode')
                ->pluck('total', 'periode');

            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

            for ($d = 1; $d <= $daysInMonth; $d++) {
                $monthlyTransactions[] = (int) ($countsByDay[$d] ?? 0);
                $transactionLabels[] = $d;
            }
        }

        $barangKeluarTerbanyak = (clone $transaksiPeriode)
            ->where('type', 'out')
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->with('item:id,name')
            ->groupBy('item_id')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        $aktivitasAdmin = (clone $transaksiPeriode)
            ->whereNotNull('user_id')
            ->select('user_id', DB::raw('COUNT(*) as total_transactions'))
            ->with('user:id,name')
            ->groupBy('user_id')
            ->orderByDesc('total_transactions')
            ->limit(5)
            ->get();

        $recentListBelanja = ListBelanja::with(['preOrderItem.item', 'item', 'preOrder.dapur', 'orderedBy'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        $top5BelanjanTerbanyak = PreOrderItem::select(
            'pre_order_items.item_id',
            DB::raw('COUNT(*) as frekuensi'),
            'pre_order_items.item_name',
            'items.name'
        )
            ->leftJoin('items', 'pre_order_items.item_id', '=', 'items.id')
            ->groupBy('pre_order_items.item_id', 'pre_order_items.item_name', 'items.name')
            ->orderByDesc('frekuensi')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'barangMasukCount' => $barangMasukCount,
            'barangKeluarCount' => $barangKeluarCount,
            'totalBarang' => $totalBarang,
            'totalSupplier' => $totalSupplier,
            'totalTransaksiPeriode' => $totalTransaksiPeriode,
            'totalListBelanja' => $totalListBelanja,
            'stokHabis' => $stokHabis,
            'stokMenipis' => $stokMenipis,
            'stokAman' => $stokAman,
            'monthlyTransactions' => $monthlyTransactions,
            'transactionLabels' => $transactionLabels,
            'barangKeluarLabels' => $barangKeluarTerbanyak->map(fn ($transaksi) => $transaksi->item?->name ?? 'Barang dihapus')->values(),
            'barangKeluarData' => $barangKeluarTerbanyak->pluck('total_quantity')->values(),
            'adminLabels' => $aktivitasAdmin->map(fn ($transaksi) => $transaksi->user?->name ?? 'Pengguna dihapus')->values(),
            'adminData' => $aktivitasAdmin->pluck('total_transactions')->values(),
            'recentListBelanja' => $recentListBelanja,
            'top5BelanjanLabels' => $top5BelanjanTerbanyak->map(fn ($po) => $po->item_name ?? $po->name ?? 'Item ID: ' . $po->item_id)->values(),
            'top5BelanjanData' => $top5BelanjanTerbanyak->pluck('frekuensi')->values(),
        ]);
    }
}