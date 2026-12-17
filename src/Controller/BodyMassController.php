<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class BodyMassController extends AbstractController
{
    #[Route('/measurements/body-mass', name: 'app_body_mass_save', methods: ['POST'])]
    public function save(
        #[CurrentUser] User $user,
        Request $request,
        ValidatorInterface $validator,
        TranslatorInterface $translator,
        UserRepository $users,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        if (!$this->isCsrfTokenValid('dashboard_body_mass', $request->request->getString('_token'))) {
            return $this->json([
                'error' => $translator->trans('dashboard.body_mass.session_expired'),
            ], Response::HTTP_FORBIDDEN);
        }

        $rawDate = $request->request->getString('date');
        $date = preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $rawDate)
            ? \DateTimeImmutable::createFromFormat('!Y-m-d', $rawDate)
            : false;
        // UTC+14 is the latest local date a browser can report as today.
        $latestAllowedDate = gmdate('Y-m-d', time() + 14 * 3600);
        if ($date === false || $date->format('Y-m-d') !== $rawDate || $rawDate > $latestAllowedDate) {
            return $this->json([
                'error' => $translator->trans('dashboard.body_mass.date_invalid'),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $measurement = clone $user;
        $measurement->setBodyMassKg(trim($request->request->getString('value')));
        $errors = $validator->validateProperty($measurement, 'bodyMassKg', ['profile']);
        $value = $measurement->getBodyMassKg();
        if ($errors->count() > 0 || $value === null || $value === '') {
            return $this->json([
                'error' => $translator->trans('validation.profile.body_mass', domain: 'validators'),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $users->recordBodyMass($user, $value, $date);
        $entityManager->refresh($user);

        return $this->json([
            'value' => $user->getBodyMassKg(),
            'date' => $user->getBodyMassMeasuredOn()?->format('Y-m-d'),
        ]);
    }
}
