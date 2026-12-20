<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $media = $this->route('media');

        return $media instanceof Media && $this->user()->can('update', $media);
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'alt_text' => ['present', 'nullable', 'string', 'max:255'],
        ];
    }
}
