<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    /**
    * Ambil data dari database
    */
    public function collection()
    {
        return Report::with('user')->latest()->get();
    }

    /**
    * Judul Kolom (Header)
    */
    public function headings(): array
    {
        return [
            'NO',
            'NAMA PELAPOR',
            'JUDUL LAPORAN',
            'KATEGORI',
            'LOKASI',
            'STATUS',
            'TANGGAL LAPOR'
        ];
    }

    /**
    * Mapping Data
    */
    public function map($report): array
    {
        static $no = 1;
        return [
            $no++,
            $report->user->name ?? 'N/A',
            $report->title,
            $report->category,
            $report->location,
            strtoupper($report->status),
            $report->created_at->format('d-m-Y H:i')
        ];
    }

    /**
    * Desain Tabel Excel (Styling)
    */
    public function styles(Worksheet $sheet)
    {
        // Mendapatkan jumlah baris data
        $lastRow = $sheet->getHighestRow();

        // 1. Styling Header (Baris 1)
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 12,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '312E81'], // Warna Indigo Tema CampusCare
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // 2. Memberikan Garis Tabel (Borders) ke semua data
        $sheet->getStyle('A1:G' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // 3. Menata teks agar di tengah (Center) untuk kolom No dan Status
        $sheet->getStyle('A2:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F2:F' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }
}