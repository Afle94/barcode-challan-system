<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Challan extends Model
{
    protected $fillable = [
        'challan_no',
        'date',
        'party',
        'gst_no',
        'agent'
    ];

 protected $casts = [
        'date' => 'date',
    ];
    

    public function items()
    {
        return $this->hasMany(ChallanItem::class,'challan_id');
    }

    public function products()
   {
    return $this->hasMany(\App\Models\Product::class, 'challan_id');
   }

   public function party()
  {
    return $this->belongsTo(Party::class, 'party_id');
  }

  public function agent()
 {
    return $this->belongsTo(Agent::class, 'agent_id');
 }

}
