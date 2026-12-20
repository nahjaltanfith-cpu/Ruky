<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class LoginData
{
    public function __construct(
        public string $email,
        #[\SensitiveParameter]
        public string $password,
        public bool $remember,
        public string $ipAddress,
    ) {}
}
