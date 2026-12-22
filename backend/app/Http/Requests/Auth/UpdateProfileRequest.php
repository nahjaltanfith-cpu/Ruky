<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * «حسابي»: the signed-in user changes their own display name. E-mail, role and status stay with
 * whoever manages users, since the e-mail is the login and roles are permissions.
 */
final class UpdateProfileRequest extends FormRequest
{
    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    public function name(): string
    {
        return $this->string('name')->trim()->toString();
    }
}
