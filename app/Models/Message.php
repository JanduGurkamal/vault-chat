<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'type',
        'ciphertext',
        'iv',
        'media_path',
        'media_mime',
        'media_size',
        'file_name',
        'disappear_seconds',
        'expires_at',
        'viewed_at',
        'is_view_once',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'viewed_at' => 'datetime',
            'is_view_once' => 'boolean',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function mediaUrl(): ?string
    {
        return $this->media_path
            ? Storage::disk('local')->url($this->media_path)
            : null;
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
