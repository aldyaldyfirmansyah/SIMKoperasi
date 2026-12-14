<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use App\Models\Item;
use App\Models\PreOrder;
use App\Models\PreOrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PreOrderController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil semua unit Dapur dari Manajemen Dapur
        $dapurs = Dapur::all();
        $selectedDapurId = $request->input('dapur_id', $dapurs->first()->id ?? 1);

        // 2. Hitung Rentang Minggu
        $weekOffset = (int) $request->input('week', 0);
        $startOfWeek = Carbon::now()->addWeeks($weekOffset)->startOfWeek();
        $endOfWeek = Carbon::now()->addWeeks($weekOffset)->endOfWeek();

        // 3. Ambil Master Barang untuk dropdown modal
        $masterItems = Item::orderBy('name')->get();

        // 4. Susun struktur 7 hari
        $weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $dateStr = $date->format('Y-m-d');

            // Ambil PreOrder Header
            $preOrder = PreOrder::where('dapur_id', $selectedDapurId)
                ->whereDate('order_date', $dateStr)
                ->first();

            $items = $preOrder ? PreOrderItem::with('item')->where('pre_order_id', $preOrder->id)->get() : collect([]);

            $weekDays[] = [
                'date' => $dateStr,
                'formatted' => $date->format('d M Y'),
                'day_name' => $date->translatedFormat('l'),
                'is_today' => $date->isToday(),
                'pre_order_id' => $preOrder->id ?? null,
                'items' => $items,
            ];
        }

        $categories = \App\Models\Category::orderBy('name')->get();

        return view('pre_order.index', compact(
            'dapurs',
            'selectedDapurId',
            'startOfWeek',
            'endOfWeek',
            'weekDays',
            'masterItems',
            'categories',
            'weekOffset'
        ));
    }

    public function create()
    {
        // Ambil semua data dapur dari database
        $dapurs = Dapur::all(); 

        return view('preorder.create', compact('dapurs'));
    }

    // Tambah/Update Bahan ke Pre-Order
    public function store(Request $request)
    {
        $request->validate([
            'dapur_id' => 'required|exists:dapurs,id',
            'order_date' => 'required|date',
            'item_id'    => 'required|exists:items,id',
            'quantity'   => 'required|numeric|min:0.01',
            'unit'       => 'required|string',
            'merek'      => 'nullable|string|max:100',
        ]);

        // Cari atau buat Header Pre-Order
        $preOrder = PreOrder::firstOrCreate([
            'dapur_id' => $request->dapur_id,
            'order_date' => $request->order_date,
        ]);

        // Simpan Detail Item Bahan
        $item = Item::findOrFail($request->item_id);
        $preOrderItem = PreOrderItem::updateOrCreate(
            [
                'pre_order_id' => $preOrder->id,
                'item_id'      => $request->item_id,
            ],
            [
                'quantity' => $request->quantity,
                'unit'     => $request->unit,
                'merek'    => $request->merek,
                'item_name' => $item->name,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'item' => $preOrderItem->load('item'),
            ]);
        }

        return redirect()->back()->with('success', 'Bahan berhasil ditambahkan!');
    }

    // Update Supplier untuk Pre-Order Item
    public function updateSupplier(Request $request, $id)
    {
        $request->validate([
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        $preOrderItem = PreOrderItem::findOrFail($id);
        $preOrderItem->update([
            'supplier_id' => $request->supplier_id
        ]);

        // Karena form supplier menggunakan submit() halaman, kembalikan dengan redirect()->back()
        return redirect()->back()->with('success', 'Supplier berhasil diperbarui!');
    }

    public function updatePenerima(Request $request, $id)
    {
        $request->validate([
            'penerima' => 'nullable|string|max:100',
        ]);

        $preOrderItem = PreOrderItem::findOrFail($id);
        $preOrderItem->update([
            'penerima' => $request->input('penerima'),
        ]);

        return response()->json([
            'success' => true,
            'saved_penerima' => $preOrderItem->penerima,
        ]);
    }

    // Hapus Bahan
    public function destroy($id)
    {
        $item = PreOrderItem::findOrFail($id);
        $item->delete();

        return redirect()->back()->with('success', 'Bahan berhasil dihapus!');
    }
}