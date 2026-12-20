<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Setting */
final class SettingResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'group' => $this->group,
            'key' => $this->key,
            'value' => $this->value,
            'is_public' => $this->is_public,
        ];
    }
}
