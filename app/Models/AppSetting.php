<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['video_storage_directory', 'active_officer_name', 'min_confidence_threshold'];

    protected function casts(): array
    {
        return ['min_confidence_threshold' => 'float'];
    }

    public static function current(): self
    {
        return self::query()->findOrFail(1);
    }
}
