<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChallanItem extends Model
{
    protected $fillable = [
    'challan_id',
    'batch_no',
    'quality_no',
    'gross_qty',
    'w_flg_q',
    'r_flg_q',
    'meter',
    'rate',
    'mrp',
    'remarks'
];
    public function challan()
{
    return $this->belongsTo(Challan::class);
}
}
