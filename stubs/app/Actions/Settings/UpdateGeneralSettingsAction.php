<?php

namespace App\Actions\Settings;

use App\Events\Settings\GeneralSettingsUpdated;
use App\Models\Setting;
use App\Models\User;

class UpdateGeneralSettingsAction
{
    /**
     * Perbarui status mode pemeliharaan (maintenance mode).
     */
    public function updateMaintenance(bool $enabled, ?User $user = null): void
    {
        Setting::set('maintenance.enabled', $enabled);

        event(new GeneralSettingsUpdated('maintenance', ['maintenance' => $enabled], $user?->id));
    }

    /**
     * Perbarui pengumuman banner siaran sistem.
     */
    public function updateBanner(array $data, ?User $user = null): void
    {
        $text = (string) ($data['text'] ?? '');
        $style = (string) ($data['style'] ?? 'warning');
        $enabled = (bool) ($data['enabled'] ?? false);

        Setting::set('banner.text', $text);
        Setting::set('banner.style', $style);
        Setting::set('banner.enabled', $enabled);

        event(new GeneralSettingsUpdated('banner', [
            'text' => $text,
            'style' => $style,
            'enabled' => $enabled,
        ], $user?->id));
    }
}

