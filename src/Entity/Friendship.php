<?php

namespace App\Entity;

use App\Enum\FriendshipStatus;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'friendship')]
#[ORM\UniqueConstraint(name: 'uniq_friendship_pair', columns: ['requester_id', 'recipient_id'])]
class Friendship
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $requester;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $recipient;

    #[ORM\Column(enumType: FriendshipStatus::class)]
    private FriendshipStatus $status = FriendshipStatus::Pending;

    public function __construct(
        User $requester,
        User $recipient,
        FriendshipStatus $status = FriendshipStatus::Pending,
    ) {
        if ($requester === $recipient || ($requester->getId() !== null && $requester->getId() === $recipient->getId())) {
            throw new \InvalidArgumentException('This relationship requires two different users.');
        }

        $this->requester = $requester;
        $this->recipient = $recipient;
        $this->status = $status;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRequester(): User
    {
        return $this->requester;
    }

    public function getRecipient(): User
    {
        return $this->recipient;
    }

    public function getStatus(): FriendshipStatus
    {
        return $this->status;
    }
}
