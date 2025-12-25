<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Controller\ConnectionRequest\ConnectionRequestCreateAction;
use App\Controller\ConnectionRequest\ConnectionRequestDeleteAction;
use App\Controller\ConnectionRequest\ConnectionRequestGetCollectionAction;
use App\Controller\ConnectionRequest\ConnectionRequestsFindMySendsAction;
use App\Controller\ConnectionRequest\ConnectionRequestUpdateAction;
use App\Repository\ConnectionRequestRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ConnectionRequestRepository::class)]
#[ApiResource(
    operations: [
        new Get(
            requirements: ['id' => '\d+']
        ),
        new GetCollection(),
        new GetCollection(
            uriTemplate: "/connection_requests/pending",
            controller: ConnectionRequestGetCollectionAction::class,
            name: "get_pending_requests",
        ),
        new GetCollection(
            uriTemplate: "/connection_requests/me/sends",
            controller: ConnectionRequestsFindMySendsAction::class,
            name: "get_my_send_requests"
        ),
        new Post(
            controller: ConnectionRequestCreateAction::class
        ),
        new Patch(
            uriTemplate: "connection_requests/createConversation/{id}",
            controller: ConnectionRequestUpdateAction::class,
            denormalizationContext: ['groups' => ['connection:respond']]
        ),
        new Patch(),
        new Delete(
            controller: ConnectionRequestDeleteAction::class,
        )
    ],
    normalizationContext: ['groups' => ['connection:read']],
    denormalizationContext: ['groups' => ['connection:write']]
)]
class ConnectionRequest
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['connection:read'])]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['connection:read'])]
    private ?User $sender = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['connection:read', 'connection:write'])]
    private ?User $receiver = null;

    #[ORM\Column(length: 20)]
    #[Groups(['connection:respond', 'connection:read'])]
    private ?string $status = null;

    #[ORM\Column]
    #[Groups(['connection:read'])]
    private ?\DateTime $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSender(): ?User
    {
        return $this->sender;
    }

    public function setSender(?User $sender): static
    {
        $this->sender = $sender;

        return $this;
    }

    public function getReceiver(): ?User
    {
        return $this->receiver;
    }

    public function setReceiver(?User $receiver): static
    {
        $this->receiver = $receiver;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTime $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
