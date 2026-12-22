<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order_item extends Model
{
    /** @use HasFactory<\Database\Factories\OrderItemFactory> */
    use HasFactory;

    protected $fillable=[
        'order_id',
        'item_name',
        'description',
        'sku',
        'quantity',
        'unit_of_measure',
        'unit_price',
        'created_at',
        'updated_at'
    ];

    public function order():BelongsTo
    {
        return $this->belongsTo(Order::class,'order_id');
    }

    public function shipmentItems()
    {
        return $this->hasMany(Shipment_item::class,'order_item_id');
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
        ];
    }

}
