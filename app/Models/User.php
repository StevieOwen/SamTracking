<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\UserPreference;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable;

    protected $primaryKey = 'user_id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'email',
        'role',
        'email_verified_at',
        'is_active',
        'must_change_password',
        'password',
        'created_at',
        'updated_at',
        'timezone',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        // Use 'agent_id' if that is the column in your orders table.
        return $this->hasMany(Order::class, 'agent_id', 'user_id');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(
            Receipt_confirmation::class,
            'confirmed_by',
            'user_id'
        );
    }

    public function reportedDiscrepancies(): HasMany
    {
        return $this->hasMany(Discrepancy::class, 'reported_by', 'user_id');
    }

    public function assignedDiscrepancies(): HasMany
    {
        return $this->hasMany(Discrepancy::class, 'assigned_to', 'user_id');
    }

    public function closedDiscrepancies(): HasMany
    {
        return $this->hasMany(Discrepancy::class, 'closed_by', 'user_id');
    }

    public function assignedDiscrepanciesAss(): HasMany
    {
        return $this->hasMany(
            Discrepancy_assignment::class,
            'assigned_to',
            'user_id'
        );
    }

    public function assignerDiscrepanciesAss(): HasMany
    {
        return $this->hasMany(
            Discrepancy_assignment::class,
            'assigned_by',
            'user_id'
        );
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(
            Activity_log::class,
            'user_id',
            'user_id'
        )->latest('created_at');
    }

    public function preferences(): HasOne
    {
        return $this->hasOne(
            UserPreference::class,
            'user_id',
            'user_id'
        );
    }

    public function getOrCreatePreferences(): UserPreference
    {
        return $this->preferences()->firstOrCreate(
            [],
            [
                'notifications' => [
                    'new_orders' => true,
                    'shipments' => true,
                    'discrepancies' => true,
                    'handover' => true,
                ],
            ]
        );
    }

}
