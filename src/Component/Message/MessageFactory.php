<?php

namespace App\Component\Message;

use App\Entity\Conversation;
use App\Entity\Message;
use App\Entity\User;

class MessageFactory
{
    public function create(
        Conversation $conversation,
        User $sender,
        string $content,
    ): Message {
        $message = (new Message())
            ->setConversation($conversation)
            ->setSender($sender)
            ->setContent($content)
            ->setCreatedAt(new \DateTime());

        return $message;
    }
}
