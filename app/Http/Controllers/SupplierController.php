<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    // Menampilkan daftar supplier
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $suppliers = Supplier::when($search, function ($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('phone', 'like', "%{$search}%")
                             ->orWhere('address', 'like', "%{$search}%");
            })
            ->orderBy('name', 'asc')
            ->paginate(5);

        return view('supplier.index', compact('suppliers', 'search'));
    }

    // Menyimpan data supplier baru
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => ['required', 'string', 'max:12', 'regex:/^[0-9\+\-\s]+$/'],
            'address' => 'required|string|max:500',
        ], [
            'name.required'    => 'Nama supplier wajib diisi!',
            'phone.required'   => 'Kontak (Telp/WA) wajib diisi!',
            'phone.regex'      => 'Format kontak (Telp/WA) tidak valid!',
            'address.required' => 'Alamat wajib diisi!',
        ]);

        Supplier::create($request->all());

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil ditambahkan!');
    }

    // Mengupdate data supplier
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => ['required', 'string', 'max:12', 'regex:/^[0-9\+\-\s]+$/'],
            'address' => 'required|string|max:500',
        ], [
            'name.required'    => 'Nama supplier wajib diisi!',
            'phone.required'   => 'Kontak (Telp/WA) wajib diisi!',
            'phone.regex'      => 'Format kontak (Telp/WA) tidak valid!',
            'address.required' => 'Alamat wajib diisi!',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil diperbarui!');
    }

    // Menghapus data supplier
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('supplier.index')->with('success', 'Data supplier berhasil dihapus!');
    }
}
