<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'vault_id',
        'display_name',
        'bio',
        'email',
        'password',
        'avatar_path',
        'last_seen_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_seen_at' => 'datetime',
        ];
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path
            ? Storage::disk('public')->url($this->avatar_path)
            : null;
    }

    public function publicKey(): HasOne
    {
        return $this->hasOne(UserKey::class);
    }

    public function friendships(): HasMany
    {
        return $this->hasMany(Friendship::class);
    }

    public function friends(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'friendships', 'user_id', 'friend_id')
            ->withPivot('status')
            ->withTimestamps()
            ->wherePivot('status', 'accepted');
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class)
            ->withPivot(['last_read_at', 'default_disappear_seconds'])
            ->withTimestamps();
    }

    public function sentMessageRequests(): HasMany
    {
        return $this->hasMany(MessageRequest::class, 'from_user_id');
    }

    public function receivedMessageRequests(): HasMany
    {
        return $this->hasMany(MessageRequest::class, 'to_user_id');
    }

    public function isFriendWith(User $user): bool
    {
        return Friendship::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $this->id)->where('friend_id', $user->id);
            })
            ->orWhere(function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('friend_id', $this->id);
            })
            ->where('status', 'accepted')
            ->exists();
    }

    public function hasOpenConversationWith(User $user): bool
    {
        return Conversation::query()
            ->where('type', 'direct')
            ->whereHas('users', fn ($q) => $q->where('users.id', $this->id))
            ->whereHas('users', fn ($q) => $q->where('users.id', $user->id))
            ->exists();
    }
}
