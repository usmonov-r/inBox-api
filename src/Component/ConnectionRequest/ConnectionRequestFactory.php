<?php

namespace App\Component\ConnectionRequest;

use App\Entity\ConnectionRequest;
use App\Entity\User;
use DateTime;

class ConnectionRequestFactory
{
    public function create(
        User $sender,
        User $receiver,
        string $status,
    ): ConnectionRequest {
        $connection = (new ConnectionRequest())
            ->setSender($sender)
            ->setReceiver($receiver)
            ->setStatus($status)
            ->setCreatedAt(new DateTime());

        return $connection;
    }
}
