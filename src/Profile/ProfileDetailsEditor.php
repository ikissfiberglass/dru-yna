<?php

declare(strict_types=1);

namespace App\Profile;

use App\Entity\User;
use App\Form\GoalsFormType;
use App\Form\ProfileFormType;
use App\Repository\UserRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

final class ProfileDetailsEditor
{
    public function __construct(
        private readonly FormFactoryInterface $forms,
        private readonly UserRepository $users,
        private readonly EntityManagerInterface $entityManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function profileForm(User $user): FormInterface
    {
        return $this->forms->create(ProfileFormType::class, clone $user, [
            'details_snapshot' => $this->snapshot($user),
            'body_mass_disabled' => $user->getBodyMassKg() !== null,
            'height_disabled' => $user->getHeightCm() !== null,
        ]);
    }

    public function goalsForm(User $user, string $action): FormInterface
    {
        return $this->forms->create(GoalsFormType::class, clone $user, [
            'action' => $action,
            'details_snapshot' => $this->snapshot($user),
        ]);
    }

    public function save(User $user, FormInterface $form): bool
    {
        /** @var User $profile */
        $profile = $form->getData();
        [$mass, $date, $height, $goal] = explode('|', $form->get('detailsSnapshot')->getData(), 4);
        $expected = [];

        // Only fields edited on this page may replace a saved value.
        if (!$form->get('bodyMassKg')->isDisabled() && (float) $profile->getBodyMassKg() !== (float) $mass) {
            $expected['mass'] = ['value' => $mass === '' ? null : $mass, 'date' => $date === '' ? null : $date];
        }
        if (!$form->get('heightCm')->isDisabled() && (float) $profile->getHeightCm() !== (float) $height) {
            $expected['height'] = $height;
        }
        if ((string) $profile->getProfileGoal() !== $goal) {
            $expected['goal'] = $goal;
        }
        $rename = $form->has('username') && $profile->getUsername() !== $user->getUsername();

        try {
            $updated = $this->users->updateProfile($user, $profile, $rename, $expected);
        } catch (UniqueConstraintViolationException $exception) {
            if (!$rename) {
                throw $exception;
            }
            $form->get('username')->addError(new FormError(
                $this->translator->trans('validation.username.unique', domain: 'validators'),
            ));

            return false;
        }

        if (!$updated) {
            $form->addError(new FormError(
                $this->translator->trans('validation.profile.details_changed', domain: 'validators'),
            ));

            return false;
        }

        $this->entityManager->refresh($user);

        return true;
    }

    private function snapshot(User $user): string
    {
        return implode('|', [
            $user->getBodyMassKg(),
            $user->getBodyMassMeasuredOn()?->format('Y-m-d'),
            $user->getHeightCm(),
            $user->getProfileGoal(),
        ]);
    }
}
