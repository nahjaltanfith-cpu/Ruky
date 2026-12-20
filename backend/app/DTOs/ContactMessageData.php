<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class ContactMessageData
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $subject,
        public string $message,
        public ?string $ipAddress,
        public ?string $userAgent,
    ) {}
}
