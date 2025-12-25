<?php

namespace App\Controller\Message;

use ApiPlatform\Metadata\Exception\AccessDeniedException;
use App\Component\Message\MessageFactory;
use App\Component\Message\MessageManager;
use App\Entity\Message;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;

class MessageCreateAction extends AbstractController
{
    public function __invoke(
        Message $data,
        Security $security,
        MessageFactory $factory,
        MessageManager $manager,
    ): Message {
       $currentUser = $security->getUser();
       $conversation = $data->getConversation();

       if (!($currentUser instanceof User)) {
           throw new AccessDeniedException("You must be logged in to do this.");
       }

       if (!$conversation->getParticipants()->contains($currentUser)) {
           throw new  AccessDeniedException("You are not part of conversation \nYou can't join conversation");
       }

       $conversation->setLastMessageAt(new \DateTime());
       $conversation->setLastMessageContent($data->getContent());
       $data->setSender($currentUser);
       $data->setCreatedAt(new \DateTime());

       $manager->save($data, true);

       return $data;
    }
}
