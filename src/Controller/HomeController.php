<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $html = file_get_contents(__DIR__ . '/../../templates/home.html');

        $csrfToken = htmlspecialchars(
            $csrfTokenManager->getToken('save_notification_token')->getValue(),
            ENT_QUOTES,
            'UTF-8'
        );

        $csrfMetaTag = '<meta name="csrf-notification-token" content="' . $csrfToken . '">';
        $html = str_replace('</head>', $$csrfMetaTag . PHP_EOL . '</head>', $html);


        $response = new Response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate');

        return $response;
    }
}
