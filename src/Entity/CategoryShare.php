<?php

namespace App\Entity;

use App\Enum\CategoryPermission;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'category_share')]
#[ORM\UniqueConstraint(name: 'uniq_category_share_pair', columns: ['category_id', 'grantee_id'])]
class CategoryShare
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Category $category;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $grantee;

    #[ORM\Column(enumType: CategoryPermission::class)]
    private CategoryPermission $permission = CategoryPermission::View;

    public function __construct(
        Category $category,
        User $grantee,
        CategoryPermission $permission = CategoryPermission::View,
    ) {
        $this->category = $category;
        $this->grantee = $grantee;
        $this->permission = $permission;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }

    public function getGrantee(): User
    {
        return $this->grantee;
    }

    public function getPermission(): CategoryPermission
    {
        return $this->permission;
    }
}
