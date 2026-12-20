<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Models\AuditLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class AuditLogQuery
{
    /** @return LengthAwarePaginator<int, AuditLog> */
    public function paginate(?int $userId, ?string $action, int $perPage): LengthAwarePaginator
    {
        return AuditLog::query()
            ->with('user:id,name')
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when($action, fn ($q) => $q->where('action', $action))
            ->latest('created_at')
            ->latest('id')
            ->paginate($perPage);
    }
}
