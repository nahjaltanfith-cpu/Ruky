<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ContactMessageData;
use App\Enums\AuditAction;
use App\Models\ContactMessage;
use App\Services\Security\AuditLogger;
use App\Services\Security\HtmlSanitizer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

final class ContactMessageService
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $audit,
    ) {}

    public function submit(ContactMessageData $data): ContactMessage
    {
        return ContactMessage::create([
            'name' => $this->sanitizer->plain($data->name),
            'email' => $data->email,
            'subject' => $this->sanitizer->plain($data->subject),
            'message' => $this->sanitizer->plain($data->message),
            'ip_address' => $data->ipAddress,
            'user_agent' => Str::limit((string) $data->userAgent, 500, ''),
        ]);
    }

    /** @return LengthAwarePaginator<int, ContactMessage> */
    public function paginate(?bool $unreadOnly, int $perPage): LengthAwarePaginator
    {
        return ContactMessage::query()
            ->when($unreadOnly, fn ($q) => $q->whereNull('read_at'))
            ->latest()
            ->paginate($perPage);
    }

    public function markAsRead(ContactMessage $message): ContactMessage
    {
        if ($message->read_at === null) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return $message;
    }

    public function delete(ContactMessage $message): void
    {
        $message->delete();
        $this->audit->log(AuditAction::Deleted, $message);
    }
}
