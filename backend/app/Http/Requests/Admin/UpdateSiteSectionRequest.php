<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\SiteSectionKey;
use App\Models\SiteSection;
use Illuminate\Foundation\Http\FormRequest;

/** The rules depend on the section in the URL: SiteSectionKey::rules(). */
final class UpdateSiteSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', SiteSection::class);
    }

    public function sectionKey(): SiteSectionKey
    {
        return SiteSectionKey::from((string) $this->route('key'));
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return $this->sectionKey()->rules();
    }

    /** Only the fields that have a rule; anything else in the body is dropped. */
    public function sectionData(): array
    {
        /** @var array<string, mixed> */
        return $this->validated();
    }
}
