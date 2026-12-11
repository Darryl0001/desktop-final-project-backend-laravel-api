<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    public $timestamps = false;

    protected $fillable = ['message', 'is_read', 'created_at'];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'created_at' => 'immutable_datetime',
        ];
    }

    public function safetyAlert(): BelongsTo
    {
        return $this->belongsTo(SafetyAlert::class);
    }
}
