<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = [
    'batch_no',
    'quality_no',
    'mrp',
    'invoice_no',
    'invoice_date',
    'buyer_no',
    'gross_qty',
    'w_flg_q',
    'r_flg_q',
    'bale_no',
    'mat_desc',
    'used_meter',
    'meter',
    'rate',
    'remarks',
    'created_at'
];

    public function getRemainingMeterAttribute()
    {
        return $this->meter - $this->used_meter;
    }

    public function challan()
   {
    return $this->belongsTo(Challan::class, 'challan_id');
   }
}
