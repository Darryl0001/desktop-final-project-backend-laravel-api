<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'video_storage_directory' => ['required', 'string', 'max:2048'],
            'active_officer_name' => ['required', 'string', 'max:255'],
            'min_confidence_threshold' => ['required', 'numeric', 'between:0.1,1'],
        ];
    }
}
