<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangeEmailFormType;
use App\Form\ChangePasswordFormType;
use App\Form\ProfileFormType;
use App\Form\ProfilePhotoFormType;
use App\Profile\ProfilePhotoStorage;
use App\Repository\UserRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Contracts\Translation\TranslatorInterface;

final class ProfileController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserRepository $users,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly ProfilePhotoStorage $photos,
        private readonly TranslatorInterface $translator,
    ) {
    }

    #[Route('/profile', name: 'app_profile', methods: ['GET', 'POST'])]
    public function edit(#[CurrentUser] User $user, Request $request): Response
    {
        // Form submissions must not change the e-mail in the security token before validation.
        $proposedUser = (clone $user)->setEmail(null);
        $forms = [
            'details' => $this->createForm(ProfileFormType::class, clone $user, [
                'body_mass_snapshot' => $user->getBodyMassKg().'|'.$user->getBodyMassMeasuredOn()?->format('Y-m-d'),
            ]),
            'photo' => $this->createForm(ProfilePhotoFormType::class),
            'email' => $this->createForm(ChangeEmailFormType::class, $proposedUser),
            'password' => $this->createForm(ChangePasswordFormType::class),
        ];

        foreach ($forms as $section => $form) {
            $form->handleRequest($request);
            if (!$form->isSubmitted()) {
                continue;
            }

            if ($form->isValid()) {
                $message = match ($section) {
                    'details' => $this->saveDetails($user, $form),
                    'photo' => $this->savePhoto($user, $form),
                    'email' => $this->saveEmail($user, $proposedUser, $form),
                    'password' => $this->savePassword($user, $form),
                };

                if ($message !== null) {
                    $this->addFlash('success', $message);

                    return $this->redirectToRoute('app_profile', status: Response::HTTP_SEE_OTHER);
                }
            }

            break;
        }

        return $this->render('profile/edit.html.twig', $forms);
    }

    #[Route('/profile/photo', name: 'app_profile_photo', methods: ['GET'])]
    public function photo(#[CurrentUser] User $user): Response
    {
        $path = $this->photos->find($user);
        if ($path === null) {
            throw $this->createNotFoundException();
        }

        return new BinaryFileResponse($path, headers: [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ], public: false, autoLastModified: false);
    }

    private function saveDetails(User $user, FormInterface $form): ?string
    {
        /** @var User $profile */
        $profile = $form->getData();
        [$originalMass, $originalDate] = explode('|', $form->get('bodyMassSnapshot')->getData(), 2);

        // A weight left unchanged in the form must stay out of the database update.
        $expectedMass = (float) $profile->getBodyMassKg() === (float) $originalMass
            ? null
            : ['value' => $originalMass === '' ? null : $originalMass, 'date' => $originalDate === '' ? null : $originalDate];

        if (!$this->users->updateProfile($user, $profile, $expectedMass)) {
            $form->get('bodyMassKg')->addError(new FormError(
                $this->translator->trans('validation.profile.body_mass_changed', domain: 'validators'),
            ));

            return null;
        }

        $this->entityManager->refresh($user);

        return 'profile.saved';
    }

    private function savePhoto(User $user, FormInterface $form): ?string
    {
        try {
            $this->photos->save($user, $form->get('photo')->getData());
        } catch (\UnexpectedValueException) {
            $form->get('photo')->addError(new FormError(
                $this->translator->trans('validation.photo.invalid', domain: 'validators'),
            ));

            return null;
        }

        return 'profile.photo.saved';
    }

    private function saveEmail(User $user, User $proposedUser, FormInterface $form): ?string
    {
        $oldEmail = $user->getEmail();
        $user->setEmail($proposedUser->getEmail());

        try {
            $this->entityManager->flush();
        } catch (UniqueConstraintViolationException) {
            $user->setEmail($oldEmail);
            $form->get('email')->addError(new FormError(
                $this->translator->trans('validation.email.unique', domain: 'validators'),
            ));

            return null;
        }

        return 'profile.email.saved';
    }

    private function savePassword(User $user, FormInterface $form): ?string
    {
        $newPassword = $form->get('newPassword')->getData();
        if ($this->passwordHasher->isPasswordValid($user, $newPassword)) {
            $form->get('newPassword')->get('first')->addError(new FormError(
                $this->translator->trans('validation.password.same', domain: 'validators'),
            ));

            return null;
        }

        $user->setPassword($this->passwordHasher->hashPassword($user, $newPassword));
        $this->entityManager->flush();

        return 'profile.password.saved';
    }
}
