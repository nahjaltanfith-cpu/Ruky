<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\Role;
use App\Enums\UserStatus;

final readonly class UserData
{
    /**
     * @param  list<Role>  $roles
     */
    public function __construct(
        public string $name,
        public string $email,
        public ?string $password,
        public UserStatus $status,
        public array $roles,
    ) {}
}
