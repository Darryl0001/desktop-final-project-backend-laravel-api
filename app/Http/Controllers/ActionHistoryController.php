<?php

namespace App\Http\Controllers;

use App\Models\IncidentActionLog;
use Illuminate\Http\JsonResponse;

class ActionHistoryController
{
    public function __invoke(): JsonResponse
    {
        $history = IncidentActionLog::query()
            ->with('safetyAlert')
            ->orderByDesc('resolved_at')
            ->orderByDesc('id')
            ->paginate(25);

        return response()->json($history);
    }
}
