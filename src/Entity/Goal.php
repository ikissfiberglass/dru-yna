<?php

namespace App\Entity;

use App\Enum\GoalStatus;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'goal')]
class Goal
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Variable $variable;

    #[ORM\Column(type: Types::DECIMAL, precision: 14, scale: 4)]
    private string $targetValue;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $deadline = null;

    #[ORM\Column(enumType: GoalStatus::class)]
    private GoalStatus $status = GoalStatus::Active;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $achievedAt = null;

    #[ORM\Column]
    private bool $manualMilestones = false;

    public function __construct(
        Variable $variable,
        string $targetValue,
        ?\DateTimeImmutable $deadline = null,
        GoalStatus $status = GoalStatus::Active,
        ?\DateTimeImmutable $achievedAt = null,
        bool $manualMilestones = false,
    ) {
        $this->variable = $variable;
        $this->targetValue = $targetValue;
        $this->deadline = $deadline;
        $this->status = $status;
        $this->achievedAt = $achievedAt;
        $this->manualMilestones = $manualMilestones;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVariable(): Variable
    {
        return $this->variable;
    }

    public function getTargetValue(): string
    {
        return $this->targetValue;
    }

    public function getDeadline(): ?\DateTimeImmutable
    {
        return $this->deadline;
    }

    public function getStatus(): GoalStatus
    {
        return $this->status;
    }

    public function getAchievedAt(): ?\DateTimeImmutable
    {
        return $this->achievedAt;
    }

    public function getManualMilestones(): bool
    {
        return $this->manualMilestones;
    }
}
