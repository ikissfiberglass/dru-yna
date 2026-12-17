<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Notification\FirebaseConfiguration;
use App\Notification\NotificationRegistration;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Contracts\Translation\TranslatorInterface;

final class NotificationTokenController extends AbstractController
{
    #[Route('/api/notifications/token', name: 'app_notification_token', methods: ['POST', 'DELETE'])]
    public function save(
        Request $request,
        #[CurrentUser] User $user,
        FirebaseConfiguration $firebase,
        NotificationRegistration $registrations,
        TranslatorInterface $translator,
    ): JsonResponse {
        $data = $request->getPayload();
        if (!$this->isCsrfTokenValid('save_notification_token', $data->getString('_token'))) {
            return $this->json(['error' => $translator->trans('notifications.failed')], Response::HTTP_FORBIDDEN);
        }

        if ($request->isMethod('DELETE')) {
            $registrations->clear($user, $request->getSession());

            return $this->json(['enabled' => false]);
        }

        $token = trim($data->getString('token'));
        if (!$firebase->isEnabled() || $token === '' || strlen($token) > 4096) {
            return $this->json(['error' => $translator->trans('notifications.failed')], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $registrations->save($user, $request->getSession(), $token);
        } catch (UniqueConstraintViolationException) {
            return $this->json(['error' => $translator->trans('notifications.in_use')], Response::HTTP_CONFLICT);
        }

        return $this->json(['enabled' => true]);
    }

    #[Route('/notifications/worker', name: 'app_notification_worker', methods: ['GET'])]
    public function worker(FirebaseConfiguration $firebase): Response
    {
        if (!$firebase->isEnabled()) {
            throw $this->createNotFoundException();
        }

        $config = json_encode($firebase->web, JSON_THROW_ON_ERROR);
        $source = <<<JS
            importScripts(
                'https://www.gstatic.com/firebasejs/13.5.1/firebase-app-compat.js',
                'https://www.gstatic.com/firebasejs/13.5.1/firebase-messaging-compat.js'
            );
            firebase.initializeApp($config);
            firebase.messaging();
            JS;

        return new Response($source, headers: [
            'Content-Type' => 'application/javascript; charset=UTF-8',
            'Service-Worker-Allowed' => '/',
            'Cache-Control' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
