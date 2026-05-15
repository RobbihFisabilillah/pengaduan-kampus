<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithEvents
{
    public function collection()
    {
        return Report::with('user')->latest()->get();
    }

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

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 12],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '312E81']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $sheet->getStyle('A1:G' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        $sheet->getStyle('A2:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F2:F' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [];
    }

    
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getProtection()->setSheet(true);
                $event->sheet->getDelegate()->getProtection()->setPassword('kampus123');
                $event->sheet->getDelegate()->getProtection()->setInsertRows(true);
                $event->sheet->getDelegate()->getProtection()->setInsertColumns(true);
                $event->sheet->getDelegate()->getProtection()->setDeleteRows(true);
                $event->sheet->getDelegate()->getProtection()->setDeleteColumns(true);
            },
        ];
    }
}