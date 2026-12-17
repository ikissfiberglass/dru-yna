<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'measurement_unit')]
class Unit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 24)]
    private string $symbol;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    private ?User $owner = null;

    #[ORM\Column(length: 32, nullable: true)]
    private ?string $dimension = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 18, scale: 9, nullable: true)]
    private ?string $factorToBase = null;

    public function __construct(
        string $symbol,
        ?User $owner = null,
        ?string $dimension = null,
        ?string $factorToBase = null,
    ) {
        $this->symbol = $symbol;
        $this->owner = $owner;
        $this->dimension = $dimension;
        $this->factorToBase = $factorToBase;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSymbol(): string
    {
        return $this->symbol;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function getDimension(): ?string
    {
        return $this->dimension;
    }

    public function getFactorToBase(): ?string
    {
        return $this->factorToBase;
    }
}
