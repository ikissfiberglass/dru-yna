<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'app_user')]
class User
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 80, unique: true)]
    private string $login;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column(length: 120)]
    private string $displayName;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $passwordHash = null;

    #[ORM\Column(length: 255, unique: true, nullable: true)]
    private ?string $googleSubject = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $avatarPath = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 8, scale: 3, nullable: true)]
    private ?string $bodyMassKg = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 7, scale: 2, nullable: true)]
    private ?string $heightCm = null;

    #[ORM\Column(length: 24, nullable: true)]
    private ?string $profileGoal = null;

    #[ORM\Column(type: Types::JSON)]
    private array $roles = [];

    #[ORM\Column]
    private int $sessionVersion = 0;

    public function __construct(
        string $login,
        string $email,
        string $displayName,
        ?string $passwordHash = null,
        ?string $googleSubject = null,
        ?string $avatarPath = null,
        ?string $bodyMassKg = null,
        ?string $heightCm = null,
        ?string $profileGoal = null,
        array $roles = [],
        int $sessionVersion = 0,
    ) {
        $this->login = $login;
        $this->email = $email;
        $this->displayName = $displayName;
        $this->passwordHash = $passwordHash;
        $this->googleSubject = $googleSubject;
        $this->avatarPath = $avatarPath;
        $this->bodyMassKg = $bodyMassKg;
        $this->heightCm = $heightCm;
        $this->profileGoal = $profileGoal;
        $this->roles = $roles;
        $this->sessionVersion = $sessionVersion;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function getGoogleSubject(): ?string
    {
        return $this->googleSubject;
    }

    public function getAvatarPath(): ?string
    {
        return $this->avatarPath;
    }

    public function getBodyMassKg(): ?string
    {
        return $this->bodyMassKg;
    }

    public function getHeightCm(): ?string
    {
        return $this->heightCm;
    }

    public function getProfileGoal(): ?string
    {
        return $this->profileGoal;
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function getSessionVersion(): int
    {
        return $this->sessionVersion;
    }
}
