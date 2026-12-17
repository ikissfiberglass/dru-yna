<?php

declare(strict_types=1);

namespace App\Notification;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class FirebaseConfiguration
{
    /** @param array<string, string> $web */
    public function __construct(
        #[Autowire('%env(json:APP_FIREBASE_WEB_CONFIG)%')] public readonly array $web,
        #[Autowire('%env(APP_FIREBASE_VAPID_KEY)%')] public readonly string $vapidKey,
    ) {
    }

    public function isEnabled(): bool
    {
        return $this->vapidKey !== ''
            && !empty($this->web['apiKey'])
            && !empty($this->web['appId'])
            && !empty($this->web['projectId'])
            && !empty($this->web['messagingSenderId']);
    }
}
