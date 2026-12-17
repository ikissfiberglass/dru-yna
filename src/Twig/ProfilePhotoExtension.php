<?php

declare(strict_types=1);

namespace App\Twig;

use App\Entity\User;
use App\Profile\ProfilePhotoStorage;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class ProfilePhotoExtension extends AbstractExtension
{
    public function __construct(private readonly ProfilePhotoStorage $photos)
    {
    }

    public function getFunctions(): array
    {
        return [new TwigFunction('has_profile_photo', $this->hasPhoto(...))];
    }

    public function hasPhoto(User $user): bool
    {
        return $this->photos->find($user) !== null;
    }
}
