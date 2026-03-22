<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Challan extends Model
{
    protected $fillable = [
        'challan_no',
        'date',
        'party',
        'agent'
    ];

 protected $casts = [
        'date' => 'date',
    ];
    

    public function items()
    {
        return $this->hasMany(ChallanItem::class);
    }
}
