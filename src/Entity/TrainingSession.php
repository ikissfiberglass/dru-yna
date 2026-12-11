<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'training_session')]
#[ORM\Index(name: 'idx_training_session_lookup', columns: ['user_id', 'activity_date'])]
class TrainingSession
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $user;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeImmutable $activityDate;

    #[ORM\Column(length: 80)]
    private string $activityType;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    public function __construct(
        User $user,
        \DateTimeImmutable $activityDate,
        string $activityType,
        ?string $description = null,
    ) {
        $this->user = $user;
        $this->activityDate = $activityDate;
        $this->activityType = $activityType;
        $this->description = $description;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getActivityDate(): \DateTimeImmutable
    {
        return $this->activityDate;
    }

    public function getActivityType(): string
    {
        return $this->activityType;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}
