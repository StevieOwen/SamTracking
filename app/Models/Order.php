<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;

    protected $fillable=[
                            'order_number',
                            'vendor_name',
                            'vendor_order_reference',
                            'purchase_date',
                            'currency',
                            'total_amount',
                            'status',
                            'agent_id',
                            'cancelled_by',
                            'cancelled_at',
                            'cancellation_reason',
                        ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'total_amount' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    public function agent():BelongsTo
    {
        return $this->belongsTo(User::class,'agent_id','user_id');
    }
    
    public function orderItems():HasMany
    {
        return $this->hasMany(Order_item::class,'order_id');
    }

    public function shipments():HasMany
    {
        return $this->hasMany(Shipment::class,'order_id');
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
}
