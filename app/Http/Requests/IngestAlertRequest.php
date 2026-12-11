<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IngestAlertRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'external_event_id' => ['required', 'string', 'max:255'],
            'camera_id' => ['required', 'string', 'max:255'],
            'zone_name' => ['nullable', 'string', 'max:255'],
            'violation_type' => ['required', 'string', 'max:255'],
            'confidence_score' => ['required', 'numeric', 'between:0,1'],
            'snapshot_video_path' => ['required', 'string', 'max:2048'],
            'detected_at' => ['sometimes', 'required', 'date'],
        ];
    }
}
