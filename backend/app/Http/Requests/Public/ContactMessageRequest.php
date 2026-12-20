<?php

declare(strict_types=1);

namespace App\Http\Requests\Public;

use App\DTOs\ContactMessageData;
use Illuminate\Foundation\Http\FormRequest;

final class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            // Honeypot: a hidden field real users leave empty.
            'website' => ['prohibited'],
        ];
    }

    public function toData(): ContactMessageData
    {
        return new ContactMessageData(
            name: $this->string('name')->trim()->toString(),
            email: mb_strtolower($this->string('email')->toString()),
            subject: $this->input('subject'),
            message: $this->string('message')->toString(),
            ipAddress: $this->ip(),
            userAgent: $this->userAgent(),
        );
    }
}
