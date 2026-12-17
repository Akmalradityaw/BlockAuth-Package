<?php

namespace App\Actions\Settings;

use App\Events\Settings\OAuthProviderManaged;
use App\Models\Setting;
use App\Models\User;

class ManageOAuthProviderAction
{
    public function create(array $data, ?User $user = null): void
    {
        $id = strtolower(trim($data['provider_id']));

        Setting::saveOAuthProvider($id, [
            'name' => trim($data['name']),
            'driver' => $data['driver'],
            'client_id' => trim($data['client_id']),
            'client_secret' => $data['client_secret'] ?? '',
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        event(new OAuthProviderManaged(
            operation: 'created',
            providerId: $id,
            providerName: $data['name'],
            driver: $data['driver'],
            actorId: $user?->id,
        ));
    }

    public function update(string $id, array $data, ?User $user = null): void
    {
        Setting::saveOAuthProvider($id, [
            'name' => trim($data['name']),
            'driver' => $data['driver'],
            'client_id' => trim($data['client_id']),
            'client_secret' => $data['client_secret'] ?? '',
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        event(new OAuthProviderManaged(
            operation: 'updated',
            providerId: $id,
            providerName: $data['name'],
            driver: $data['driver'],
            actorId: $user?->id,
        ));
    }

    public function toggle(string $id, ?User $user = null): bool
    {
        $state = Setting::toggleOAuthProvider($id);

        event(new OAuthProviderManaged(
            operation: 'toggled',
            providerId: $id,
            isActive: $state,
            actorId: $user?->id,
        ));

        return $state;
    }

    public function delete(string $id, ?User $user = null): void
    {
        Setting::deleteOAuthProvider($id);

        event(new OAuthProviderManaged(
            operation: 'deleted',
            providerId: $id,
            actorId: $user?->id,
        ));
    }
}

