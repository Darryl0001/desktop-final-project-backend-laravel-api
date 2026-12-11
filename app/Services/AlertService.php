<?php

namespace App\Services;

use App\Enums\AlertStatus;
use App\Models\AppSetting;
use App\Models\SafetyAlert;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AlertService
{
    public function ingest(array $event): SafetyAlert
    {
        $threshold = AppSetting::current()->min_confidence_threshold;
        if ($event['confidence_score'] < $threshold) {
            throw ValidationException::withMessages([
                'confidence_score' => "Confidence must be at least {$threshold}.",
            ]);
        }

        $event['detected_at'] = isset($event['detected_at'])
            ? Carbon::parse($event['detected_at'])->utc()
            : now();
        $event['status'] = AlertStatus::Pending;
        $event['zone_name'] ??= null;

        return DB::transaction(function () use ($event): SafetyAlert {
            $alert = SafetyAlert::query()->createOrFirst(
                ['external_event_id' => $event['external_event_id']],
                $event,
            );
            abort_unless($alert->wasRecentlyCreated, 409, 'An alert with this external event ID already exists.');

            $location = $alert->zone_name === null ? '' : " in {$alert->zone_name}";
            $alert->notification()->create([
                'message' => "[{$alert->camera_id}] {$alert->violation_type} detected{$location}.",
                'is_read' => false,
                'created_at' => $alert->detected_at,
            ]);

            return $alert->load('notification');
        });
    }

    public function resolve(SafetyAlert $alert, array $action): SafetyAlert
    {
        return DB::transaction(function () use ($alert, $action): SafetyAlert {
            $alert = SafetyAlert::query()->lockForUpdate()->findOrFail($alert->getKey());
            abort_unless($alert->status === AlertStatus::Pending, 409, 'This alert has already been processed.');

            $alert->update([
                'status' => ($action['is_false_positive'] ?? false) ? AlertStatus::Dismissed : AlertStatus::Resolved,
            ]);
            $alert->notification()->update(['is_read' => true]);
            $alert->actionLog()->create([
                'officer_name' => $action['officer_name'],
                'action_taken' => $action['action_taken'],
                'remarks' => $action['remarks'],
                'resolved_at' => now(),
            ]);

            return $alert->load(['notification', 'actionLog']);
        });
    }
}
