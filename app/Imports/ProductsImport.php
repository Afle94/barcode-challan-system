<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class ProductsImport implements ToCollection, WithStartRow, WithChunkReading
{
    public $usedMeterColIndex = null;

    public function __construct($usedMeterColIndex = null)
    {
        $this->usedMeterColIndex = $usedMeterColIndex;
    }

    public $uploaded = 0;
    public $skipped = 0;
    public $total = 0;

    public function startRow(): int
    {
        return 3;
    }

    public function chunkSize(): int
    {
        return 1000; 
    }

    public function collection(Collection $rows)
    {

        $insertData = [];

        $existingBatch = Product::pluck('batch_no')->toArray();

        foreach ($rows as $row) {

            if(empty(array_filter($row->toArray()))){
                continue;
            }

            $this->total++;

            $batchNo = $row[24] ?? null;

            if(!$batchNo){
                continue;
            }

            if(in_array($batchNo, $existingBatch)){
                $this->skipped++;
                continue;
            }

            $matGrp   = $row[22] ?? '';
            $material = $row[23] ?? '';

            $qualityCombined = trim($matGrp . '' . $material, ',');

            $insertData[] = [

                'batch_no'   => $batchNo,
                'quality_no' => $qualityCombined,
                'mat_desc'=> $row[51] ?? null,
                'Bale_no' => $row[19] ?? null,
                'mrp'        => 0,
                'gross_qty'  => is_numeric($row[30] ?? null) ? $row[30] : 0,
                'w_flg_q'    => is_numeric($row[34] ?? null) ? $row[34] : 0,
                'r_flg_q'    => is_numeric($row[35] ?? null) ? $row[35] : 0,
                'meter'      => is_numeric($row[36] ?? null) ? $row[36] : 0,
                'used_meter' => is_numeric($row[$this->usedMeterColIndex] ?? null) ? $row[$this->usedMeterColIndex] : 0,
                'buyer_no'=> $row[7] ?? null,
                'invoice_no'=>$row[10]?? null,
                'invoice_date'=>$row[11] ?? null,
                'rate'       => 0,
                'remarks'    => null,
                'created_at' => now(),
                'updated_at' => now(),

            ];

            $this->uploaded++;
        }

        if(count($insertData) > 0){
            Product::insert($insertData);
        }

    }



 

}