<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\AuditLogResource;
use App\Models\AuditLog;
use App\Services\Security\AuditLogQuery;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

final class AuditLogController extends Controller
{
    public function __invoke(Request $request, AuditLogQuery $query): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', AuditLog::class);
        $validated = $request->validate([
            'user_id' => ['sometimes', 'integer', 'min:1'],
            'action' => ['sometimes', 'string', 'max:40'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $logs = $query->paginate(
            isset($validated['user_id']) ? (int) $validated['user_id'] : null,
            $validated['action'] ?? null,
            (int) ($validated['per_page'] ?? 50),
        );

        return AuditLogResource::collection($logs);
    }
}
