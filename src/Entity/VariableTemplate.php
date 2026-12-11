<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'variable_template')]
class VariableTemplate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $name;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'NO ACTION')]
    private Unit $unit;

    #[ORM\Column(length: 32)]
    private string $kind;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Category $category = null;

    public function __construct(
        string $name,
        Unit $unit,
        string $kind,
        ?Category $category = null,
    ) {
        $this->name = $name;
        $this->unit = $unit;
        $this->kind = $kind;
        $this->category = $category;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUnit(): Unit
    {
        return $this->unit;
    }

    public function getKind(): string
    {
        return $this->kind;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }
}
