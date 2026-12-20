<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\DTOs\UserData;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

final class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = $this->route('user');

        return $target instanceof User
            ? $this->user()->can('update', $target)
            : $this->user()->can('create', User::class);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $target = $this->route('user');
        $isUpdate = $target instanceof User;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email:rfc', 'max:255',
                Rule::unique('users', 'email')->ignore($isUpdate ? $target->id : null),
            ],
            'password' => [$isUpdate ? 'nullable' : 'required', 'string', 'confirmed', Password::defaults()],
            'status' => ['required', Rule::enum(UserStatus::class)],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'distinct', Rule::enum(Role::class)],
        ];
    }

    public function toData(): UserData
    {
        /** @var list<string> $roles */
        $roles = $this->input('roles', []);

        return new UserData(
            name: $this->string('name')->trim()->toString(),
            email: mb_strtolower($this->string('email')->toString()),
            password: $this->filled('password') ? $this->string('password')->toString() : null,
            status: $this->enum('status', UserStatus::class) ?? UserStatus::Active,
            roles: array_map(static fn (string $r): Role => Role::from($r), $roles),
        );
    }
}
