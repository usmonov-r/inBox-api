<?php

namespace App\Component\Conversation;

use App\Entity\Conversation;
use App\Entity\User;

class ConversationFactory
{
    public function create(User $user1, User $user2): Conversation {
        $conversation = new Conversation();

        $conversation->addParticipant($user1);
        $conversation->addParticipant($user2);
        $conversation->setLastMessageAt(new \DateTime());
        $conversation->setCreatedAt(new \DateTime());

        return $conversation;
    }
}
