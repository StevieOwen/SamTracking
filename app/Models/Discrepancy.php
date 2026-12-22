<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;


class Discrepancy extends Model
{
    /** @use HasFactory<\Database\Factories\DiscrepancyFactory> */
    use HasFactory;

    protected $fillable=[
        'shipment_id',
        'reported_by',
        'assigned_to',
        'type',
        'description',
        'resolution',
        'status',
        'resolved_at',
        'resolved_by',
        'stage',
        'closed_by',
        'created_at',
        'updated_at',
    ];
    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }
    public function shipment():BelongsTo
    {
        return $this->belongsTo(Shipment::class,'shipment_id');
    }
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(
            User::class,'resolved_by','user_id');
    }

    public function assignments():HasMany
    {
        return $this->hasMany(Discrepancy_assignment::class,'discrepancy_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class,'reported_by','user_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class,'assigned_to', 'user_id');
    }

    public function closer(): BelongsTo
    {
        return $this->belongsTo(User::class,'closed_by','user_id');
    }
    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(Activity_log::class, 'subject')->latest('created_at');
    }


}
