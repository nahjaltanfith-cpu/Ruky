<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\MorphTo;

final class AuditLogQuery
{
    /** @return LengthAwarePaginator<int, AuditLog> */
    public function paginate(?int $userId, ?string $action, int $perPage): LengthAwarePaginator
    {
        return AuditLog::query()
            ->with('user:id,name')
            // The subject names the row in the log («القيم», «contact.email»); deleted files and messages too.
            ->with(['auditable' => fn (MorphTo $morph) => $morph->constrain([
                Media::class => fn ($q) => $q->withTrashed(),
                ContactMessage::class => fn ($q) => $q->withTrashed(),
            ])])
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when($action, fn ($q) => $q->where('action', $action))
            ->latest('created_at')
            ->latest('id')
            ->paginate($perPage);
    }
}
