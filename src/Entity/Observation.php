<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'observation')]
#[ORM\Index(name: 'idx_observation_lookup', columns: ['variable_id', 'observed_on'])]
class Observation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Variable $variable;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeImmutable $observedOn;

    #[ORM\Column(type: Types::DECIMAL, precision: 14, scale: 4)]
    private string $value;

    public function __construct(
        Variable $variable,
        \DateTimeImmutable $observedOn,
        string $value,
    ) {
        $this->variable = $variable;
        $this->observedOn = $observedOn;
        $this->value = $value;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVariable(): Variable
    {
        return $this->variable;
    }

    public function getObservedOn(): \DateTimeImmutable
    {
        return $this->observedOn;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
