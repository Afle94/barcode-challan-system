<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;


class ProductsImport implements ToModel, WithStartRow
{
    // Skip first row (headings)
    public function startRow(): int
    {
        return 3;
    }

    public function model(array $row)
    {
        // Agar poori row empty hai to skip karo
        if(empty(array_filter($row))) {
            return null;
        }

        $matGrp   = $row[22] ?? '';
        $material = $row[23] ?? '';
        $qualityCombined = trim($matGrp . ',' . $material, ',');

        return new Product([

            // BATCH_NO (index 24)
            'batch_no'   => $row[24] ?? null,

            // MATERIAL (index 23)
            'quality_no' => $qualityCombined,

            // GRADATION (index 27)
           

            // RATE → MRP (index 36)
            'mrp' => 0,

            'gross_qty'  => is_numeric($row[30] ?? null) ? $row[30] : 0,


             'w_flg_q'    => is_numeric($row[34] ?? null) ? $row[34] : 0,
             'r_flg_q'    => is_numeric($row[35] ?? null) ? $row[35] : 0,

            // NET_QTY → Meter (index 35)
            'meter'      => is_numeric($row[36] ?? null) ? $row[36] : null,

            // R_FLAG (index 33)
            // 'flag'       => $row[33] ?? null,

            // Rate again
            'rate'       => 0,
            'remarks'    => null,
        ]);
    }

    
}
