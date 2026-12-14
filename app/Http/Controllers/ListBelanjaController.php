<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use App\Models\PreOrderItem;
use App\Models\ListBelanja;
use Illuminate\Http\Request;
use App\Exports\ListBelanjaExport;
use Maatwebsite\Excel\Facades\Excel;

class ListBelanjaController extends Controller
{
    private function getRekapBelanjaData($date)
{
    // Ambil data PreOrderItem
    $preOrderItems = PreOrderItem::with(['preOrder.dapur', 'preOrder.user', 'item'])
        ->whereHas('preOrder', function ($q) use ($date) {
            $q->whereDate('order_date', $date);
        })
        ->get();

    // Ambil data Tracking Status & User terbaru dari model ListBelanja
    $listBelanjaData = ListBelanja::with('orderedBy')
        ->whereDate('created_at', $date)
        ->get()
        ->keyBy('item_id');

    $rekapBelanja = [];

    foreach ($preOrderItems as $poItem) {
        $itemId = $poItem->item_id ?? $poItem->name;
        $dapurId = $poItem->preOrder->dapur_id ?? null;
        $itemName = $poItem->item->name ?? $poItem->name;
        $unit = $poItem->unit ?? ($poItem->item->unit ?? 'kg');
        
        // AMBIL JUMLAH (Cek kolom: jumlah / qty / quantity)
        $qty = $poItem->jumlah ?? $poItem->qty ?? $poItem->quantity ?? 0;

        // CEK apakah ada data tracking di tabel ListBelanja
        $tracking = $listBelanjaData->get($itemId);

        // INISIALISASI DEFAULT USER & ROLE AGAR TIDAK UNDEFINED
        $userName = 'Sistem';
        $userRole = 'Dapur';

        // AMBIL STATUS & USER
        $status = $tracking ? $tracking->status : 'Belum Di-order';
        
        if ($tracking && $tracking->orderedBy) {
            // Jika sudah di-update di list_belanja, pakai user yang meng-update
            $userName = $tracking->orderedBy->name;
            $userRole = $tracking->orderedBy->role;
        } elseif (isset($poItem->preOrder->user)) {
            // Jika belum di-update di list_belanja, pakai user pembuat PreOrder
            $userName = $poItem->preOrder->user->name;
            $userRole = $poItem->preOrder->user->role;
        }
    
        if (!isset($rekapBelanja[$itemId])) {
            $rekapBelanja[$itemId] = [
                'item_id'   => $itemId,
                'item_name' => $itemName,
                'unit'      => $unit,
                'merek'     => $poItem->merek ?? '-',
                'total_qty' => 0,
                'dapur_qty' => [],
                'status'    => $status,
                'user'      => $userName,
                'role'      => $userRole,
            ];
        }

        if ($dapurId) {
            if (!isset($rekapBelanja[$itemId]['dapur_qty'][$dapurId])) {
                $rekapBelanja[$itemId]['dapur_qty'][$dapurId] = 0;
            }
            $rekapBelanja[$itemId]['dapur_qty'][$dapurId] += $qty;
        }

        $rekapBelanja[$itemId]['total_qty'] += $qty;
    }

    return collect($rekapBelanja)->values()->toArray();
}

    public function index(Request $request)
{
    $date = $request->input('date', date('Y-m-d'));

    // Ambil daftar dapur & default ke dapur pertama
    $dapurs = Dapur::all();
    $selectedDapurId = $request->input('dapur_id', $dapurs->first()->id ?? 1);

    // Query PreOrderItem berdasarkan tanggal dan dapur_id
    $preOrders = PreOrderItem::with(['item.category', 'preOrder.dapur', 'preOrder.user', 'listBelanja.orderedBy'])
        ->whereHas('preOrder', function ($q) use ($date, $selectedDapurId) {
            if ($date) {
                $q->whereDate('order_date', $date);
            }
            if ($selectedDapurId) {
                $q->where('dapur_id', $selectedDapurId);
            }
        })
        ->orderBy('created_at', 'asc')
        ->get();

    return view('list_belanja.index', compact(
        'preOrders',
        'dapurs',
        'date',
        'selectedDapurId'
    ));
}

    // Dipakai Supplier / Tim Belanja untuk mengupdate jumlah realisasi & harga
    public function updateRealization(Request $request, $id)
    {
        $request->validate([
            'actual_quantity' => 'required|numeric|min:0',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $item = ListBelanja::findOrFail($id);
        $totalPrice = $request->actual_quantity * $request->unit_price;

        $item->update([
            'actual_quantity' => $request->actual_quantity,
            'unit_price' => $request->unit_price,
            'total_price' => $totalPrice,
            'status' => 'Sudah Di-order',
            'ordered_by' => auth()->id(), // Logging Audit Trail
        ]);

        return redirect()->back()->with('success', 'Realisasi belanja berhasil diperbarui!');
    }

    // Dipakai Aslap untuk verifikasi status barang sampai / reject di lokasi
    public function updateStatus(Request $request)
{
    try {
        // 1. Validasi Input
        $request->validate([
            'item_id' => 'required',
            'status'  => 'required|in:Belum Di-order,Sudah Di-order,Barang Sampai,Barang Reject',
        ]);

        $user = auth()->user();

        // 2. Cari PreOrderItem langsung berdasarkan ID Primary Key ($po->id yang dikirim dari Blade)
        $poItem = PreOrderItem::find($request->item_id);

        if (!$poItem) {
            return response()->json([
                'success' => false, 
                'message' => 'Data PreOrderItem tidak ditemukan.'
            ], 404);
        }

        // Ambil kuantitas barang
        $qty = $poItem->quantity ?? $poItem->jumlah ?? $poItem->qty ?? 0;

        // 3. Simpan / Update ke tabel list_belanja
        $listBelanja = ListBelanja::updateOrCreate(
            [
                'pre_order_id' => $poItem->pre_order_id,
                'item_id'      => $poItem->item_id,
            ],
            [
                'plan_quantity' => (float) $qty,
                'status'        => $request->status,
                'ordered_by'    => $user->id ?? null,
            ]
        );

        return response()->json([
            'success'         => true,
            'message'         => 'Status berhasil diperbarui!',
            'status'          => $listBelanja->status,
            'updated_by_user' => $user->name ?? 'System',
            'updated_by_role' => $user->role ?? 'Admin',
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Server Error: ' . $e->getMessage()
        ], 500);
    }
}
    

    public function exportExcel(Request $request)
    {
        $date = $request->input('date', date('Y-m-d'));
        $selectedDapurId = $request->input('dapur_id');

        $dapur = Dapur::find($selectedDapurId);
        
        // Gunakan logika penarikan data $rekapBelanja & $dapurs yang sama persis dengan index()
        $dapurs = \App\Models\Dapur::all(); 
        $rekapBelanja = $this->getRekapBelanjaData($date, $selectedDapurId); // Ambil data rekap

        $fileName = 'List_Belanja_' . $date . '.xlsx';

        return Excel::download(new ListBelanjaExport($rekapBelanja, $dapurs, $dapur, $date, $selectedDapurId), $fileName);
    }
}