<?php

namespace App\Http\Controllers;

use App\Models\Dapur;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DapurController extends Controller
{
    public function index()
    {
        $dapurs = Dapur::latest()->paginate(10);
        return view('dapur.index', compact('dapurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
        'name'       => 'required|string|min:3|max:255',
        'sppg_id' => 'nullable|string|max:100',
        'location'   => 'required|string|max:255',
        ], [
            'name.required'       => 'Nama dapur wajib diisi.',
            'location.required'   => 'Lokasi dapur wajib diisi.',
        ]);

        $namaDapur = trim($request->name);
        $words = explode(' ', $namaDapur);
        
        if (count($words) >= 2) {
            // Ambil huruf pertama dari 2-3 kata pertama
            $singkatan = '';
            foreach (array_slice($words, 0, 3) as $w) {
                $singkatan .= strtoupper(substr($w, 0, 1));
            }
            $generatedCode = 'DPR-' . $singkatan;
        } else {
            // Jika hanya 1 kata, ambil 3 huruf pertama
            $generatedCode = 'DPR-' . strtoupper(substr($namaDapur, 0, 3));
        }

        // Jika kode sudah ada di database, tambahkan angka pembeda (misal: DPR-ABC-1)
        $count = Dapur::where('code', 'LIKE', "{$generatedCode}%")->count();
        if ($count > 0) {
            $generatedCode = $generatedCode . '-' . ($count + 1);
        }

        Dapur::create([
            'code' => $generatedCode,
            'sppg_id'  => $request->sppg_id,
            'name' => $request->name,
            'location' => $request->location,
        ]);

        return redirect()->back()->with('success', 'Data Dapur berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $dapur = Dapur::findOrFail($id);
        $request->validate([
            'code' => 'required|unique:dapurs,code,' . $dapur->id,
            'sppg_id'  => 'nullable|string|max:100',
            'name' => 'required|string|max:255',
            'location' => 'nullable|string',
        ]);

        $dapur->update([
            'code' => strtoupper($request->code),
            'sppg_id'  => $request->sppg_id,
            'name' => $request->name,
            'location' => $request->location,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Data Dapur berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Dapur::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data Dapur berhasil dihapus!');
    }
}