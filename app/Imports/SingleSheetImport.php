<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class SingleSheetImport implements ToModel, WithStartRow
{
    // First row skip (headings skip)
    public function startRow(): int
    {
        return 2;
    }

    public function model(array $row)
    {
        return new Product([

            // BATCH_NO (column position check karo)
            'batch_no'   => $row[24] ?? null,

            // MATERIAL
            'quality_no' => $row[23] ?? null,

            // GRADATION
            'shade'      => $row[27] ?? null,

            // RATE
            'mrp'        => is_numeric($row[36]) ? $row[36] : null,

            // NET_QTY
            'meter'      => is_numeric($row[35]) ? $row[35] : null,

            // R_FLAG
            'flag'       => $row[33] ?? null,

            // RATE again
            'rate'       => is_numeric($row[36]) ? $row[36] : null,

            'remarks'    => null,
        ]);
    }
}
