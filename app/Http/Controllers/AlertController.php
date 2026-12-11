<?php

namespace App\Http\Controllers;

use App\Enums\AlertStatus;
use App\Http\Requests\IngestAlertRequest;
use App\Http\Requests\ResolveAlertRequest;
use App\Models\SafetyAlert;
use App\Services\AlertService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AlertController
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['sometimes', 'required', Rule::enum(AlertStatus::class)],
        ]);

        $alerts = SafetyAlert::query()
            ->where('status', $filters['status'] ?? AlertStatus::Pending->value)
            ->orderByDesc('detected_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return response()->json($alerts);
    }

    public function store(IngestAlertRequest $request, AlertService $alerts): JsonResponse
    {
        return response()->json(['data' => $alerts->ingest($request->validated())], 201);
    }

    public function show(SafetyAlert $alert): JsonResponse
    {
        return response()->json(['data' => $alert->load(['notification', 'actionLog'])]);
    }

    public function resolve(ResolveAlertRequest $request, SafetyAlert $alert, AlertService $alerts): JsonResponse
    {
        return response()->json(['data' => $alerts->resolve($alert, $request->validated())]);
    }
}
