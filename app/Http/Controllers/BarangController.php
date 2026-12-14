<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request, $categorySlug = null)
    {
        $categories = Category::orderBy('name')->get();
        $activeCategory = null;

        $query = Item::with('category');

        // 1. Tangani filter jika kategori dikirim via Route Parameter / Slug URL
        if ($categorySlug) {
            $activeCategory = Category::where('name', $categorySlug)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        } 
        // 2. Tangani filter jika kategori dipilih dari Dropdown Form (?category=ID)
        elseif ($categoryId = $request->input('category')) {
            $activeCategory = Category::find($categoryId);
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        // 3. Tangani Pencarian Kata Kunci
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Ambil data barang dengan paginasi
        $barangs = $query->latest()->paginate(15)->withQueryString();

        return view('barang.index', compact('barangs', 'categories', 'activeCategory', 'categorySlug'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit'        => 'required|string|max:50',
            'stock'       => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
        ], [
            'name.required'        => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori tidak valid.',
            'unit.required'        => 'Satuan wajib diisi.',
            'stock.required'       => 'Stok wajib diisi.',
            'price.required'       => 'Harga wajib diisi.',
        ]);

        Item::create($request->only('name', 'category_id', 'unit', 'stock', 'price'));

        $categorySlug = Category::find($request->category_id)->name;

        return redirect()->route('barang.index', $categorySlug)
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    public function storeAjax(Request $request)
{
    $request->validate([
        'name'        => 'required|string|max:255',
        'category_id' => 'nullable|exists:categories,id',
    ]);

    $itemName = trim($request->name);

    // 1. Ambil atau Buat Kategori (Selalu simpan ke dalam variabel $category)
    if ($request->filled('category_id')) {
        $category = Category::find($request->category_id);
    } else {
        $category = Category::firstOrCreate(
            ['name' => 'Lainnya'],
            ['slug' => 'lainnya']
        );
    }

    // Ambil ID dan Name dengan aman
    $categoryId   = $category ? $category->id : null;
    $categoryName = $category ? $category->name : 'Lainnya';

    // 2. Gunakan firstOrCreate agar tidak duplikat
    $item = Item::firstOrCreate(
        ['name' => $itemName],
        [
            'category_id' => $categoryId,
            'unit'        => 'pcs',
            'stock'       => 0,
            'price'       => 0,
        ]
    );

    // 3. Kembalikan response JSON yang aman
    return response()->json([
        'success'    => true,
        'message'    => 'Barang berhasil disimpan',
        'disclaimer' => 'Barang berhasil ditambahkan ke kategori "' . $categoryName . '".',
        'item'       => [
            'id'   => (string) $item->id,
            'name' => (string) $item->name,
        ]
    ], 200);
}

    public function destroy(Item $item)
    {
        $categorySlug = $item->category->name;
        $item->delete();

        return redirect()->route('barang.index', $categorySlug)
            ->with('success', 'Barang berhasil dihapus!');
    }
}
