<?php

namespace App\Entity;

use App\Enum\Visibility;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'user_settings')]
class UserSettings
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $user;

    #[ORM\Column(length: 5)]
    private string $language = 'pl';

    #[ORM\Column(length: 16)]
    private string $theme = 'light';

    #[ORM\Column(enumType: Visibility::class)]
    private Visibility $profileVisibility = Visibility::Private;

    #[ORM\Column]
    private bool $pushEnabled = false;

    public function __construct(
        User $user,
        string $language = 'pl',
        string $theme = 'light',
        Visibility $profileVisibility = Visibility::Private,
        bool $pushEnabled = false,
    ) {
        $this->user = $user;
        $this->language = $language;
        $this->theme = $theme;
        $this->profileVisibility = $profileVisibility;
        $this->pushEnabled = $pushEnabled;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getLanguage(): string
    {
        return $this->language;
    }

    public function getTheme(): string
    {
        return $this->theme;
    }

    public function getProfileVisibility(): Visibility
    {
        return $this->profileVisibility;
    }

    public function getPushEnabled(): bool
    {
        return $this->pushEnabled;
    }
}
