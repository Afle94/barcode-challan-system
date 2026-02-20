<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = [
    'batch_no',
    'quality_no',
    'mrp',
    'gross_qty',
    'w_flg_q',
    'r_flg_q',
    'meter',
    'rate',
    'remarks'
];

}
