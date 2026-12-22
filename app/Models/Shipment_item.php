<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment_item extends Model
{
    /** @use HasFactory<\Database\Factories\ShipmentItemFactory> */
    use HasFactory;

    protected $fillable=[
        'shipment_id',
        'order_item_id',
        'quantity',
        'created_at',
        'updated_at'
    ];

    public function shipment():BelongsTo
    {
        return $this->belongsTo(Shipment::class,'shipment_id');
    }

    public function orderItem()
    {
        return $this->belongsTo(Order_item::class,'order_item_id');
    }

}
