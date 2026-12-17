<?php

namespace App\Entity;

use App\Enum\Visibility;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'measurement_variable')]
class Variable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $owner;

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

    #[ORM\Column(enumType: Visibility::class)]
    private Visibility $visibility = Visibility::Private;

    #[ORM\Column]
    private bool $pinned = false;

    /** @var Collection<int, Tag> */
    #[ORM\ManyToMany(targetEntity: Tag::class)]
    #[ORM\JoinTable(name: 'measurement_variable_tag')]
    private Collection $tags;

    public function __construct(
        User $owner,
        string $name,
        Unit $unit,
        string $kind,
        ?Category $category = null,
        Visibility $visibility = Visibility::Private,
        bool $pinned = false,
    ) {
        $this->owner = $owner;
        $this->name = $name;
        $this->unit = $unit;
        $this->kind = $kind;
        $this->category = $category;
        $this->visibility = $visibility;
        $this->pinned = $pinned;
        $this->tags = new ArrayCollection();
    }

    public function updateDefinition(string $name, Unit $unit, string $kind): void
    {
        $this->name = $name;
        $this->unit = $unit;
        $this->kind = $kind;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): User
    {
        return $this->owner;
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

    public function getVisibility(): Visibility
    {
        return $this->visibility;
    }

    public function getPinned(): bool
    {
        return $this->pinned;
    }

    /** @return Collection<int, Tag> */
    public function getTags(): Collection
    {
        return $this->tags;
    }
}
