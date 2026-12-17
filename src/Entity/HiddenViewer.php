<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'hidden_viewer')]
#[ORM\UniqueConstraint(name: 'uniq_hidden_viewer_pair', columns: ['owner_id', 'viewer_id'])]
class HiddenViewer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $owner;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $viewer;

    public function __construct(
        User $owner,
        User $viewer,
    ) {
        if ($owner === $viewer || ($owner->getId() !== null && $owner->getId() === $viewer->getId())) {
            throw new \InvalidArgumentException('This relationship requires two different users.');
        }

        $this->owner = $owner;
        $this->viewer = $viewer;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOwner(): User
    {
        return $this->owner;
    }

    public function getViewer(): User
    {
        return $this->viewer;
    }
}
