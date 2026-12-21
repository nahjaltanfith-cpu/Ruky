<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;

/**
 * First gate for uploads: size and a coarse type check. The decisive check
 * on the file's real bytes happens in MediaUploadService.
 */
final class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Media::class);
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        /** @var array<string, string> $types */
        $types = config('cms.media.allowed_types');

        return [
            'file' => [
                'required', 'file',
                // The larger (document) limit here; MediaUploadService applies the image limit.
                'max:'.max((int) config('cms.media.max_size_kb'), (int) config('cms.media.max_document_kb')),
                'mimetypes:'.implode(',', array_keys($types)),
            ],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ];
    }
}
