<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Attachment extends Model
{
    /** @use HasFactory<\Database\Factories\AttachmentFactory> */
    use HasFactory;
    protected $fillable=[
        'uploaded_by',
        'category',
        'original_filename',
        'disk',
        'file_path',
        'mime_type',
        'file_size',
        'uploaded_at',
        'retention_until',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
            'retention_until' => 'datetime',
            'file_size' => 'integer',
        ];
    }

     public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'uploaded_by',
            'user_id'
        );
    }


}
