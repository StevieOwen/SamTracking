<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;


class Receipt_confirmation extends Model
{
    /** @use HasFactory<\Database\Factories\ReceiptConfirmationFactory> */
    use HasFactory;

    protected $fillable=[
        'shipment_id',
        'confirmed_by',
        'stage',
        'result',
        'confirmed_at',
        'notes'
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'confirmed_by',
            'user_id'
        );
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
            'confirmed_at' => 'datetime',
        ];
    }
    
}
