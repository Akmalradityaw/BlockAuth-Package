<?php

namespace App\Actions\Settings;

use App\Events\Settings\MailSettingsUpdated;
use App\Models\Setting;
use App\Support\MailConfigurator;

class UpdateMailSettingsAction
{
    public function execute(array $data): void
    {
        Setting::set('mail.host', $data['host']);
        Setting::set('mail.port', (int) $data['port']);
        Setting::set('mail.encryption', $data['encryption']);
        Setting::set('mail.username', $data['username'] ?? '');

        if (! empty($data['password'])) {
            Setting::setEncrypted('mail.password', $data['password']);
        }

        Setting::set('mail.from_address', $data['from_address']);
        Setting::set('mail.from_name', $data['from_name']);

        MailConfigurator::configure();

        event(new MailSettingsUpdated(
            host: (string) $data['host'],
            port: (int) $data['port'],
            encryption: (string) $data['encryption'],
            fromAddress: (string) $data['from_address'],
        ));
    }
}

