<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Snap extends Model
{
    protected $fillable = [
        'sender_id',
        'recipient_id',
        'ciphertext',
        'iv',
        'media_path',
        'media_mime',
        'duration_seconds',
        'expires_at',
        'opened_at',
        'screenshot_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'opened_at' => 'datetime',
            'screenshot_at' => 'datetime',
        ];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function mediaUrl(): string
    {
        return Storage::disk('local')->url($this->media_path);
    }
}
