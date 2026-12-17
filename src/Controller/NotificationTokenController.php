<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

final class NotificationTokenController extends AbstractController
{
    #[Route('/api/notifications/token', name: 'app_notification_token', methods: ['POST'])]
    public function save(Request $request,
                         EntityManagerInterface $entityManager,
                         CsrfTokenManagerInterface $csrfTokenManager,
    ): JsonResponse {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json(['error' => 'Zaloguj się.'], 401);
        }

        $data = $request->toArray();
        $token = $data['token'] ?? null;
        $csrf = $data['_token'] ?? null;

        if (
            !is_string($token) ||  trim($token) === '' ||  strlen($token) > 4096
            || !is_string($csrf) ||
             !$csrfTokenManager->isTokenValid(new CsrfToken('save_notification_token', $csrf))
        ) {
            return $this->json(['error' => 'Nieprawidłowe dane.'], 400);
        }
 $user->setNotificationToken(trim($token));
        $entityManager->flush();

        return $this->json(['saved' => true]);
    }
}
