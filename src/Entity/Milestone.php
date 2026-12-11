<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'goal_milestone')]
class Milestone
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Goal $goal;

    #[ORM\Column(type: Types::DECIMAL, precision: 14, scale: 4)]
    private string $targetValue;

    public function __construct(
        Goal $goal,
        string $targetValue,
    ) {
        $this->goal = $goal;
        $this->targetValue = $targetValue;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGoal(): Goal
    {
        return $this->goal;
    }

    public function getTargetValue(): string
    {
        return $this->targetValue;
    }
}
