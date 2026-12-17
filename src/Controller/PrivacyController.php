<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PrivacyController extends AbstractController
{
    #[Route('/privacy', name: 'app_privacy', methods: ['GET'])]
    public function show(
        #[Autowire('%env(APP_PRIVACY_CONTROLLER)%')] string $controllerName,
        #[Autowire('%env(APP_PRIVACY_EMAIL)%')] string $contactEmail,
    ): Response {
        return $this->render('privacy.html.twig', [
            'controller_name' => $controllerName,
            'contact_email' => $contactEmail,
        ]);
    }
}
