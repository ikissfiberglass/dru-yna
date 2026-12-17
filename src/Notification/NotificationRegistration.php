<?php

declare(strict_types=1);

namespace App\Notification;

use App\Entity\User;
use Doctrine\DBAL\Connection;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Security\Http\Event\LogoutEvent;

final class NotificationRegistration
{
    public const SESSION_KEY = 'wykresix.notification_token';

    public function __construct(private readonly Connection $database)
    {
    }

    public function save(User $user, SessionInterface $session, string $token): void
    {
        $this->database->executeStatement(
            'UPDATE "user" SET notification_token = ? WHERE id = ?',
            [$token, $user->getId()],
        );
        $session->set(self::SESSION_KEY, $token);
    }

    public function isActive(User $user, SessionInterface $session): bool
    {
        $token = $session->get(self::SESSION_KEY);

        return is_string($token) && $this->database->fetchOne(
            'SELECT 1 FROM "user" WHERE id = ? AND notification_token = ?',
            [$user->getId(), $token],
        ) !== false;
    }

    public function clear(User $user, SessionInterface $session): void
    {
        $token = $session->remove(self::SESSION_KEY);
        if (is_string($token)) {
            $this->database->executeStatement(
                'UPDATE "user" SET notification_token = NULL WHERE id = ? AND notification_token = ?',
                [$user->getId(), $token],
            );
        }
    }

    #[AsEventListener(priority: 64)]
    public function onLogout(LogoutEvent $event): void
    {
        $user = $event->getToken()?->getUser();
        if ($user instanceof User && $event->getRequest()->hasSession()) {
            $this->clear($user, $event->getRequest()->getSession());
        }
    }
}
