<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentActionLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['officer_name', 'action_taken', 'remarks', 'resolved_at'];

    protected function casts(): array
    {
        return ['resolved_at' => 'immutable_datetime'];
    }

    public function safetyAlert(): BelongsTo
    {
        return $this->belongsTo(SafetyAlert::class);
    }
}
