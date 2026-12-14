<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CategoriesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $search;
    protected $categoryId;

    public function __construct($search = null, $categoryId = null)
    {
        $this->search = $search;
        $this->categoryId = $categoryId;
    }

    public function collection()
    {
        $query = Category::query();
        // Filter berdasarkan kategori yang dipilih
        if ($this->categoryId) {
            $query->where('id', $this->categoryId);
        }

        // Memuat relasi items, dan menerapkan filter kata kunci pencarian jika ada
        return $query->with(['items' => function ($q) {
            if ($this->search) {
                $q->where('name', 'like', '%' . $this->search . '%');
            }
        }])->get();
    }

    public function headings(): array
    {
        return [
            'Nama Kategori',
            'Nama Barang',
            'Stok',
            'Satuan',
            'Harga (Rp)',
        ];
    }

    public function map($category): array
    {
        $rows = [];

        if ($category->items && $category->items->isNotEmpty()) {
            foreach ($category->items as $item) {
                $rows[] = [
                    $category->name,
                    $item->name,
                    $item->stock,
                    $item->unit ?? '-',
                    $item->price,
                ];
            }
        } else {
            $rows[] = [
                $category->name,
                'Belum Ada Barang',
                0,
                '-',
                0,
                '-',
            ];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}