<?php

declare(strict_types=1);

namespace App\Services\Security;

use App\Enums\AuditAction;
use App\Models\AuditLog;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

final class AuditLogger
{
    /** Never written to the audit trail. */
    private const REDACTED = ['password', 'remember_token', 'current_password', 'password_confirmation'];

    public function __construct(
        private readonly Request $request,
        private readonly AuthFactory $auth,
    ) {}

    /**
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     */
    public function log(
        AuditAction $action,
        ?Model $subject = null,
        ?array $old = null,
        ?array $new = null,
        ?int $userId = null,
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $userId ?? $this->auth->guard()->id(),
            'action' => $action,
            'auditable_type' => $subject?->getMorphClass(),
            'auditable_id' => $subject?->getKey(),
            'old_values' => $old === null ? null : Arr::except($old, self::REDACTED),
            'new_values' => $new === null ? null : Arr::except($new, self::REDACTED),
            'ip_address' => $this->request->ip(),
            'user_agent' => Str::limit((string) $this->request->userAgent(), 500, ''),
        ]);
    }

    /** Log only the attributes that changed in the last save. */
    public function logChanges(AuditAction $action, Model $subject): AuditLog
    {
        $changes = Arr::except($subject->getChanges(), ['updated_at']);

        return $this->log(
            $action,
            $subject,
            array_intersect_key($subject->getPrevious(), $changes),
            $changes,
        );
    }
}
