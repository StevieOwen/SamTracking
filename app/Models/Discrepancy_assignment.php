<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Discrepancy_assignment extends Model
{
    /** @use HasFactory<\Database\Factories\DiscrepancyAssignmentFactory> */
    use HasFactory;
    protected $fillable=[
        'discrepancy_id',
        'assigned_to',
        'assigned_by',
        'reason',
        'assigned_at',
        'created_at',
        'updated_at'

    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
        ];
    }

     public function discrepancy():BelongsTo
    {
        return $this->belongsTo(Discrepancy::class,'discrepancy_id');
    }
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class,'assigned_to', 'user_id');
    }
    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class,'assigned_by', 'user_id');
    }
}
