<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use App\DTOs\LoginData;
use Illuminate\Foundation\Http\FormRequest;

final class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    public function toData(): LoginData
    {
        return new LoginData(
            email: mb_strtolower($this->string('email')->toString()),
            password: $this->string('password')->toString(),
            remember: $this->boolean('remember'),
            ipAddress: (string) $this->ip(),
        );
    }
}
