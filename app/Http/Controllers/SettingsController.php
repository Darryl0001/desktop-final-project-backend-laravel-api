<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingsRequest;
use App\Models\AppSetting;
use Illuminate\Http\JsonResponse;

class SettingsController
{
    public function show(): JsonResponse
    {
        return response()->json(['data' => AppSetting::current()]);
    }

    public function update(UpdateSettingsRequest $request): JsonResponse
    {
        $settings = AppSetting::current();
        $settings->update($request->validated());

        return response()->json(['data' => $settings]);
    }
}
