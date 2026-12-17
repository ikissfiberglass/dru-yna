<?php

namespace App\Entity;

use App\Enum\ReminderKind;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'reminder')]
#[ORM\Index(name: 'idx_reminder_lookup', columns: ['user_id', 'scheduled_at'])]
class Reminder
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $user;

    #[ORM\Column(enumType: ReminderKind::class)]
    private ReminderKind $kind;

    #[ORM\Column]
    private \DateTimeImmutable $scheduledAt;

    public function __construct(
        User $user,
        ReminderKind $kind,
        \DateTimeImmutable $scheduledAt,
    ) {
        $this->user = $user;
        $this->kind = $kind;
        $this->scheduledAt = $scheduledAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getKind(): ReminderKind
    {
        return $this->kind;
    }

    public function getScheduledAt(): \DateTimeImmutable
    {
        return $this->scheduledAt;
    }
}
