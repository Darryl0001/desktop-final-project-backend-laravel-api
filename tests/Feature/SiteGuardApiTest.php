<?php

namespace Tests\Feature;

use App\Models\IncidentActionLog;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase;
use RuntimeException;

class SiteGuardApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_ingest_creates_one_pending_alert_and_notification_even_when_the_event_is_retried(): void
    {
        $event = $this->event();
        $alertId = $this->postJson('/api/v1/alerts', $event)
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.detected_at', '2026-12-11T00:14:22.000000Z')
            ->assertJsonPath('data.notification.is_read', false)
            ->json('data.id');

        $this->postJson('/api/v1/alerts', $event)->assertConflict();
        $this->getJson('/api/v1/alerts')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/notifications')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/v1/alerts/{$alertId}")->assertOk()->assertJsonPath('data.id', $alertId);
    }

    public function test_settings_validate_and_control_the_ingest_threshold(): void
    {
        $this->getJson('/api/v1/settings')->assertOk()->assertJsonPath('data.min_confidence_threshold', 0.75);

        $settings = [
            'video_storage_directory' => 'camera-clips',
            'active_officer_name' => 'Officer Santos',
            'min_confidence_threshold' => 0.95,
        ];
        $this->putJson('/api/v1/settings', array_replace($settings, ['min_confidence_threshold' => 0.09]))
            ->assertUnprocessable()->assertJsonValidationErrors('min_confidence_threshold');
        $this->putJson('/api/v1/settings', $settings)->assertOk()->assertJsonPath('data.min_confidence_threshold', 0.95);

        $this->postJson('/api/v1/alerts', $this->event())
            ->assertUnprocessable()->assertJsonValidationErrors('confidence_score');
        $this->assertDatabaseCount('safety_alerts', 0);
        $this->assertDatabaseCount('app_notifications', 0);
    }

    public function test_resolve_and_dismiss_record_one_action_and_mark_the_notification_read(): void
    {
        $first = $this->postJson('/api/v1/alerts', $this->event())->assertCreated()->json('data.id');
        $second = $this->postJson('/api/v1/alerts', $this->event('CV-B'))->assertCreated()->json('data.id');

        $this->postJson("/api/v1/alerts/{$first}/resolve", array_replace($this->action(), ['remarks' => '  ']))
            ->assertUnprocessable()->assertJsonValidationErrors('remarks');
        $this->postJson("/api/v1/alerts/{$first}/resolve", $this->action())
            ->assertOk()
            ->assertJsonPath('data.status', 'resolved')
            ->assertJsonPath('data.notification.is_read', true)
            ->assertJsonPath('data.action_log.officer_name', 'Officer Santos');
        $this->postJson("/api/v1/alerts/{$first}/resolve", $this->action())->assertConflict();
        $this->postJson("/api/v1/alerts/{$second}/resolve", $this->action() + ['is_false_positive' => true])
            ->assertOk()->assertJsonPath('data.status', 'dismissed');

        $this->getJson('/api/v1/alerts')->assertOk()->assertJsonCount(0, 'data');
        $this->getJson('/api/v1/alerts?status=dismissed')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/v1/action-history')->assertOk()->assertJsonCount(2, 'data');
        $this->assertDatabaseCount('incident_action_logs', 2);
    }

    public function test_failed_action_log_write_rolls_back_resolution(): void
    {
        $alertId = $this->postJson('/api/v1/alerts', $this->event())->assertCreated()->json('data.id');

        IncidentActionLog::creating(function (): void {
            throw new RuntimeException('Simulated action history write failure.');
        });

        $this->postJson("/api/v1/alerts/{$alertId}/resolve", $this->action())->assertStatus(500);
        $this->getJson("/api/v1/alerts/{$alertId}")
            ->assertOk()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.notification.is_read', false)
            ->assertJsonPath('data.action_log', null);
    }

    public function test_notifications_can_be_marked_read_individually_and_in_bulk(): void
    {
        $first = $this->postJson('/api/v1/alerts', $this->event())->assertCreated()->json('data.notification.id');
        $second = $this->postJson('/api/v1/alerts', $this->event('CV-B'))->assertCreated()->json('data.notification.id');

        $this->patchJson("/api/v1/notifications/{$first}/read")->assertNoContent();
        $this->assertDatabaseHas('app_notifications', ['id' => $first, 'is_read' => true]);
        $this->assertDatabaseHas('app_notifications', ['id' => $second, 'is_read' => false]);
        $this->patchJson('/api/v1/notifications/read-all')->assertNoContent();
        $this->assertDatabaseMissing('app_notifications', ['is_read' => false]);
    }

    private function event(string $id = 'CV-A'): array
    {
        return [
            'external_event_id' => $id,
            'camera_id' => 'CAM-01',
            'zone_name' => 'East Wing',
            'violation_type' => 'Missing hard hat',
            'confidence_score' => 0.91,
            'snapshot_video_path' => 'snapshots/CV-A.mp4',
            'detected_at' => '2026-12-11T08:14:22+08:00',
        ];
    }

    private function action(): array
    {
        return [
            'officer_name' => 'Officer Santos',
            'action_taken' => 'Issued PPE',
            'remarks' => 'Confirmed the worker put on the hard hat.',
        ];
    }
}
