<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Ustawia język żądania na podstawie ciasteczka (przeżywa wylogowanie,
 * w przeciwieństwie do sesji). Bez ciasteczka obowiązuje default_locale (pl).
 */
final class LocaleSubscriber implements EventSubscriberInterface
{
    public const COOKIE = 'wykresix_locale';
    public const SUPPORTED = ['pl', 'en'];

    public static function getSubscribedEvents(): array
    {
        // Priorytet 20: przed LocaleListener (16) i listenerem tłumacza (15).
        return [KernelEvents::REQUEST => [['onKernelRequest', 20]]];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $locale = $request->cookies->get(self::COOKIE);

        if (is_string($locale) && in_array($locale, self::SUPPORTED, true)) {
            $request->setLocale($locale);
        }
    }
}
