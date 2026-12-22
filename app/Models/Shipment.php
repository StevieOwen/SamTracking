<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Shipment extends Model
{
    /** @use HasFactory<\Database\Factories\ShipmentFactory> */
    use HasFactory;

    protected $fillable=[
        'order_id',
        'carrier',
        'tracking_number',
        'shipment_date',
        'expected_delivery_date',
        'tracking_url',
        'carrier_status',
        'status',
        'created_at',
        'updated_at'
    ];

    public function order():BelongsTo
    {
        return $this->belongsTo(Order::class,'order_id');
    }

    public function shipmentItems():HasMany
    {
        return $this->hasMany(Shipment_item::class,'shipment_id');
    }

    public function receipts():HasMany
    {
        return $this->hasMany(Receipt_confirmation::class,'shipment_id');
    }
    
    public function discrepancies():HasMany
    {
        return $this->hasMany(Discrepancy::class,'shipment_id');
    }
    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(Activity_log::class, 'subject')
            ->latest('created_at');
    }

    protected function casts(): array
    {
        return [
            'shipment_date' => 'date',
            'expected_delivery_date' => 'date',
        ];
    }

}
