<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResolveAlertRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'officer_name' => ['required', 'string', 'max:255'],
            'action_taken' => ['required', 'string', 'max:255'],
            'remarks' => ['required', 'string', 'max:5000'],
            'is_false_positive' => ['sometimes', 'boolean'],
        ];
    }
}
