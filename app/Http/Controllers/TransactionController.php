<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\PreOrder;
use App\Models\PreOrderItem;
use App\Exports\TransaksiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
   public function index(Request $request)
{
    $date = $request->input('date', date('Y-m-d'));
    $selectedDapurId = $request->input('dapur_id');

    
    $dapurs = Dapur::all(); //
    $selectedDapurId = $request->input('dapur_id', $dapurs->first()->id ?? 1);

    // Query PreOrderItem (Utama untuk halaman ini)
    $preOrderItemsQuery = PreOrderItem::with(['item.category', 'preOrder.dapur'])
        ->whereHas('preOrder', function ($q) use ($date, $selectedDapurId) {
            if ($date) {
                $q->whereDate('order_date', $date);
            }
            if ($selectedDapurId) {
                $q->where('dapur_id', $selectedDapurId);
            }
        });

    $preOrders = $preOrderItemsQuery->orderBy('created_at', 'asc')->get();

    

    return view('transaction.index', compact(
        'preOrders',
        'dapurs', 
        'date', 
        'selectedDapurId'
    ));
}
    /**
     * 2. Simpan Perubahan Harga Satuan Massal (Batch Update)
     */
    public function updatePrices(Request $request)
    {
        $request->validate([
            'items'         => 'required|array',
            'items.*.id'    => 'required|exists:transactions,id',
            'items.*.price' => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            foreach ($request->items as $trxData) {
                if (isset($trxData['id'])) {
                    Transaction::where('id', $trxData['id'])->update([
                        'price' => $trxData['price'] ?? 0,
                    ]);
                }
            }
        });

        return redirect()->back()->with('success', 'Perubahan harga berhasil disimpan!');
    }

    /**
 * Update harga satuan item pre-order via AJAX
 */
/**
 * Update harga satuan item pre-order via AJAX
 */
public function updateSinglePrice(Request $request)
{
    try {
        // 1. Validasi input
        $request->validate([
            'id'    => 'required',
            'price' => 'nullable|numeric|min:0',
        ]);

        // 2. Cari data PreOrderItem
        $item = \App\Models\PreOrderItem::find($request->id);

        if (!$item) {
            return response()->json([
                'success' => false, 
                'message' => 'Data PreOrderItem dengan ID ' . $request->id . ' tidak ditemukan.'
            ], 404);
        }

        // 3. Ambil nilai harga dan kuantitas
        $price = (float) ($request->price ?? 0);
        $quantity = (float) ($item->quantity ?? $item->qty ?? 0);

        // 4. Update dan simpan
        $item->price = $price;
        $item->total_price = $price * $quantity;
        $item->save();

        return response()->json([
            'success' => true,
            'message' => 'Harga berhasil diperbarui!',
            'data'    => [
                'id'          => $item->id,
                'price'       => $item->price,
                'total_price' => $item->total_price,
            ]
        ], 200);

    } catch (\Exception $e) {
        // Menangkap error jika ada kendala database/sintaks agar mengembalikan JSON valid
        return response()->json([
            'success' => false,
            'message' => 'Server Error: ' . $e->getMessage()
        ], 500);
    }
}
    /**
     * 3. Tampilan Halaman Form Tambah Transaksi
     */
    public function create()
    {
        $items = Item::orderBy('name')->get();
        $dapurs = Dapur::orderBy('name')->get();

        return view('transaction.create', compact('items', 'dapurs'));
    }

    /**
     * 4. Memproses Data Form, Upload Bukti, dan Update Stok Barang
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id'          => 'required|exists:items,id',
            'dapur_id'         => 'nullable|exists:dapurs,id',
            'type'             => 'required|in:in,out',
            'quantity'         => 'required|numeric|min:0.01',
            'price'            => 'nullable|numeric|min:0',
            'transaction_date' => 'required|date',
            'notes'            => 'nullable|string|max:500',
            'receipt_image'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'item_id.required'          => 'Barang wajib dipilih!',
            'item_id.exists'            => 'Barang tidak ditemukan!',
            'type.required'             => 'Pilih jenis transaksi (Masuk / Keluar)!',
            'quantity.required'         => 'Jumlah wajib diisi!',
            'quantity.min'              => 'Jumlah minimal lebih dari 0!',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi!',
            'receipt_image.mimes'       => 'File bukti harus berupa Gambar (JPG, PNG, JPEG) atau PDF!',
            'receipt_image.max'         => 'Ukuran file maksimal 5MB!',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $item = Item::where('id', $validated['item_id'])->lockForUpdate()->firstOrFail();

            if ($validated['type'] === 'out' && $item->stock < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$item->name} tidak mencukupi. Sisa stok: {$item->stock}.",
                ]);
            }

            $receiptPath = null;
            if ($request->hasFile('receipt_image')) {
                $receiptPath = $request->file('receipt_image')->store('proofs', 'public');
            }

            Transaction::create([
                'item_id'          => $item->id,
                'dapur_id'         => $validated['dapur_id'] ?? null,
                'user_id'          => auth()->id(),
                'type'             => $validated['type'],
                'quantity'         => $validated['quantity'],
                'price'            => $validated['price'] ?? $item->price ?? 0,
                'transaction_date' => $validated['transaction_date'],
                'notes'            => $validated['notes'] ?? null,
                'receipt_image'    => $receiptPath,
            ]);

            $item->stock += $validated['type'] === 'in'
                ? $validated['quantity']
                : -$validated['quantity'];
            $item->save();
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dicatat!');
    }

    /**
     * 5. Tampilan Halaman Form Edit Transaksi
     */
    public function edit(Transaction $transaction)
    {
        $items = Item::orderBy('name')->get();
        $dapurs = Dapur::orderBy('name')->get();

        return view('transaction.edit', compact('transaction', 'items', 'dapurs'));
    }

    /**
     * 6. Update Transaksi Tunggal
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'item_id'          => 'required|exists:items,id',
            'dapur_id'         => 'nullable|exists:dapurs,id',
            'type'             => 'required|in:in,out',
            'quantity'         => 'required|numeric|min:0.01',
            'price'            => 'nullable|numeric|min:0',
            'transaction_date' => 'required|date',
            'notes'            => 'nullable|string',
            'receipt_image'    => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        DB::transaction(function () use ($request, $id) {
            $transaction = Transaction::findOrFail($id);
            $oldItem = Item::findOrFail($transaction->item_id);

            // 1. Kembalikan stok lama
            if ($transaction->type === 'in') {
                $oldItem->decrement('stock', $transaction->quantity);
            } else {
                $oldItem->increment('stock', $transaction->quantity);
            }

            // 2. Upload file bukti baru jika ada
            $imagePath = $transaction->receipt_image;
            if ($request->hasFile('receipt_image')) {
                if ($transaction->receipt_image) {
                    Storage::disk('public')->delete($transaction->receipt_image);
                }
                $imagePath = $request->file('receipt_image')->store('receipts', 'public');
            }

            // 3. Update transaksi
            $transaction->update([
                'item_id'          => $request->item_id,
                'dapur_id'         => $request->dapur_id ?? $transaction->dapur_id,
                'type'             => $request->type,
                'quantity'         => $request->quantity,
                'price'            => $request->price ?? $transaction->price,
                'transaction_date' => $request->transaction_date,
                'notes'            => $request->notes,
                'receipt_image'    => $imagePath,
            ]);

            // 4. Update stok pada item baru
            $newItem = Item::findOrFail($request->item_id);
            if ($request->type === 'in') {
                $newItem->increment('stock', $request->quantity);
            } else {
                $newItem->decrement('stock', $request->quantity);
            }
        });

        return redirect()->back()->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * 7. Hapus Transaksi
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $transaction = Transaction::findOrFail($id);
            $item = Item::findOrFail($transaction->item_id);

            if ($transaction->type === 'in') {
                $item->decrement('stock', $transaction->quantity);
            } else {
                $item->increment('stock', $transaction->quantity);
            }

            if ($transaction->receipt_image) {
                Storage::disk('public')->delete($transaction->receipt_image);
            }

            $transaction->delete();
        });

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }

    public function exportPrice(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $selectedDapurId = $request->input('dapur_id');

        // Ambil data dapur yang sedang dipilih
        $dapur = Dapur::find($selectedDapurId);
        
        // Ambil data pre_orders berdasarkan tanggal yang aktif
        $preOrders = PreOrderItem::with(['item.category', 'preOrder.dapur'])
            ->whereHas('preOrder', function ($q) use ($date, $selectedDapurId) {
                $q->whereDate('order_date', $date);
                if ($selectedDapurId) {
                    $q->where('dapur_id', $selectedDapurId);
                }
            })
            ->get();

        $fileName = 'Transaksi_Harga_Belanja_' . $date . '.xlsx';

        return Excel::download(new TransaksiExport($preOrders, $dapur, $date), $fileName);
    }
}