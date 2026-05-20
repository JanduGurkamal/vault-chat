<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserKey extends Model
{
    protected $fillable = ['user_id', 'public_key', 'algorithm'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
