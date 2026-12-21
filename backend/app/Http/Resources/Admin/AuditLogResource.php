<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\Setting;
use App\Models\SiteSection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AuditLog */
final class AuditLogResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'action' => $this->action,
            'user' => $this->whenLoaded('user', fn (): ?array => $this->user
                ? ['id' => $this->user->id, 'name' => $this->user->name]
                : null),
            'subject_type' => $this->auditable_type,
            'subject_id' => $this->auditable_id,
            'subject_label' => $this->subjectLabel(),
            'old_values' => $this->old_values,
            'new_values' => $this->new_values,
            'ip_address' => $this->ip_address,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }

    /** A short name for the subject, when it was loaded: section key, setting key, user, file or sender. */
    private function subjectLabel(): ?string
    {
        if (! $this->relationLoaded('auditable')) {
            return null;
        }

        return match (true) {
            $this->auditable instanceof SiteSection => $this->auditable->key,
            $this->auditable instanceof Setting => $this->auditable->group.'.'.$this->auditable->key,
            $this->auditable instanceof User => $this->auditable->name,
            $this->auditable instanceof Media => $this->auditable->original_name,
            $this->auditable instanceof ContactMessage => $this->auditable->name,
            default => null,
        };
    }
}
