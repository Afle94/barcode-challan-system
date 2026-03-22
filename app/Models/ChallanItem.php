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
    'bale_no',
    'mat_desc',
    'remarks'
];


 protected $casts = [
        'gross_qty' => 'decimal:2',
        'w_flg_q'   => 'decimal:2',
        'r_flg_q'   => 'decimal:2',
        'meter'    => 'decimal:2',
        'rate'     => 'decimal:2',
        'mrp'      => 'decimal:2',
    ];
    

    public function challan()
{
    return $this->belongsTo(Challan::class);
}
}
