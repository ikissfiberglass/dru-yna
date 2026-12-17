<?php

declare(strict_types=1);

namespace App\Controller;

use App\EventSubscriber\LocaleSubscriber;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class LocaleController extends AbstractController
{
    #[Route('/locale/{locale}', name: 'app_locale', requirements: ['locale' => 'pl|en'], methods: ['GET'])]
    public function switch(string $locale, Request $request): RedirectResponse
    {
        // Wracamy na poprzednią stronę, ale tylko jeśli jest z naszej domeny
        // (ochrona przed open redirect).
        $target = $this->generateUrl('app_home');
        $referer = $request->headers->get('referer');
        if ($referer !== null && str_starts_with($referer, $request->getSchemeAndHttpHost().'/')) {
            $target = $referer;
        }

        $fragment = $request->query->getString('fragment');
        if (preg_match('/\A[a-zA-Z0-9_-]{1,60}\z/', $fragment)) {
            $target .= '#'.$fragment;
        }

        $response = new RedirectResponse($target);
        $response->headers->setCookie(Cookie::create(
            LocaleSubscriber::COOKIE,
            $locale,
            new \DateTimeImmutable('+1 year'),
            sameSite: Cookie::SAMESITE_LAX,
        ));

        return $response;
    }
}
