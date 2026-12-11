<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_alerts', function (Blueprint $table): void {
            $table->id();
            $table->string('external_event_id')->unique();
            $table->string('camera_id');
            $table->string('zone_name')->nullable();
            $table->string('violation_type');
            $table->double('confidence_score');
            $table->text('snapshot_video_path');
            $table->timestampTz('detected_at');
            $table->string('status', 16)->default('pending');

            $table->index(['status', 'detected_at', 'id']);
        });

        DB::statement('ALTER TABLE safety_alerts ADD CONSTRAINT safety_alerts_confidence_range CHECK (confidence_score BETWEEN 0 AND 1)');
        DB::statement("ALTER TABLE safety_alerts ADD CONSTRAINT safety_alerts_valid_status CHECK (status IN ('pending', 'resolved', 'dismissed'))");

        Schema::create('app_notifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('safety_alert_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestampTz('created_at');

            $table->index(['created_at', 'id']);
        });

        Schema::create('incident_action_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('safety_alert_id')->unique()->constrained()->restrictOnDelete();
            $table->string('officer_name');
            $table->string('action_taken');
            $table->text('remarks');
            $table->timestampTz('resolved_at');

            $table->index(['resolved_at', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incident_action_logs');
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('safety_alerts');
    }
};
