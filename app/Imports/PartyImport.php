<?php

namespace App\Imports;

use App\Models\Party;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class PartyImport implements ToCollection, WithStartRow, WithChunkReading
{
    public $uploaded = 0;
    public $skipped = 0;
    public $total = 0;

    protected $existingNames = [];
    protected $existingGst = [];
    protected $newNames = [];
    protected $newGst = [];

    public function __construct()
    {
        // existing names
        $this->existingNames = Party::pluck('name')
            ->map(fn($n) => strtolower(trim($n)))
            ->toArray();

        // existing GST
        $this->existingGst = Party::pluck('gst_no')
            ->map(fn($g) => strtolower(trim($g)))
            ->toArray();
    }

    public function startRow(): int
    {
        return 2; // heading skip
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function collection(Collection $rows)
    {
        $insertData = [];

        foreach ($rows as $row) {

            // empty row skip
            if (empty(array_filter($row->toArray()))) {
                continue;
            }

            $this->total++;

            $nameRaw = trim($row[0] ?? '');
            $name = strtolower($nameRaw);

            $city = trim($row[1] ?? '');

            $gstRaw = trim($row[2] ?? '');
            $gst = strtolower($gstRaw);

            if (!$name) {
                $this->skipped++;
                continue;
            }

            // 🔥 DB duplicate check (name OR gst)
            if (
                in_array($name, $this->existingNames) ||
                ($gst && in_array($gst, $this->existingGst))
            ) {
                $this->skipped++;
                continue;
            }

            // 🔥 Excel duplicate check (same file)
            if (
                in_array($name, $this->newNames) ||
                ($gst && in_array($gst, $this->newGst))
            ) {
                $this->skipped++;
                continue;
            }

            // add to temp arrays
            $this->newNames[] = $name;
            if ($gst) {
                $this->newGst[] = $gst;
            }

            $insertData[] = [
                'name' => $nameRaw,
                'city' => $city,
                'gst_no' => $gstRaw ?: null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $this->uploaded++;
        }

        if (count($insertData) > 0) {
            Party::insert($insertData);
        }
    }
}