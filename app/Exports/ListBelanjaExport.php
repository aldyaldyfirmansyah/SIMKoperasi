<?php

namespace App\Exports;

use App\Models\Dapur;
use App\Models\PreOrderItem;
use App\Models\ListBelanja;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ListBelanjaExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $rekapBelanja;
    protected $dapurs;
    protected $date;
    protected $dapur;

    public function __construct($rekapBelanja, $dapurs, $dapur, $date)
    {
        $this->rekapBelanja = $rekapBelanja;
        $this->dapurs = $dapurs;
        $this->dapur = $dapur;
        $this->date = $date;
        
    }

    public function view(): View
    {
        return view('exports.list_belanja_excel', [
            'rekapBelanja' => $this->rekapBelanja,
            'dapurs'       => $this->dapurs,
            'date'         => $this->date,
            'dapur'        => $this->dapur,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Hitung total baris data agar border otomatis menyesuaikan jumlah data
        $highestRow = $sheet->getHighestRow();

        return [
            // Header tabel (Baris 1)
            5 => [
                'font' => ['bold' => true, 'color' => ['rgb' => '000000']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F1F5F9']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
            
            // Berikan border kotak penuh (thin border) dari baris 1 sampai baris terakhir data
            'A6:F' . $highestRow => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}