<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Polyfill\Mbstring\Mbstring;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_USER_EMAIL', fields: ['email'])]
#[ORM\UniqueConstraint(name: 'UNIQ_USER_USERNAME_KEY', fields: ['usernameKey'])]
#[ORM\UniqueConstraint(name: 'UNIQ_USER_AVATAR_KEY', fields: ['avatarKey'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\Column(length: 60)]
    private ?string $username = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $usernameKey = null;

    #[ORM\Column(length: 120, nullable: true)]
    private ?string $displayName = null;

    #[ORM\Column(length: 255, unique: true, nullable: true)]
    private ?string $googleSubject = null;

    #[ORM\Column(options: ['default' => 1])]
    private int $sessionVersion = 1;

    #[ORM\Column(length: 4096, unique: true, nullable: true)]
    private ?string $notificationToken = null;

    #[ORM\Column(type: 'decimal', precision: 8, scale: 3, nullable: true)]
    private ?string $bodyMassKg = null;

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $bodyMassMeasuredOn = null;

    #[ORM\Column(type: 'decimal', precision: 7, scale: 2, nullable: true)]
    private ?string $heightCm = null;

    #[ORM\Column(length: 24, nullable: true)]
    private ?string $profileGoal = null;

    #[ORM\Column(length: 39, nullable: true)]
    private ?string $avatarKey = null;

    /** @var list<string> */
    #[ORM\Column(type: 'json')]
    private array $roles = [];

    /** Zahaszowane hasło */
    #[ORM\Column]
    private ?string $password = null;

    public function __construct()
    {
        $this->avatarKey = bin2hex(random_bytes(16));
    }

    public function getAvatarKey(): ?string
    {
        return $this->avatarKey;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        // E-mail jest loginem, więc normalizujemy go (wielkość liter, spacje),
        // dzięki czemu nie da się założyć dwóch kont na "A@x.pl" i "a@x.pl".
        $this->email = $email === null ? null : mb_strtolower(trim($email));

        return $this;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): static
    {
        $this->username = $username === null ? null : trim($username);
        $this->usernameKey = $this->username === null ? null : self::normalizeUsername($this->username);

        return $this;
    }

    public function getLogin(): ?string
    {
        return $this->getUsername();
    }

    public function setLogin(?string $login): static
    {
        return $this->setUsername($login);
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName ?? $this->username;
    }

    public function setDisplayName(?string $displayName): static
    {
        $this->displayName = $displayName === null ? null : trim($displayName);

        return $this;
    }

    public function getSessionVersion(): int
    {
        return $this->sessionVersion;
    }

    public function setSessionVersion(int $sessionVersion): static
    {
        $this->sessionVersion = $sessionVersion;

        return $this;
    }

    public function getUsernameKey(): ?string
    {
        return $this->usernameKey;
    }

    public static function normalizeUsername(string $username): string
    {
        $username = trim($username);
        $folded = defined('MB_CASE_FOLD')
            ? mb_convert_case($username, MB_CASE_FOLD, 'UTF-8')
            : Mbstring::mb_convert_case($username, Mbstring::MB_CASE_FOLD, 'UTF-8');

        return \Normalizer::normalize($folded) ?: $folded;
    }

    public function getBodyMassKg(): ?string
    {
        return $this->bodyMassKg;
    }

    public function setBodyMassKg(?string $bodyMassKg): void
    {
        $this->bodyMassKg = $bodyMassKg === null ? null : str_replace(',', '.', $bodyMassKg);
    }

    public function getBodyMassMeasuredOn(): ?\DateTimeImmutable
    {
        return $this->bodyMassMeasuredOn;
    }


    public function getHeightCm(): ?string
    {
        return $this->heightCm;
    }

    public function setHeightCm(?string $heightCm): void
    {
        $this->heightCm = $heightCm === null ? null : str_replace(',', '.', $heightCm);
    }

    public function getProfileGoal(): ?string
    {
        return $this->profileGoal;
    }

    public function setProfileGoal(?string $profileGoal): void
    {
        $this->profileGoal = $profileGoal;
    }

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_values(array_unique($roles));
    }

    /** @param list<string> $roles */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
    }
}
