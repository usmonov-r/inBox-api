<?php

namespace App\Controller\ConnectionRequest;

use ApiPlatform\Metadata\Exception\AccessDeniedException;
use App\Component\ConnectionRequest\ConnectionRequestManager;
use App\Component\Conversation\ConversationFactory;
use App\Component\Conversation\ConversationManager;
use App\Entity\ConnectionRequest;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;


class ConnectionRequestUpdateAction extends AbstractController
{
    public function __invoke(
        ConnectionRequest $data,
        Request $request,
        Security $security,
        ConnectionRequestManager $requestManager,
        ConversationFactory $conversationFactory,
        ConversationManager $conversationManager
    ): ConnectionRequest {
        $currentUser = $security->getUser();
        $newStatus = $data->getStatus();

        if ((!$currentUser instanceof User)) {
            throw new AccessDeniedException("You need to be logged in to do actions");
        }

        if ($data->getReceiver() !== $currentUser) {
            throw new AccessDeniedException("You don't have permission to ACCEPT/DECLINE request");
        }

        if (!in_array($newStatus, ['ACCEPTED', 'DECLINED'])) {
            throw new BadRequestHttpException("Status must be either ACCEPTED or DECLINED.");
        }

        if ($data->getStatus() === 'ACCEPTED') {
            $conversation = $conversationFactory->create(
                $data->getSender(),
                $currentUser
            );

            $conversationManager->save($conversation, true);
        }

        $requestManager->save($data, true);

        return $data;
    }
}
