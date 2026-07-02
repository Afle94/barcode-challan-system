<?php

namespace App\Exports;

use App\Models\Product;
use App\Support\ThemePalette;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithStyles, WithEvents, WithColumnWidths, WithColumnFormatting, ShouldAutoSize, WithTitle
{
    protected array $palette;

    public function __construct(?string $theme = null, array $custom = [])
    {
        $this->palette = ThemePalette::for($theme, $custom);
    }

    public function collection()
    {
        return Product::orderByDesc('id')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Batch No',
            'Quality',
            'Invoice No',
            'Invoice Date',
            'MRP',
            'Buyer No',
            'Gross Qty',
            'Remaining Meter',
            'Used Meter',
            'W Flag Q',
            'R Flag Q',
            'Rate',
            'Material Description',
            'Bale No',
            'Import Date',
        ];
    }

    public function map($p): array
    {
        return [
            $p->id,
            $p->batch_no,
            $p->quality_no,
            $p->invoice_no,
            $p->invoice_date,
            $p->mrp,
            $p->buyer_no,
            $p->gross_qty,
            $p->remaining_meter,
            $p->used_meter,
            $p->w_flg_q,
            $p->r_flg_q,
            $p->rate,
            $p->mat_desc,
            $p->bale_no,
            $p->created_at ? $p->created_at->format('d-m-Y') : '',
        ];
    }

    public function startCell(): string
    {
        return 'A4';
    }

    public function title(): string
    {
        return 'Product Stock';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 9,
            'B' => 18,
            'C' => 18,
            'D' => 18,
            'E' => 16,
            'F' => 12,
            'G' => 16,
            'H' => 14,
            'I' => 17,
            'J' => 14,
            'K' => 13,
            'L' => 13,
            'M' => 12,
            'N' => 24,
            'O' => 16,
            'P' => 16,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => NumberFormat::FORMAT_NUMBER_00,
            'H' => NumberFormat::FORMAT_NUMBER_00,
            'I' => NumberFormat::FORMAT_NUMBER_00,
            'J' => NumberFormat::FORMAT_NUMBER_00,
            'K' => NumberFormat::FORMAT_NUMBER_00,
            'L' => NumberFormat::FORMAT_NUMBER_00,
            'M' => NumberFormat::FORMAT_NUMBER_00,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $palette = $this->palette;
        $sheet->mergeCells('A1:P1');
        $sheet->mergeCells('A2:P2');
        $sheet->setCellValue('A1', 'BARCODE PRODUCT STOCK REPORT');
        $sheet->setCellValue('A2', 'Generated on ' . now()->format('d-m-Y h:i A') . ' | Total Products: ' . Product::count());

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => ThemePalette::excelColor($palette, 'excelTitle')]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
            2 => [
                'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => ThemePalette::excelColor($palette, 'ink')]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => ThemePalette::excelColor($palette, 'excelSubtitle')]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => ThemePalette::excelColor($palette, 'tableHead')]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $palette = $this->palette;
                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastColumn = 'P';

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(4)->setRowHeight(24);
                $sheet->freezePane('A5');
                $sheet->setAutoFilter("A4:{$lastColumn}{$lastRow}");

                $sheet->getStyle("A1:{$lastColumn}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => ThemePalette::excelColor($palette, 'line')],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle("A4:{$lastColumn}4")->applyFromArray([
                    'borders' => [
                        'bottom' => [
                            'borderStyle' => Border::BORDER_MEDIUM,
                            'color' => ['rgb' => ThemePalette::excelColor($palette, 'brand')],
                        ],
                    ],
                ]);

                if ($lastRow >= 5) {
                    for ($row = 5; $row <= $lastRow; $row++) {
                        $fillColor = $row % 2 === 0 ? ThemePalette::excelColor($palette, 'rowEven') : ThemePalette::excelColor($palette, 'surface');
                        $sheet->getStyle("A{$row}:{$lastColumn}{$row}")->applyFromArray([
                            'fill' => [
                                'fillType' => Fill::FILL_SOLID,
                                'startColor' => ['rgb' => $fillColor],
                            ],
                        ]);
                    }

                    $sheet->getStyle("A5:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("F5:M{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("B5:E{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("N5:P{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle("A5:{$lastColumn}{$lastRow}")->getFont()->getColor()->setRGB(ThemePalette::excelColor($palette, 'ink'));
                }

                $sheet->getStyle("A1:{$lastColumn}2")->getAlignment()->setWrapText(true);
                $sheet->getStyle("A4:{$lastColumn}{$lastRow}")->getAlignment()->setWrapText(true);
            },
        ];
    }
}
