<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * «حسابي»: the signed-in user changes their own password. The current password is required, so an
 * open session left on a shared computer cannot be used to take the account over.
 */
final class UpdatePasswordRequest extends FormRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'string', 'confirmed', 'different:current_password', Password::defaults()],
        ];
    }

    public function password(): string
    {
        return $this->string('password')->toString();
    }
}
