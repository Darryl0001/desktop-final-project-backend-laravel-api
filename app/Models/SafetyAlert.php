<?php

namespace App\Models;

use App\Enums\AlertStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SafetyAlert extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'external_event_id',
        'camera_id',
        'zone_name',
        'violation_type',
        'confidence_score',
        'snapshot_video_path',
        'detected_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'confidence_score' => 'float',
            'detected_at' => 'immutable_datetime',
            'status' => AlertStatus::class,
        ];
    }

    public function notification(): HasOne
    {
        return $this->hasOne(AppNotification::class);
    }

    public function actionLog(): HasOne
    {
        return $this->hasOne(IncidentActionLog::class);
    }
}
