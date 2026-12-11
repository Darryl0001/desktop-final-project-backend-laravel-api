<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table): void {
            $table->smallInteger('id')->primary();
            $table->text('video_storage_directory');
            $table->string('active_officer_name');
            $table->double('min_confidence_threshold');
        });

        DB::statement('ALTER TABLE app_settings ADD CONSTRAINT app_settings_singleton CHECK (id = 1)');
        DB::statement('ALTER TABLE app_settings ADD CONSTRAINT app_settings_threshold_range CHECK (min_confidence_threshold BETWEEN 0.1 AND 1)');

        DB::table('app_settings')->insert([
            'id' => 1,
            'video_storage_directory' => 'snapshots',
            'active_officer_name' => 'Safety Officer Reyes',
            'min_confidence_threshold' => 0.75,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
