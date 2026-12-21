<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator as ValidatorFactory;
use Illuminate\Validation\Validator;

final class UpdateSettingsRequest extends FormRequest
{
    /** Social networks the site has an icon for (SiteFooter.vue). */
    public const SOCIAL_NETWORKS = ['x', 'linkedin', 'instagram', 'youtube', 'facebook'];

    /** Arabic names for the error messages. */
    private const LABELS = [
        'general.site_name' => 'اسم الموقع',
        'general.site_description' => 'وصف الموقع',
        'contact.email' => 'البريد الإلكتروني',
        'contact.phone' => 'رقم الهاتف',
        'contact.address' => 'العنوان',
        'social.links' => 'حسابات التواصل الاجتماعي',
        'seo.default_meta_description' => 'وصف محركات البحث',
        'notifications.contact_recipient' => 'بريد استقبال الرسائل',
    ];

    public function authorize(): bool
    {
        return $this->user()->can('update', Setting::class);
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'settings' => ['required', 'array', 'max:200'],
            'settings.*.group' => ['required', 'string', 'max:50'],
            'settings.*.key' => ['required', 'string', 'max:100'],
            'settings.*.value' => ['present'],
        ];
    }

    /**
     * Rules per known setting. Public settings are shown on the site (footer, contact page), so links
     * must be https:// (never javascript: or data:) and every value has a size limit.
     *
     * @return array<string, array<string, array<int, mixed>>>
     */
    private function valueRules(): array
    {
        $text = fn (int $max): array => ['nullable', 'string', "max:{$max}"];

        return [
            'general.site_name' => ['value' => $text(120)],
            'general.site_description' => ['value' => $text(300)],
            'contact.email' => ['value' => ['nullable', 'string', 'email:rfc', 'max:255']],
            'contact.phone' => ['value' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 ()\-]{5,28}$/']],
            'contact.address' => ['value' => $text(200)],
            'social.links' => [
                'value' => ['present', 'array', 'max:8'],
                'value.*.network' => ['required', 'string', 'in:'.implode(',', self::SOCIAL_NETWORKS)],
                'value.*.url' => ['required', 'string', 'max:255', 'url:https', 'regex:#^https://#i'],
            ],
            'seo.default_meta_description' => ['value' => $text(300)],
            'notifications.contact_recipient' => ['value' => ['nullable', 'string', 'email:rfc', 'max:255']],
        ];
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $rules = $this->valueRules();

            foreach ((array) $this->input('settings', []) as $i => $item) {
                if (! is_array($item)) {
                    continue;
                }
                $name = ($item['group'] ?? '').'.'.($item['key'] ?? '');
                $check = ValidatorFactory::make(
                    ['value' => $item['value'] ?? null],
                    $rules[$name] ?? ['value' => ['nullable', 'string', 'max:2000']],
                    [],
                    ['value' => self::LABELS[$name] ?? $name, 'value.*.url' => 'الرابط', 'value.*.network' => 'المنصة'],
                );
                foreach ($check->errors()->messages() as $field => $messages) {
                    $validator->errors()->add("settings.{$i}.".$field, $messages[0]);
                }
            }
        }];
    }

    /** @return array<int, array{group: string, key: string, value: mixed}> */
    public function items(): array
    {
        /** @var array<int, array{group: string, key: string, value: mixed}> */
        return $this->validated('settings');
    }
}
